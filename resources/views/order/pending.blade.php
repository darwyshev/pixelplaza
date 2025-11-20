@extends('layouts.app')

@section('title', 'Payment Pending | Pixel Plaza')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-body text-center py-5">
                    <div class="pending-icon mb-4">
                        <i class="bi bi-clock-fill text-warning display-1"></i>
                    </div>
                    
                    <h2 class="text-warning mb-3">Payment Pending</h2>
                    <p class="lead text-muted mb-4">
                        Your payment is being processed. Please wait for confirmation.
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
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Customer</h6>
                                <p class="fw-bold">{{ $order->customer_name }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Status</h6>
                                <p class="fw-bold">
                                    <span class="badge bg-warning text-dark">
                                        {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <div class="alert alert-warning border-0 mb-4">
                        <h6 class="mb-2"><i class="bi bi-info-circle me-2"></i>What's happening?</h6>
                        <ul class="list-unstyled mb-0 small text-start">
                            <li class="mb-1">• Your payment is being verified by the payment provider</li>
                            <li class="mb-1">• This usually takes a few minutes</li>
                            <li class="mb-1">• You will receive email confirmation once completed</li>
                            <li class="mb-1">• No need to make another payment</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <button onclick="checkPaymentStatus()" class="btn btn-warning text-dark">
                            <i class="bi bi-arrow-clockwise me-2"></i>Check Status
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-outline-primary">
                            <i class="bi bi-house me-2"></i>Back to Home
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Auto refresh notice -->
            <div class="card mt-4">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="spinner-border spinner-border-sm text-primary me-2"></div>
                        <span class="small">Auto-refreshing in <span id="countdown">30</span> seconds</span>
                    </div>
                    <p class="text-muted small mb-0">
                        This page will automatically refresh to check for payment updates.
                    </p>
                </div>
            </div>
            
            <!-- Support Card -->
            <div class="card mt-4">
                <div class="card-body text-center">
                    <h6 class="mb-3">Need Help?</h6>
                    <p class="text-muted mb-3">
                        If your payment is taking longer than expected, please contact us.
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
        background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
        min-height: 100vh;
    }
    
    .card {
        border-radius: 15px;
    }
    
    .pending-icon {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
        100% {
            transform: scale(1);
        }
    }
    
    .order-details {
        border-left: 4px solid #ffc107;
    }
    
    .btn {
        border-radius: 8px;
        font-weight: 500;
    }
    
    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
    }
</style>
@endpush

@push('scripts')
<script>
    let countdown = 30;
    let countdownInterval;
    
    // Auto refresh countdown
    function startCountdown() {
        countdownInterval = setInterval(() => {
            countdown--;
            document.getElementById('countdown').textContent = countdown;
            
            if (countdown <= 0) {
                window.location.reload();
            }
        }, 1000);
    }
    
    // Check payment status manually
    function checkPaymentStatus() {
        const button = event.target;
        const originalText = button.innerHTML;
        
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Checking...';
        
        // Simulate API call - replace with actual status check
        setTimeout(() => {
            window.location.reload();
        }, 2000);
    }
    
    // Start countdown on page load
    document.addEventListener('DOMContentLoaded', function() {
        startCountdown();
    });
</script>
@endpush