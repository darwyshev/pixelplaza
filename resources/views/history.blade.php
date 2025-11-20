@extends('sidebar')

@section('title', 'PIXEL PLAZA - History Penjualan')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 via-blue-600 to-purple-700 rounded-2xl p-8 text-white relative overflow-hidden">

        <div class="absolute inset-0 bg-black bg-opacity-10"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white bg-opacity-5 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white bg-opacity-5 rounded-full -ml-24 -mb-24"></div>
        <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-2">History Penjualan</h2>
            <p class="text-blue-100 text-lg">Lihat riwayat semua transaksi penjualan Anda</p>
        </div>
    </div>

    
    <!-- Sales History Table -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-history text-blue-600 mr-3"></i>
                    Riwayat Penjualan
                </h3>
                <form method="GET" action="{{ route('history') }}" class="flex items-center space-x-3">
                    <div class="relative">
                        <input type="text" name="search" placeholder="Cari transaksi..." value="{{ request('search') }}" class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                    @if(request('search'))
                    <a href="{{ route('history') }}" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition-colors">
                        <i class="fas fa-times mr-2"></i>Reset
                    </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $order->order_id }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $order->customer_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $order->customer_email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $order->product->judul_produk ?? 'N/A' }}</div>
                            <div class="text-sm text-gray-500">Qty: {{ $order->quantity ?? 1 }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $order->created_at->format('d M Y') }}</div>
                            <div class="text-sm text-gray-500">{{ $order->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">Rp {{ number_format((int)$order->total_amount, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($order->payment_status === 'paid')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i>Selesai
                                </span>
                            @elseif($order->payment_status === 'pending')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-hourglass-half mr-1"></i>Pending
                                </span>
                            @elseif($order->payment_status === 'failed')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i>Gagal
                                </span>
                            @elseif($order->payment_status === 'cancelled')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-ban mr-1"></i>Dibatalkan
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex items-center space-x-2">
                                <button onclick="viewOrderDetail('{{ $order->id }}')" class="text-blue-600 hover:text-blue-900 p-2 hover:bg-blue-50 rounded-lg transition-colors" title="Lihat detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($order->payment_status === 'paid')
                                <a href="javascript:void(0)" onclick="downloadInvoice('{{ $order->id }}')" class="text-green-600 hover:text-green-900 p-2 hover:bg-green-50 rounded-lg transition-colors" title="Download invoice">
                                    <i class="fas fa-download"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-4 block opacity-50"></i>
                            <p>Belum ada history transaksi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">{{ $orders->firstItem() ?? 0 }}</span> hingga <span class="font-medium">{{ $orders->lastItem() ?? 0 }}</span> dari <span class="font-medium">{{ $orders->total() }}</span> hasil
                </div>
                <div class="flex items-center justify-end">
                    {{ $orders->links('pagination::simple-bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Detail Modal -->
<div id="orderDetailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Detail Transaksi</h2>
                <p class="text-blue-100 text-sm mt-1">Informasi lengkap pesanan Anda</p>
            </div>
            <button onclick="closeOrderModal()" class="text-white hover:bg-white hover:bg-opacity-20 p-2 rounded-lg transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>

        <!-- Modal Content -->
        <div class="p-8 space-y-6">
            <!-- Order ID & Status -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-sm text-gray-600 font-medium">Order ID</p>
                    <p class="text-lg font-bold text-gray-800 mt-1" id="modalOrderId">-</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-sm text-gray-600 font-medium">Status Pembayaran</p>
                    <p class="text-lg font-bold mt-1" id="modalOrderStatus">-</p>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="border-l-4 border-blue-500 bg-blue-50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-user text-blue-600 mr-2"></i>Informasi Pelanggan
                </h3>
                <div class="space-y-2 text-sm">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600">Nama</p>
                            <p class="font-medium text-gray-800" id="modalCustomerName">-</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Email</p>
                            <p class="font-medium text-gray-800" id="modalCustomerEmail">-</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-gray-600">No. Telepon</p>
                        <p class="font-medium text-gray-800" id="modalCustomerPhone">-</p>
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="border-l-4 border-green-500 bg-green-50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-box text-green-600 mr-2"></i>Informasi Produk
                </h3>
                <div class="space-y-2 text-sm">
                    <div>
                        <p class="text-gray-600">Nama Produk</p>
                        <p class="font-medium text-gray-800" id="modalProductName">-</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600">Jumlah</p>
                            <p class="font-medium text-gray-800" id="modalQuantity">-</p>
                        </div>
                        <div>
                            <p class="text-gray-600">Harga Satuan</p>
                            <p class="font-medium text-gray-800" id="modalUnitPrice">-</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="border-l-4 border-purple-500 bg-purple-50 p-4 rounded-lg">
                <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                    <i class="fas fa-receipt text-purple-600 mr-2"></i>Rincian Pembayaran
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal</span>
                        <span class="font-medium text-gray-800" id="modalSubtotal">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Biaya Layanan</span>
                        <span class="font-medium text-gray-800" id="modalConvenienceFee">-</span>
                    </div>
                    <div class="border-t pt-3 flex justify-between">
                        <span class="font-semibold text-gray-800">Total Pembayaran</span>
                        <span class="font-bold text-lg text-purple-600" id="modalTotalAmount">-</span>
                    </div>
                </div>
            </div>

            <!-- Transaction Date -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-sm text-gray-600 font-medium">Tanggal Transaksi</p>
                    <p class="text-base font-medium text-gray-800 mt-1" id="modalTransactionDate">-</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-xl">
                    <p class="text-sm text-gray-600 font-medium">Payment Method</p>
                    <p class="text-base font-medium text-gray-800 mt-1" id="modalPaymentMethod">-</p>
                </div>
            </div>

            <!-- Transaction ID (if paid) -->
            <div id="transactionIdSection" class="hidden bg-gray-50 p-4 rounded-xl">
                <p class="text-sm text-gray-600 font-medium">Transaction ID</p>
                <p class="text-base font-medium text-gray-800 mt-1 font-mono" id="modalTransactionId">-</p>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="sticky bottom-0 bg-gray-50 border-t p-6 flex items-center justify-end space-x-3">
            <button onclick="closeOrderModal()" class="px-6 py-2 text-gray-700 bg-gray-200 hover:bg-gray-300 rounded-lg font-medium transition-colors">
                Tutup
            </button>
            <button onclick="downloadInvoiceFromModal()" id="downloadBtn" class="hidden px-6 py-2 text-white bg-green-600 hover:bg-green-700 rounded-lg font-medium transition-colors flex items-center">
                <i class="fas fa-download mr-2"></i>Download Invoice
            </button>
        </div>
    </div>
</div>

<!-- JavaScript untuk functions -->
<script>
    let currentOrderId = null;

    function viewOrderDetail(orderId) {
        currentOrderId = orderId;
        
        // Fetch order data via AJAX
        fetch(`/api/orders/${orderId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const order = data.order;
                    
                    // Set modal content
                    document.getElementById('modalOrderId').textContent = order.order_id;
                    document.getElementById('modalOrderStatus').innerHTML = getStatusBadge(order.payment_status);
                    document.getElementById('modalCustomerName').textContent = order.customer_name;
                    document.getElementById('modalCustomerEmail').textContent = order.customer_email;
                    document.getElementById('modalCustomerPhone').textContent = order.customer_phone || '-';
                    document.getElementById('modalProductName').textContent = order.product?.judul_produk || 'N/A';
                    document.getElementById('modalQuantity').textContent = order.quantity;
                    document.getElementById('modalUnitPrice').textContent = 'Rp ' + formatCurrency(order.product?.harga || 0);
                    document.getElementById('modalSubtotal').textContent = 'Rp ' + formatCurrency(order.subtotal);
                    document.getElementById('modalConvenienceFee').textContent = 'Rp ' + formatCurrency(order.convenience_fee);
                    document.getElementById('modalTotalAmount').textContent = 'Rp ' + formatCurrency(order.total_amount);
                    document.getElementById('modalTransactionDate').textContent = formatDate(order.created_at);
                    document.getElementById('modalPaymentMethod').textContent = order.payment_method || '-';
                    
                    // Show transaction ID if paid
                    if (order.payment_status === 'paid' && order.midtrans_transaction_id) {
                        document.getElementById('transactionIdSection').classList.remove('hidden');
                        document.getElementById('modalTransactionId').textContent = order.midtrans_transaction_id;
                        document.getElementById('downloadBtn').classList.remove('hidden');
                    } else {
                        document.getElementById('transactionIdSection').classList.add('hidden');
                        document.getElementById('downloadBtn').classList.add('hidden');
                    }
                    
                    // Open modal
                    document.getElementById('orderDetailModal').classList.remove('hidden');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal memuat detail order');
            });
    }

    function closeOrderModal() {
        document.getElementById('orderDetailModal').classList.add('hidden');
        currentOrderId = null;
    }

    function getStatusBadge(status) {
        const badges = {
            'paid': '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"><i class="fas fa-check-circle mr-1"></i>Selesai</span>',
            'pending': '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"><i class="fas fa-hourglass-half mr-1"></i>Pending</span>',
            'failed': '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800"><i class="fas fa-times-circle mr-1"></i>Gagal</span>',
            'cancelled': '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800"><i class="fas fa-ban mr-1"></i>Dibatalkan</span>'
        };
        return badges[status] || '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">' + status + '</span>';
    }

    function formatCurrency(value) {
        return parseInt(value).toLocaleString('id-ID');
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        const options = { 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            timeZone: 'Asia/Jakarta'
        };
        return date.toLocaleDateString('id-ID', options) + ' WIB';
    }

    function downloadInvoiceFromModal() {
        if (currentOrderId) {
            downloadInvoice(currentOrderId);
        }
    }

    function downloadInvoice(orderId) {
        // Open invoice in new tab or download
        window.location.href = `/orders/${orderId}/invoice`;
    }

    // Close modal when clicking outside
    document.getElementById('orderDetailModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeOrderModal();
        }
    });
</script>
@endsection