@extends('layouts.app')

@section('title', 'Checkout | Pixel Plaza')

@section('content')
<div class="container py-4">
    <div class="row">
        <!-- Left Column - Forms -->
        <div class="col-lg-7">
            <!-- Product Section -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="section-title mb-3">PRODUCT</h6>
                    <div class="d-flex align-items-center">
                        @if($produk->foto_produk)
                            <img src="{{ asset('uploads/' . $produk->foto_produk) }}" alt="Product" class="product-image me-3">
                        @else
                            <div class="product-image me-3 d-flex align-items-center justify-content-center bg-light">
                                <i class="bi bi-image text-muted"></i>
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <h6 class="mb-1">{{ $produk->judul_produk ?? 'Produk Tidak Diketahui' }}</h6>
                            <small class="text-muted">{{ $quantity }}x</small>
                        </div>
                        <div class="text-end">
                            <strong>Rp {{ number_format($produk->harga ?? 0, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buyer Info Section -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="section-title mb-3">BUYER INFO</h6>
                    
                    <form id="checkoutForm">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $produk->id }}">
                        <input type="hidden" name="quantity" value="{{ $quantity }}">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope text-muted"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control" 
                                           placeholder="Your Email" value="{{ old('email') }}" required>
                                </div>
                                <div class="text-danger small d-none" id="email-error"></div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label required">Name</label>
                                <input type="text" name="name" class="form-control" 
                                       placeholder="Your Name" value="{{ old('name') }}" required>
                                <div class="text-danger small d-none" id="name-error"></div>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label required">Phone Number</label>
                                <input type="tel" name="phone" class="form-control" 
                                       placeholder="08xxxxxx" value="{{ old('phone') }}" required>
                                <div class="text-danger small d-none" id="phone-error"></div>
                            </div>


                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column - Payment Details -->
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="section-title mb-3">PAYMENT DETAIL</h6>
                    
                    <!-- Price Summary -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if($discount > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span>Discount</span>
                            <span class="discount-text">- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-3">
                            <span>Convenience fee</span>
                            <span>Rp {{ number_format($convenience_fee, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>TOTAL</strong>
                            <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <!-- Payment Methods Info -->
                    <div class="alert alert-info mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-credit-card text-info me-2"></i>
                            <div>
                                <strong>Metode Pembayaran</strong>
                                <br>
                                <small>Credit Card, Bank Transfer, E-Wallet, dan lainnya</small>
                            </div>
                        </div>
                    </div>

                    <!-- Product Description (if available) -->
                    @if($produk->deskripsi)
                    <div class="alert alert-light mb-3">
                        <h6 class="mb-2">Product Description:</h6>
                        <small class="text-muted">{{ Str::limit($produk->deskripsi, 100) }}</small>
                    </div>
                    @endif

                    <!-- Secure Payment -->
                    <div class="alert secure-payment mb-3" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-shield-check text-info me-2"></i>
                            <div>
                                <strong>Secure Payment - Sandbox Mode</strong>
                                <br>
                                <small>Testing environment - Use test cards for payment</small>
                            </div>
                        </div>
                    </div>

                    <!-- Sandbox Test Info -->
                    @if(!config('midtrans.is_production'))
                    <div class="alert alert-warning mb-3" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-exclamation-triangle text-warning me-2 mt-1"></i>
                            <div>
                                <strong>Sandbox Mode - Test Payment</strong><br>
                                <small>
                                    <strong>Credit Card Test:</strong><br>
                                    • Success: 4811 1111 1111 1114<br>
                                    • Failed: 4911 1111 1111 1113<br>
                                    • CVV: 123, Exp: 12/25
                                </small>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Digital Product Notice -->
                    <div class="alert alert-info mb-3" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-download text-info me-2"></i>
                            <div>
                                <strong>Digital Product</strong>
                                <br>
                                <small>Product akan dikirim ke email setelah pembayaran berhasil</small>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="termsCheck" required>
                        <label class="form-check-label" for="termsCheck">
                            I agree to the <a href="#" class="text-decoration-none">Terms of Use</a>
                        </label>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="marketingCheck">
                        <label class="form-check-label" for="marketingCheck">
                            I agree that my email and phone number may be used to receive newsletters or marketing messages, which I can unsubscribe from at any time.
                        </label>
                    </div>

                    <!-- Buy Now Button -->
                    <button type="button" id="payButton" class="btn btn-checkout w-100 text-white" disabled>
                        <span id="payButtonText">Bayar Sekarang - Rp {{ number_format($total, 0, ',', '.') }}</span>
                        <span id="loadingSpinner" class="d-none">
                            <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                            Memproses...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5>Memproses Pembayaran...</h5>
                <p class="text-muted mb-0">Mohon tunggu sebentar</p>
            </div>
        </div>
    </div>
</div>

<!-- Error Alert -->
<div class="alert alert-danger alert-dismissible fade d-none position-fixed" id="errorAlert" 
     style="top: 20px; right: 20px; z-index: 9999; max-width: 400px;" role="alert">
    <strong>Error!</strong> <span id="errorMessage"></span>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

@endsection

@push('styles')
<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8f9fa;
    }
    
    .required::after {
        content: ' *';
        color: #dc3545;
    }
    
    .secure-payment {
        background-color: #d1ecf1;
        border-left: 4px solid #17a2b8;
    }
    
    .btn-checkout {
        background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%);
        border: none;
        font-weight: 600;
        padding: 12px 24px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .btn-checkout:hover {
        background: linear-gradient(135deg, #1aa085 0%, #138496 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .btn-checkout:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    
    .product-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        background: #f8f9fa;
        border: 1px solid #e9ecef;
    }
    
    .section-title {
        color: #6c757d;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .discount-text {
        color: #20c997;
        font-weight: 500;
    }

    .border-success {
        border-color: #20c997 !important;
    }

    .text-success {
        color: #20c997 !important;
    }

    .form-control:focus {
        border-color: #20c997;
        box-shadow: 0 0 0 0.2rem rgba(32, 201, 151, 0.25);
    }

    .form-check-input:checked {
        background-color: #20c997;
        border-color: #20c997;
    }

    .form-check-input:focus {
        border-color: #20c997;
        outline: 0;
        box-shadow: 0 0 0 0.25rem rgba(32, 201, 151, 0.25);
    }

    /* Snap modal customization */
    #snap-midtrans {
        z-index: 10050 !important;
    }
</style>
@endpush

@push('scripts')
<!-- Midtrans Snap.js - Always use Sandbox for testing -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $client_key }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const payButton = document.getElementById('payButton');
    const termsCheck = document.getElementById('termsCheck');
    const requiredFields = document.querySelectorAll('input[required]');
    const form = document.getElementById('checkoutForm');
    const loadingModal = new bootstrap.Modal(document.getElementById('loadingModal'));
    
    // Form validation function
    function validateForm() {
        let isValid = true;
        
        // Clear previous errors
        document.querySelectorAll('.text-danger:not(.d-none)').forEach(el => {
            el.classList.add('d-none');
            el.textContent = '';
        });
        
        // Check required fields
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('is-invalid');
            } else {
                field.classList.remove('is-invalid');
                field.classList.add('is-valid');
            }
        });
        
        // Validate email format
        const emailField = document.querySelector('input[name="email"]');
        if (emailField.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailField.value)) {
                isValid = false;
                showFieldError('email', 'Please enter a valid email address');
            }
        }
        
        // Validate phone format (Indonesian)
        const phoneField = document.querySelector('input[name="phone"]');
        if (phoneField.value) {
            const phoneRegex = /^(\+62|62|0)[0-9]{8,13}$/;
            if (!phoneRegex.test(phoneField.value.replace(/[\s-]/g, ''))) {
                isValid = false;
                showFieldError('phone', 'Please enter a valid Indonesian phone number');
            }
        }
        
        // Check terms checkbox
        if (!termsCheck.checked) {
            isValid = false;
        }
        
        // Update button state
        payButton.disabled = !isValid;
        
        if (isValid) {
            payButton.classList.remove('opacity-50');
        } else {
            payButton.classList.add('opacity-50');
        }
        
        return isValid;
    }
    
    // Show field error
    function showFieldError(fieldName, message) {
        const errorElement = document.getElementById(fieldName + '-error');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.remove('d-none');
        }
    }
    
    // Validate on input change
    requiredFields.forEach(field => {
        field.addEventListener('input', validateForm);
        field.addEventListener('blur', validateForm);
    });
    
    termsCheck.addEventListener('change', validateForm);
    
    // Initial validation
    validateForm();

    // Handle payment button click
    payButton.addEventListener('click', function() {
        if (!validateForm()) {
            showError('Please fill all required fields correctly');
            return;
        }
        
        const formData = new FormData(form);
        
        // Show loading modal
        loadingModal.show();
        
        // Disable button and show loading state
        payButton.disabled = true;
        document.getElementById('payButtonText').classList.add('d-none');
        document.getElementById('loadingSpinner').classList.remove('d-none');
        
        // Submit form via AJAX
        fetch('{{ route("checkout.process") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Hide loading modal
            loadingModal.hide();
            
            if (data.success && data.snap_token) {
                // Open Midtrans Snap
                snap.pay(data.snap_token, {
                    onSuccess: function(result) {
                        console.log('Payment success:', result);
                        // Redirect to success page
                        window.location.href = '{{ route("payment.success") }}?order_id=' + data.order_id;
                    },
                    onPending: function(result) {
                        console.log('Payment pending:', result);
                        // Redirect to pending page
                        window.location.href = '{{ route("payment.pending") }}?order_id=' + data.order_id;
                    },
                    onError: function(result) {
                        console.log('Payment error:', result);
                        showError('Terjadi kesalahan dalam pembayaran. Silakan coba lagi.');
                        resetButton();
                    },
                    onClose: function() {
                        console.log('Payment popup closed by user');
                        resetButton();
                    }
                });
            } else {
                showError(data.message || 'Terjadi kesalahan dalam memproses pesanan.');
                resetButton();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            loadingModal.hide();
            showError('Terjadi kesalahan dalam memproses pesanan. Silakan coba lagi.');
            resetButton();
        });
    });

    // Reset button to original state
    function resetButton() {
        payButton.disabled = false;
        document.getElementById('payButtonText').classList.remove('d-none');
        document.getElementById('loadingSpinner').classList.add('d-none');
        validateForm(); // Re-validate to set correct button state
    }

    // Show error message
    function showError(message) {
        const errorAlert = document.getElementById('errorAlert');
        const errorMessage = document.getElementById('errorMessage');
        
        errorMessage.textContent = message;
        errorAlert.classList.remove('d-none');
        errorAlert.classList.add('show');
        
        // Auto hide after 5 seconds
        setTimeout(function() {
            errorAlert.classList.remove('show');
            setTimeout(function() {
                errorAlert.classList.add('d-none');
            }, 150);
        }, 5000);
        
        // Scroll to top to show error
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Real-time input formatting
    const phoneInput = document.querySelector('input[name="phone"]');
    phoneInput.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, ''); // Remove non-digits
        
        // Format Indonesian phone number
        if (value.startsWith('62')) {
            value = '+' + value;
        } else if (value.startsWith('0')) {
            // Keep as is for local format
        } else if (value.length > 0) {
            value = '0' + value;
        }
        
        this.value = value;
    });

    // Email input lowercase
    const emailInput = document.querySelector('input[name="email"]');
    emailInput.addEventListener('input', function() {
        this.value = this.value.toLowerCase();
    });

    // Show success message if redirected back from payment
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('payment') === 'success') {
        showSuccess('Pembayaran berhasil! Terima kasih atas pembelian Anda.');
    }
});

// Show success message
function showSuccess(message) {
    const successAlert = document.createElement('div');
    successAlert.className = 'alert alert-success alert-dismissible fade show position-fixed';
    successAlert.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 400px;';
    successAlert.innerHTML = `
        <strong>Success!</strong> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(successAlert);
    
    // Auto remove after 5 seconds
    setTimeout(function() {
        successAlert.remove();
    }, 5000);
}
</script>
@endpush