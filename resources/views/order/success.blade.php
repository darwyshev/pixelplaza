\
@extends('layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="success-page">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">
                <div class="success-card">
                    <!-- LYNK Logo -->
                    <div class="logo-section text-center mb-4">
                        <h1 class="lynk-logo">Pixel Plaza</h1>
                    </div>

                    <div class="success-content">
                        <!-- Success Icon -->
                        <div class="text-center mb-4">
                            <div class="success-icon d-inline-block position-relative">
                                <div class="icon-bag">
                                    <svg width="60" height="60" viewBox="0 0 24 24" fill="none">
                                        <path d="M19 7H16V6C16 3.79 14.21 2 12 2S8 3.79 8 6V7H5C3.9 7 3 7.9 3 9V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V9C21 7.9 20.1 7 19 7ZM10 6C10 4.9 10.9 4 12 4S14 4.9 14 6V7H10V6Z" fill="url(#gradient1)"/>
                                        <defs>
                                            <linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="100%">
                                                <stop offset="0%" style="stop-color:#667eea"/>
                                                <stop offset="100%" style="stop-color:#764ba2"/>
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                    <div class="check-mark position-absolute">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                                            <path d="M9 16.17L4.83 12L3.41 13.41L9 19L21 7L19.59 5.59L9 16.17Z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Success Message -->
                        <h2 class="success-title text-center mb-3">Pembelian Anda berhasil</h2>
                        
                        @if($order)
                        <p class="success-subtitle text-center text-muted mb-4">
                            Kami telah mengirim struk ke <strong>{{ $order->customer_email }}</strong><br>
                            <small>(Jangan lupa periksa folder spam Anda)</small>
                        </p>

                        <!-- Order Summary -->
                        <div class="order-summary">
                            <h6 class="summary-title text-uppercase text-muted small fw-bold mb-3">Ringkasan Pesanan</h6>
                            
                            @if($order->product)
                            <div class="product-item d-flex justify-content-between align-items-center mb-3 p-3 rounded-3">
                                <div class="product-info d-flex align-items-center flex-grow-1">
                                    @if($order->product->foto_produk)
                                    <img src="{{ asset('uploads/' . $order->product->foto_produk) }}" 
                                         alt="{{ $order->product->judul_produk }}" 
                                         class="product-image rounded-3 me-3">
                                    @else
                                    <div class="product-placeholder rounded-3 me-3 d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image"></i>
                                    </div>
                                    @endif
                                    <div class="product-details">
                                        <div class="product-name fw-semibold">{{ $order->product->judul_produk }}</div>
                                        <div class="product-quantity text-muted small">{{ $order->quantity }} x {{ $order->formatted_subtotal }}</div>
                                    </div>
                                </div>
                                <div class="product-price fw-bold text-primary">{{ $order->formatted_subtotal }}</div>
                            </div>

                            <!-- Product Access Link - Enhanced Section with Integrated Warning -->
                            @if($order->product->link)
                            <div class="product-link-section rounded-4 p-4 mb-4 position-relative">
                                <!-- Warning Alert Inside Card -->
                                <div class="alert alert-warning d-flex align-items-start mb-3" role="alert">
                                    <div class="flex-shrink-0 me-2">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-warning">
                                            <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <div class="small">
                                        <strong>Penting!</strong> Salin tautan ini sebelum meninggalkan halaman. Ini adalah akses permanen Anda ke konten yang dibeli.
                                    </div>
                                </div>

                                <div class="d-flex align-items-start mb-3">
                                    <div class="link-icon text-primary me-3">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="link-label text-muted small mb-2">Berikut adalah tautan ke pembelian Anda:</div>
                                        <div class="product-name-display fw-bold mb-3">{{ $order->product->judul_produk }}</div>
                                    </div>
                                </div>

                                <div class="row g-0 mb-3">
                                    <div class="col">
                                        <div class="link-container border border-2 border-primary rounded-3 overflow-hidden bg-white">
                                            <div class="row g-0">
                                                <div class="col-12 col-md-8">
                                                    <div class="link-display p-3">
                                                        <a href="{{ $order->product->link }}" 
                                                           target="_blank" 
                                                           class="product-link text-decoration-none d-block"
                                                           rel="noopener noreferrer"
                                                           id="productLink">
                                                            {{ $order->product->link }}
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <button class="copy-btn btn btn-primary w-100 h-100 d-flex align-items-center justify-content-center gap-2 border-0 rounded-0" 
                                                            onclick="copyProductLink()" 
                                                            id="copyButton">
                                                        <i class="bi bi-copy"></i> 
                                                        <span class="d-none d-md-inline">Salin</span>
                                                        <span class="d-md-none">Salin Tautan</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="link-info text-muted small">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Akses pembelian Anda secara instan • <strong class="text-warning">Simpan tautan ini sekarang!</strong>
                                </div>
                            </div>
                            @endif
                            @endif

                            <!-- Cost Breakdown -->
                            <div class="cost-breakdown rounded-3 p-3">
                                <div class="row mb-2">
                                    <div class="col-8">
                                        <span class="text-muted">Pengiriman ( melalui )</span>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span>Rp. 0</span>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-8">
                                        <span class="text-muted">Metode pembayaran</span>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span>{{ ucfirst(str_replace('_', ' ', $order->payment_method ?? 'Qris (Nobu)')) }}</span>
                                    </div>
                                </div>
                                @if($order->convenience_fee > 0)
                                <div class="row mb-2">
                                    <div class="col-8">
                                        <span class="text-muted">Biaya Kemudahan</span>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span>{{ $order->formatted_convenience_fee }}</span>
                                    </div>
                                </div>
                                @else
                                <div class="row mb-2">
                                    <div class="col-8">
                                        <span class="text-muted">Biaya Kemudahan</span>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span>Rp. 0</span>
                                    </div>
                                </div>
                                @endif
                                <div class="row mb-3">
                                    <div class="col-8">
                                        <span class="text-muted">Voucher</span>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span>Rp. 0</span>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-8">
                                        <span class="fw-bold fs-5">Total</span>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span class="fw-bold fs-5">{{ $order->formatted_total }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @else
                        <p class="success-subtitle text-center text-muted">
                            Pembayaran Anda berhasil, tetapi kami tidak dapat mengambil detail pesanan.<br>
                            <small>Silakan hubungi tim dukungan kami jika Anda memerlukan bantuan.</small>
                        </p>
                        @endif

                    </div>
                </div>
            </div>
        </div>
        
        <!-- Floating elements for visual appeal -->
        <div class="floating-shapes d-none d-lg-block">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </div>

    <!-- Success Toast Notification -->
    <div class="toast-notification" id="copyToast">
        <div class="toast-content d-flex align-items-center p-3">
            <div class="toast-icon me-2">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M9 16.17L4.83 12L3.41 13.41L9 19L21 7L19.59 5.59L9 16.17Z" fill="currentColor"/>
                </svg>
            </div>
            <div class="toast-text fw-semibold">Tautan berhasil disalin!</div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.success-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #a8caba 100%);
    padding: 2rem 0;
    position: relative;
    overflow: hidden;
}

.success-page::before {
    content: '';
    position: absolute;
    inset: 0;
    background: 
        radial-gradient(circle at 20% 20%, rgba(255,255,255,0.1) 2px, transparent 2px),
        radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 60px 60px, 80px 80px;
    animation: float 15s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { 
        transform: translateY(0px) rotate(0deg); 
        opacity: 0.8;
    }
    50% { 
        transform: translateY(-15px) rotate(2deg); 
        opacity: 1;
    }
}

.floating-shapes {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 1;
}

.shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.1;
    animation: floatShapes 12s infinite ease-in-out;
}

.shape-1 {
    width: 100px;
    height: 100px;
    background: linear-gradient(45deg, #667eea, #764ba2);
    top: 10%;
    left: 10%;
}

.shape-2 {
    width: 60px;
    height: 60px;
    background: linear-gradient(45deg, #764ba2, #667eea);
    top: 70%;
    right: 15%;
    animation-delay: -4s;
}

.shape-3 {
    width: 80px;
    height: 80px;
    background: linear-gradient(45deg, #a8caba, #667eea);
    top: 30%;
    right: 20%;
    animation-delay: -8s;
}

@keyframes floatShapes {
    0%, 100% { transform: translateY(0) scale(1); }
    33% { transform: translateY(-20px) scale(1.1); }
    66% { transform: translateY(10px) scale(0.9); }
}

.success-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 24px;
    padding: 2.5rem;
    box-shadow: 0 25px 50px rgba(102, 126, 234, 0.15);
    position: relative;
    z-index: 2;
    animation: slideUpCard 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

@keyframes slideUpCard {
    from {
        opacity: 0;
        transform: translateY(40px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.lynk-logo {
    font-size: 2rem;
    font-weight: 800;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 3px;
    margin: 0;
}

.success-icon .icon-bag {
    position: relative;
    display: inline-block;
    animation: bounce 1.2s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    filter: drop-shadow(0 10px 20px rgba(102, 126, 234, 0.2));
}

.check-mark {
    bottom: -8px;
    right: -8px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: 4px solid white;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: checkPop 1s cubic-bezier(0.68, -0.55, 0.265, 1.55) 0.4s both;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

@keyframes bounce {
    0% { transform: scale(0.3); opacity: 0; }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); opacity: 1; }
}

@keyframes checkPop {
    0% { transform: scale(0); }
    50% { transform: scale(1.3); }
    100% { transform: scale(1); }
}

.success-title {
    font-size: 1.75rem;
    font-weight: 700;
    background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1.2;
}

.product-item {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(255, 255, 255, 0.8) 100%);
    border: 1px solid rgba(102, 126, 234, 0.1) !important;
}

.product-image {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border: 2px solid rgba(102, 126, 234, 0.2);
}

.product-placeholder {
    width: 55px;
    height: 55px;
    background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    border: 2px solid rgba(102, 126, 234, 0.1);
    color: #94a3b8;
}

.product-link-section {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(255, 255, 255, 0.9) 100%);
    border: 1px solid rgba(102, 126, 234, 0.15);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.1);
    position: relative;
    overflow: hidden;
}

.product-link-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
}

.link-icon {
    padding: 8px;
    background: rgba(102, 126, 234, 0.1);
    border-radius: 8px;
    display: inline-flex;
}

.product-link {
    color: #667eea !important;
    font-size: 0.875rem;
    word-break: break-all;
    line-height: 1.5;
    font-weight: 500;
    transition: color 0.3s ease;
}

.product-link:hover {
    color: #764ba2 !important;
}

.copy-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease !important;
    font-size: 0.75rem;
    min-height: 60px;
}

.copy-btn:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%) !important;
    transform: translateY(-1px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4) !important;
}

.copy-btn.copied {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
}

.cost-breakdown {
    background: linear-gradient(135deg, rgba(248, 250, 252, 0.8) 0%, rgba(241, 245, 249, 0.6) 100%);
    border: 1px solid rgba(102, 126, 234, 0.08);
}

.share-btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    border: none !important;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.share-btn:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%) !important;
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
}

.toast-notification {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
    z-index: 1050;
    opacity: 0;
    transform: translateY(100px);
    transition: all 0.4s ease;
}

.toast-notification.show {
    opacity: 1;
    transform: translateY(0);
}

/* Responsive Design */
@media (max-width: 768px) {
    .success-card {
        padding: 1.5rem;
        margin: 1rem;
        border-radius: 20px;
    }
    
    .lynk-logo {
        font-size: 1.75rem;
    }
    
    .success-title {
        font-size: 1.5rem;
    }
    
    .copy-btn {
        min-height: 48px;
        font-size: 0.875rem;
    }
    
    .toast-notification {
        bottom: 20px;
        right: 20px;
        left: 20px;
    }
}

@media (max-width: 576px) {
    .product-item {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 1rem;
    }
    
    .product-info {
        width: 100%;
    }
    
    .link-container .row > div:first-child {
        border-bottom: 2px solid rgba(102, 126, 234, 0.2);
    }
}

/* Print styles */
@media print {
    .success-page {
        background: white;
        min-height: auto;
    }
    
    .success-card {
        box-shadow: none;
        border: 1px solid #ddd;
        background: white;
    }
    
    .share-btn, .floating-shapes, .toast-notification {
        display: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
function copyProductLink() {
    const productLink = document.getElementById('productLink');
    const copyButton = document.getElementById('copyButton');
    const toast = document.getElementById('copyToast');
    
    if (!productLink) return;
    
    const linkText = productLink.textContent.trim();
    
    navigator.clipboard.writeText(linkText).then(function() {
        showCopySuccess();
    }).catch(function(err) {
        console.error('Tidak dapat menyalin teks: ', err);
        fallbackCopyTextToClipboard(linkText);
    });
    
    function showCopySuccess() {
        const originalContent = copyButton.innerHTML;
        copyButton.innerHTML = '<i class="bi bi-check2"></i> Tersalin!';
        copyButton.classList.add('copied');
        
        toast.classList.add('show');
        
        if ('vibrate' in navigator) {
            navigator.vibrate(100);
        }
        
        setTimeout(() => {
            copyButton.innerHTML = originalContent;
            copyButton.classList.remove('copied');
        }, 3000);
        
        setTimeout(() => {
            toast.classList.remove('show');
        }, 4000);
    }
    
    function fallbackCopyTextToClipboard(text) {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        document.body.appendChild(textArea);
        textArea.select();
        
        try {
            const successful = document.execCommand('copy');
            if (successful) {
                showCopySuccess();
            }
        } catch (err) {
            console.error('Tidak dapat menyalin teks: ', err);
        }
        
        document.body.removeChild(textArea);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Enhanced animations
    const animatedElements = document.querySelectorAll('.product-link-section, .cost-breakdown, .product-item');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '0';
                entry.target.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    entry.target.style.transition = 'all 0.6s ease';
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, 300 + (index * 150));
                
                observer.unobserve(entry.target);
            }
        });
    });
    
    animatedElements.forEach(el => observer.observe(el));
});
</script>
@endpush