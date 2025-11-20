@extends('layouts.app')

@section('title', 'Payment Failed | Pixel Plaza')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center py-5">
                    <div class="failed-icon mb-4">
                        <i class="bi bi-x-circle-fill text-danger display-1"></i>
                    </div>
                    
                    <h2 class="text-danger mb-3">Payment Failed</h2>
                    <p class="lead text-muted mb-4">
                        Unfortunately, your payment could not be processed. Please try again.
                    </p>
                    
                    @if($order)
                    <div class="order-details bg-light p-4 rounded mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Order ID</h6>
                                <p class="fw-bold">{{ $order->order_id }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Amount</h6>
                                <p class="fw-bold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="alert alert-info border-0 mb-4">
                        <h6 class="mb-2"><i class="bi bi-info-circle me-2"></i>What can you do?</h6>
                        <ul class="list-unstyled mb-0 small text-start">
                            <li class="mb-1">• Check your card details and try again</li>
                            <li class="mb-1">• Try a different payment method</li>
                            <li class="mb-1">• Contact your bank if the issue persists</li>
                            <li class="mb-1">• Contact our support team for assistance</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('checkout.show', ['product_id' => $order->product_id ?? '', 'quantity' => $order->quantity ?? 1]) }}" class="btn btn-primary">
                            <i class="bi bi-arrow-clockwise me-2"></i>Try Again
                        </a>
                        <a href="{{ route('katalog') }}" class="btn btn-outline-primary">
                            <i class="bi bi-shop me-2"></i>Back to Shop
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Support Card -->
            <div class="card mt-4">
                <div class="card-body text-center">
                    <h6 class="mb-3">Need Help?</h6>
                    <p class="text-muted mb-3">
                        Our support team is here to help you complete your purchase.
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="btn btn-sm btn-outline-success">
                            <i class="bi bi-whatsapp me-1"></i>WhatsApp Support
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-envelope me-1"></i>Email Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #dc3545 0%, #6f42c1 100%);
        min-height: 100vh;
    }
    
    .card {
        border-radius: 15px;
    }
    
    .failed-icon {
        animation: shake 0.8s ease-in-out;
    }
    
    @keyframes shake {
        0%, 100% {
            transform: translateX(0);
        }
        10%, 30%, 50%, 70%, 90% {
            transform: translateX(-5px);
        }
        20%, 40%, 60%, 80% {
            transform: translateX(5px);
        }
    }
    
    .order-details {
        border-left: 4px solid #dc3545;
    }
    
    .btn {
        border-radius: 8px;
        font-weight: 500;
    }
</style>
@endpush