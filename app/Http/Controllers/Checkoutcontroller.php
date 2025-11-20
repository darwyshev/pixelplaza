<?php

namespace App\Http\Controllers;

use App\Models\Penjual;
use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
        public function __construct()
    {
        // Set Midtrans configuration for Sandbox
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = false; // Force sandbox mode
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
        
        // Log configuration for debugging
        \Log::info('Midtrans Configuration:', [
            'server_key' => substr(config('midtrans.server_key'), 0, 20) . '...',
            'client_key' => substr(config('midtrans.client_key'), 0, 20) . '...',
            'is_production' => Config::$isProduction,
            'is_sanitized' => Config::$isSanitized,
            'is_3ds' => Config::$is3ds
        ]);
    }

    public function show(Request $request)
    {
        // Ambil parameter dari request
        $productId = $request->get('product_id');
        $quantity = $request->get('quantity', 1);
        
        // Support parameter qty sebagai alternatif quantity
        if ($request->has('qty')) {
            $quantity = $request->get('qty');
        }
        
        // Jika tidak ada product_id, redirect ke halaman sebelumnya
        if (!$productId) {
            return redirect()->back()->with('error', 'Produk tidak valid. Silakan pilih produk terlebih dahulu.');
        }
        
        // Ambil data produk dari database menggunakan Model Penjual
        $produk = Penjual::find($productId);
        
        if (!$produk) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }
        
        // Validasi quantity
        $quantity = max(1, (int)$quantity); // Minimal 1
        
        // Hitung harga berdasarkan produk yang dipilih dari database
        $basePrice = $produk->harga ?? 0;
        $subtotal = $basePrice * $quantity;
        
        // Hitung diskon jika ada (untuk sementara set 0)
        $discount = 0;
        
        // Biaya admin/convenience fee
        $convenience_fee = $this->getConvenienceFee($subtotal);
        
        // Total akhir
        $total = $subtotal + $convenience_fee;
        
        // Pastikan semua variabel yang dibutuhkan view di-pass dengan benar
        $data = [
            'produk' => $produk,
            'quantity' => $quantity,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'convenience_fee' => $convenience_fee,
            'total' => $total,
            'client_key' => config('midtrans.client_key')
        ];
        
        return view('checkout', $data);
    }
    
    public function process(Request $request)
    {
        try {
            // Log incoming request
            \Log::info('Checkout process started', [
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'email' => $request->email
            ]);
            
            // Validasi input
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'required|string|max:20',
                'product_id' => 'required|integer',
                'quantity' => 'required|integer|min:1',
                'address' => 'nullable|string|max:500'
            ]);
            
            \Log::info('Validation passed', ['validated' => $validated]);
            
            // Validasi ulang produk dari database
            $produk = Penjual::find($validated['product_id']);
            if (!$produk) {
                \Log::error('Product not found', ['product_id' => $validated['product_id']]);
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak valid'
                ], 404);
            }
            
            // Hitung ulang total untuk validasi
            $subtotal = $produk->harga * $validated['quantity'];
            $convenience_fee = $this->getConvenienceFee($subtotal);
            $total = $subtotal + $convenience_fee;
            
            // Generate order ID
            $orderId = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(md5(time() . $validated['email']), 0, 6));
            
            // Simpan order ke database
            $order = Order::create([
                'order_id' => $orderId,
                'product_id' => $produk->id,
                'customer_name' => $validated['name'],
                'customer_email' => $validated['email'],
                'customer_phone' => $validated['phone'],
                'quantity' => $validated['quantity'],
                'subtotal' => $subtotal,
                'convenience_fee' => $convenience_fee,
                'total_amount' => $total,
                'payment_status' => Order::STATUS_PENDING
            ]);

            // Prepare transaction parameters for Midtrans
            $transactionParams = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $total,
                ],
                'customer_details' => [
                    'first_name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                ],
                'item_details' => [
                    [
                        'id' => $produk->id,
                        'price' => (int) $produk->harga,
                        'quantity' => $validated['quantity'],
                        'name' => $produk->judul_produk
                    ]
                ],
                'callbacks' => [
                    'finish' => route('payment.success'),
                    'unfinish' => route('payment.pending'),
                    'error' => route('payment.failed')
                ],
                // Sandbox specific settings
                'credit_card' => [
                    'secure' => true,
                ],
                'enabled_payments' => config('midtrans.defaults.enabled_payments')
            ];

            // Add convenience fee as separate item if exists
            if ($convenience_fee > 0) {
                $transactionParams['item_details'][] = [
                    'id' => 'convenience_fee',
                    'price' => (int) $convenience_fee,
                    'quantity' => 1,
                    'name' => 'Biaya Layanan'
                ];
            }

            // Log transaction params for sandbox debugging
            \Log::info("Sandbox Transaction Params", [
                'order_id' => $orderId,
                'amount' => $total,
                'customer' => $validated['name'],
                'environment' => 'sandbox',
                'server_key_prefix' => substr(config('midtrans.server_key'), 0, 10)
            ]);

            // Get Snap Token from Midtrans
            $snapToken = Snap::getSnapToken($transactionParams);
            
            // Update order with Midtrans data
            $order->update([
                'midtrans_order_id' => $orderId,
                'payment_data' => json_encode($transactionParams)
            ]);
            
            // Log order untuk tracking
            \Log::info("New order created with Midtrans", [
                'order_id' => $orderId,
                'product_id' => $produk->id,
                'product_name' => $produk->judul_produk,
                'quantity' => $validated['quantity'],
                'total' => $total,
                'customer' => [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone']
                ],
                'snap_token' => $snapToken
            ]);
            
            // Return JSON response with snap token for AJAX
            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
                'order_id' => $orderId,
                'message' => 'Order berhasil dibuat!'
            ]);
            
        } catch (\Exception $e) {
            // Handle error
            \Log::error('Midtrans Snap Token Error: ' . $e->getMessage());
            
            // Update order status to failed if order was created
            if (isset($order)) {
                $order->update(['payment_status' => Order::STATUS_FAILED]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan dalam memproses pembayaran. Silakan coba lagi.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Handle Midtrans notification webhook
     */
     public function handleNotification(Request $request)
    {
        try {
            // Handle both form data dan JSON from Midtrans
            $data = $request->all();
            
            // If standard form, create Midtrans notification
            if (isset($_POST) && !empty($_POST)) {
                $notification = new \Midtrans\Notification();
                $transactionStatus = $notification->transaction_status;
                $fraudStatus = $notification->fraud_status ?? null;
                $orderId = $notification->order_id;
                $transactionId = $notification->transaction_id ?? null;
                $paymentType = $notification->payment_type ?? 'Unknown';
            } else {
                // Handle manual test or JSON request
                $transactionStatus = $data['transaction_status'] ?? null;
                $fraudStatus = $data['fraud_status'] ?? null;
                $orderId = $data['order_id'] ?? null;
                $transactionId = $data['transaction_id'] ?? null;
                $paymentType = $data['payment_type'] ?? 'Unknown';
            }
            
            // Find order by order_id
            $order = Order::where('order_id', $orderId)->first();
            
            if (!$order) {
                \Log::warning('Order not found for Midtrans notification', ['order_id' => $orderId]);
                return response()->json(['message' => 'Order not found'], 404);
            }
            
            // Update order based on transaction status
            switch ($transactionStatus) {
                case 'capture':
                    if ($fraudStatus == 'challenge') {
                        $order->update(['payment_status' => Order::STATUS_PENDING]);
                    } else if ($fraudStatus == 'accept') {
                        $order->update([
                            'payment_status' => Order::STATUS_PAID,
                            'midtrans_transaction_id' => $transactionId,
                            'payment_method' => $paymentType
                        ]);
                        // Kirim email setelah pembayaran berhasil
                        $this->sendPaymentSuccessEmail($order);
                    }
                    break;
                    
                case 'settlement':
                    $order->update([
                        'payment_status' => Order::STATUS_PAID,
                        'midtrans_transaction_id' => $transactionId,
                        'payment_method' => $paymentType,
                        'paid_at' => now()
                    ]);
                    // Kirim email setelah settlement
                    $this->sendPaymentSuccessEmail($order);
                    break;
                    
                case 'pending':
                    $order->update(['payment_status' => Order::STATUS_PENDING]);
                    break;
                    
                case 'deny':
                    $order->update(['payment_status' => Order::STATUS_FAILED]);
                    break;
                    
                case 'expire':
                    $order->update(['payment_status' => Order::STATUS_EXPIRED]);
                    break;
                    
                case 'cancel':
                    $order->update(['payment_status' => Order::STATUS_CANCELLED]);
                    break;
            }
            
            // Log notification
            \Log::info('Midtrans notification processed successfully', [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'transaction_id' => $transactionId,
                'payment_type' => $paymentType
            ]);
            
            return response()->json(['message' => 'Notification processed successfully']);
            
        } catch (\Exception $e) {
            \Log::error('Midtrans notification error: ' . $e->getMessage());
            return response()->json(['message' => 'Notification processing failed'], 500);
        }
    }

    /**
     * Payment success callback
     * When user returns from Midtrans payment page
     */
    public function paymentSuccess(Request $request)
    {
        $orderId = $request->get('order_id');
        $order = null;
        
        if ($orderId) {
            $order = Order::where('order_id', $orderId)->first();
            
            // Check transaction status from Midtrans API
            if ($order) {
                try {
                    $status = \Midtrans\Transaction::status($order->order_id);
                    
                    // Handle both array and object responses
                    $transactionStatus = is_array($status) ? $status['transaction_status'] : $status->transaction_status;
                    $fraudStatus = is_array($status) ? ($status['fraud_status'] ?? null) : ($status->fraud_status ?? null);
                    $transactionId = is_array($status) ? $status['transaction_id'] : $status->transaction_id;
                    
                    \Log::info('Payment success callback - checking Midtrans status', [
                        'order_id' => $orderId,
                        'transaction_status' => $transactionStatus,
                        'fraud_status' => $fraudStatus
                    ]);
                    
                    // Update order if payment is confirmed
                    if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                        if ($fraudStatus == 'accept' || is_null($fraudStatus)) {
                            $order->update([
                                'payment_status' => Order::STATUS_PAID,
                                'midtrans_transaction_id' => $transactionId,
                                'paid_at' => now()
                            ]);
                            
                            // Send email notification
                            $this->sendPaymentSuccessEmail($order);
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to check Midtrans status on success callback', [
                        'order_id' => $orderId,
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }
        
        return view('order.success', compact('order'));
    }

    /**
     * Payment failed callback  
     */
    public function paymentFailed(Request $request)
    {
        $orderId = $request->get('order_id');
        $order = null;
        
        if ($orderId) {
            $order = Order::where('order_id', $orderId)->first();
            
            // Check actual status from Midtrans API
            if ($order) {
                try {
                    $status = \Midtrans\Transaction::status($order->order_id);
                    
                    // Handle both array and object responses
                    $transactionStatus = is_array($status) ? $status['transaction_status'] : $status->transaction_status;
                    $fraudStatus = is_array($status) ? ($status['fraud_status'] ?? null) : ($status->fraud_status ?? null);
                    $transactionId = is_array($status) ? $status['transaction_id'] : $status->transaction_id;
                    
                    // If actually paid, update order instead of marking failed
                    if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                        if ($fraudStatus == 'accept' || is_null($fraudStatus)) {
                            $order->update([
                                'payment_status' => Order::STATUS_PAID,
                                'midtrans_transaction_id' => $transactionId,
                                'paid_at' => now()
                            ]);
                            $this->sendPaymentSuccessEmail($order);
                            return redirect()->route('payment.success', ['order_id' => $orderId]);
                        }
                    }
                    
                    // Otherwise mark as failed
                    if ($order->payment_status !== Order::STATUS_FAILED) {
                        $order->update(['payment_status' => Order::STATUS_FAILED]);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to check Midtrans status on failed callback', [
                        'order_id' => $orderId,
                        'error' => $e->getMessage()
                    ]);
                    
                    if ($order->payment_status !== Order::STATUS_FAILED) {
                        $order->update(['payment_status' => Order::STATUS_FAILED]);
                    }
                }
            }
        }
        
        return view('order.failed', compact('order'));
    }

    /**
     * Payment pending callback
     */
    public function paymentPending(Request $request)
    {
        $orderId = $request->get('order_id');
        $order = null;
        
        if ($orderId) {
            $order = Order::where('order_id', $orderId)->first();
            
            // Check actual status from Midtrans API
            if ($order) {
                try {
                    $status = \Midtrans\Transaction::status($order->order_id);
                    
                    // Handle both array and object responses
                    $transactionStatus = is_array($status) ? $status['transaction_status'] : $status->transaction_status;
                    $fraudStatus = is_array($status) ? ($status['fraud_status'] ?? null) : ($status->fraud_status ?? null);
                    $transactionId = is_array($status) ? $status['transaction_id'] : $status->transaction_id;
                    
                    \Log::info('Payment pending callback - checking Midtrans status', [
                        'order_id' => $orderId,
                        'transaction_status' => $transactionStatus
                    ]);
                    
                    // If actually paid, redirect to success
                    if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                        if ($fraudStatus == 'accept' || is_null($fraudStatus)) {
                            $order->update([
                                'payment_status' => Order::STATUS_PAID,
                                'midtrans_transaction_id' => $transactionId,
                                'paid_at' => now()
                            ]);
                            $this->sendPaymentSuccessEmail($order);
                            return redirect()->route('payment.success', ['order_id' => $orderId]);
                        }
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to check Midtrans status on pending callback', [
                        'order_id' => $orderId,
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }
        
        return view('order.pending', compact('order'));
    }
    
    /**
     * Hitung convenience fee berdasarkan subtotal
     */
    private function getConvenienceFee($subtotal)
    {
        // Pastikan subtotal adalah angka
        $subtotal = (float) $subtotal;
        
        // Fee berdasarkan nilai transaksi
        if ($subtotal <= 10000) {
            return 0; // Gratis untuk transaksi 0-10.000
        } elseif ($subtotal <= 50000) {
            return 2500; // Fee 2.500 untuk transaksi 10.000-50.000
        } elseif ($subtotal <= 100000) {
            return 5000; // Fee 5.000 untuk transaksi 50.000-100.000
        } elseif ($subtotal <= 500000) {
            return 7000; // Fee 7.000 untuk transaksi 100.000-500.000
        } else {
            return 10000; // Fee 10.000 untuk transaksi diatas 500.000
        }
    }

    /**
     * Send payment success email to customer
     */
 private function sendPaymentSuccessEmail($order)
    {
        try {
            // Ambil data produk dari database
            $produk = Penjual::find($order->product_id);
            
            if (!$produk) {
                \Log::error('Product not found for order', ['order_id' => $order->order_id, 'product_id' => $order->product_id]);
                return;
            }

            // Data untuk email
            $emailData = [
                'customer_name' => $order->customer_name,
                'order_id' => $order->order_id,
                'product_name' => $produk->judul_produk,
                'quantity' => $order->quantity,
                'total_amount' => $order->total_amount,
                'payment_method' => $order->payment_method,
                'product_link' => $produk->link, // Link dari database
                'transaction_id' => $order->midtrans_transaction_id,
                'paid_at' => $order->paid_at ?? now(),
                'product_image' => $produk->foto_produk ? asset('uploads/' . $produk->foto_produk) : null,
                'product_description' => $produk->deskripsi
            ];

            // Kirim email menggunakan raw HTML atau view
            Mail::send('emails.payment-success', $emailData, function($message) use ($order) {
                $message->to($order->customer_email, $order->customer_name)
                       ->subject('Pembayaran Berhasil - Order #' . $order->order_id)
                       ->from(config('mail.from.address'), config('mail.from.name'));
            });

            \Log::info('Payment success email sent', [
                'order_id' => $order->order_id,
                'customer_email' => $order->customer_email,
                'product_link' => $produk->link
            ]);

        } catch (\Exception $e) {
            \Log::error('Failed to send payment success email: ' . $e->getMessage(), [
                'order_id' => $order->order_id,
                'customer_email' => $order->customer_email
            ]);
        }
    }
}