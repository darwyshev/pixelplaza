@extends('layouts.app')

@section('content')
<div class="min-vh-100 position-relative overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);">
    <!-- Animated Background Elements -->
    <div class="position-absolute top-0 start-0 w-100 h-100">
        <div class="floating-circle" style="top: 10%; left: 10%;"></div>
        <div class="floating-circle" style="top: 60%; right: 15%; animation-delay: -2s;"></div>
        <div class="floating-circle" style="bottom: 20%; left: 20%; animation-delay: -1s;"></div>
    </div>

    <div class="container py-5 position-relative">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6">
                
                <!-- Header Section dengan Animasi -->
                <div class="text-center mb-5 fade-in-up">
                    <div class="header-icon-container mb-4">
                        <div class="icon-wrapper">
                            <i class="fas fa-box-open text-white"></i>
                            <div class="icon-glow"></div>
                        </div>
                    </div>
                    <h1 class="display-5 text-white fw-bold mb-3 text-shadow">
                        Tambah Produk Baru
                    </h1>
                    <p class="lead text-white-75 mb-0">
                        Buat produk yang memukau dengan form yang mudah digunakan
                    </p>
                </div>

                <!-- Main Form Card dengan Glass Effect -->
                <div class="main-card fade-in-up" style="animation-delay: 0.2s;">
                    <div class="card-header-custom">
                        <h4 class="mb-0 text-white fw-semibold">
                            <i class="fas fa-edit me-2"></i>
                            Informasi Produk
                        </h4>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <form method="POST" enctype="multipart/form-data" action="{{ route('penjuals.store') }}">
                            @csrf

                            <!-- Foto Produk dengan Preview -->
                            <div class="form-group-custom mb-4">
                                <label class="form-label-custom">
                                    <i class="fas fa-camera gradient-icon me-2"></i>
                                    Foto Produk
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="file-upload-container">
                                    <input type="file" 
                                           class="file-input @error('foto_produk') is-invalid @enderror"
                                           id="foto_produk" 
                                           name="foto_produk" 
                                           accept="image/*"
                                           required>
                                    <div class="file-upload-area" id="fileUploadArea">
                                        <div class="upload-content">
                                            <i class="fas fa-cloud-upload-alt upload-icon mb-3"></i>
                                            <h5 class="mb-2">Klik atau seret foto di sini</h5>
                                            <p class="text-muted small">Format: JPG, PNG, GIF (Max: 5MB)</p>
                                        </div>
                                        <div class="preview-container d-none" id="previewContainer">
                                            <img id="imagePreview" class="preview-image" alt="Preview">
                                            <div class="preview-overlay">
                                                <button type="button" class="btn btn-sm btn-danger remove-image">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @error('foto_produk')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Judul Produk -->
                            <div class="form-group-custom mb-4">
                                <label for="judul_produk" class="form-label-custom">
                                    <i class="fas fa-tag gradient-icon me-2"></i>
                                    Nama Produk
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-container">
                                    <input type="text" 
                                           id="judul_produk" 
                                           name="judul_produk"
                                           class="form-control-custom @error('judul_produk') is-invalid @enderror"
                                           placeholder="Masukkan nama produk yang menarik..."
                                           value="{{ old('judul_produk') }}"
                                           required>
                                    <div class="input-icon">
                                        <i class="fas fa-sparkles"></i>
                                    </div>
                                </div>
                                @error('judul_produk')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Link Produk -->
                            <div class="form-group-custom mb-4">
                                <label for="link" class="form-label-custom">
                                    <i class="fas fa-link gradient-icon me-2"></i>
                                    Link Produk
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-container">
                                    <input type="url" 
                                           id="link" 
                                           name="link"
                                           class="form-control-custom @error('link') is-invalid @enderror"
                                           placeholder="https://example.com/produk-anda"
                                           value="{{ old('link') }}"
                                           required>
                                    <div class="input-icon">
                                        <i class="fas fa-external-link-alt"></i>
                                    </div>
                                </div>
                                <div class="form-hint mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Tambahkan link ke toko online, marketplace, atau website produk Anda
                                    </small>
                                </div>
                                @error('link')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Deskripsi Produk -->
                            <div class="form-group-custom mb-4">
                                <label for="deskripsi" class="form-label-custom">
                                    <i class="fas fa-align-left gradient-icon me-2"></i>
                                    Deskripsi Produk
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="textarea-container">
                                    <textarea id="deskripsi"
                                              name="deskripsi"
                                              rows="4"
                                              class="form-control-custom @error('deskripsi') is-invalid @enderror"
                                              placeholder="Ceritakan tentang produk Anda... Apa yang membuatnya special?"
                                              required>{{ old('deskripsi') }}</textarea>
                                    <div class="textarea-counter">
                                        <span id="charCount">0</span>/500 karakter
                                    </div>
                                </div>
                                @error('deskripsi')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Harga dengan Currency Formatter -->
                            <div class="form-group-custom mb-5">
                                <label for="harga" class="form-label-custom">
                                    <i class="fas fa-money-bill-wave gradient-icon me-2"></i>
                                    Harga Produk
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="price-input-container">
                                    <div class="currency-prefix">
                                        <span class="currency-symbol">Rp</span>
                                    </div>
                                    <input type="text" 
                                           id="harga"
                                           name="harga"
                                           class="form-control-custom price-input @error('harga') is-invalid @enderror"
                                           placeholder="0"
                                           value="{{ old('harga') }}"
                                           required>
                                    <input type="hidden" id="harga_raw" name="harga_raw">
                                </div>
                                <div class="price-suggestion mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-lightbulb me-1"></i>
                                        Tip: Harga yang kompetitif akan menarik lebih banyak pembeli
                                    </small>
                                </div>
                                @error('harga')
                                    <div class="error-message">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="action-buttons">
                                <a href="{{ url()->previous() }}" 
                                   class="btn btn-secondary-custom">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Batal
                                </a>
                                <button type="submit" 
                                        class="btn btn-primary-custom">
                                    <span class="btn-text">
                                        <i class="fas fa-plus-circle me-2"></i>
                                        Tambah Produk
                                    </span>
                                    <div class="btn-loader d-none">
                                        <i class="fas fa-spinner fa-spin me-2"></i>
                                        Menyimpan...
                                    </div>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="text-center mt-4 fade-in-up" style="animation-delay: 0.4s;">
                    <div class="info-badge">
                        <i class="fas fa-shield-alt me-2"></i>
                        Data Anda aman dan terenkripsi
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Global Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    25% { transform: translateY(-20px) rotate(5deg); }
    50% { transform: translateY(-10px) rotate(10deg); }
    75% { transform: translateY(-15px) rotate(-5deg); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.fade-in-up {
    animation: fadeInUp 0.6s ease-out forwards;
}

.slide-in-right {
    animation: slideInRight 0.5s ease-out;
}

/* Background Elements */
.floating-circle {
    position: absolute;
    width: 100px;
    height: 100px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    animation: float 6s ease-in-out infinite;
    backdrop-filter: blur(10px);
}

.text-shadow {
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.text-white-75 {
    color: rgba(255, 255, 255, 0.75) !important;
}

/* Header Icon */
.header-icon-container {
    position: relative;
    display: inline-block;
}

.icon-wrapper {
    position: relative;
    width: 100px;
    height: 100px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(20px);
    border: 2px solid rgba(255, 255, 255, 0.2);
    animation: pulse 2s infinite;
}

.icon-wrapper i {
    font-size: 2.5rem;
}

.icon-glow {
    position: absolute;
    top: -10px;
    left: -10px;
    right: -10px;
    bottom: -10px;
    background: linear-gradient(45deg, rgba(102, 126, 234, 0.5), rgba(248, 147, 251, 0.5));
    border-radius: 50%;
    z-index: -1;
    filter: blur(20px);
    animation: pulse 2s infinite;
}

/* Main Card */
.main-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    position: relative;
}

.main-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
}

.card-header-custom {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
    padding: 1.5rem 2rem;
    border-bottom: none;
}

/* Form Styles */
.form-group-custom {
    position: relative;
}

.form-label-custom {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    font-size: 1rem;
}

.gradient-icon {
    background: linear-gradient(45deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.form-control-custom {
    width: 100%;
    padding: 1rem 1.25rem;
    border: 2px solid #e2e8f0;
    border-radius: 15px;
    background: #ffffff;
    font-size: 1rem;
    transition: all 0.3s ease;
    position: relative;
}

.form-control-custom:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.input-container {
    position: relative;
}

.input-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #a0aec0;
    pointer-events: none;
    transition: all 0.3s ease;
}

.form-control-custom:focus + .input-icon {
    color: #667eea;
}

/* Form Hint */
.form-hint {
    margin-top: 0.5rem;
}

.form-hint small {
    color: #6b7280 !important;
    font-size: 0.875rem;
}

/* File Upload */
.file-upload-container {
    position: relative;
}

.file-input {
    position: absolute;
    opacity: 0;
    z-index: 10;
    width: 100%;
    height: 100%;
    cursor: pointer;
}

.file-upload-area {
    border: 3px dashed #cbd5e0;
    border-radius: 15px;
    padding: 3rem 2rem;
    text-align: center;
    transition: all 0.3s ease;
    background: #f8fafc;
    position: relative;
    overflow: hidden;
}

.file-upload-area:hover {
    border-color: #667eea;
    background: #f0f4ff;
}

.upload-icon {
    font-size: 3rem;
    color: #667eea;
    opacity: 0.7;
}

.preview-container {
    position: relative;
    max-width: 200px;
    margin: 0 auto;
}

.preview-image {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    border: 3px solid #667eea;
}

.preview-overlay {
    position: absolute;
    top: -10px;
    right: -10px;
}

/* Textarea */
.textarea-container {
    position: relative;
}

.textarea-counter {
    position: absolute;
    bottom: 10px;
    right: 15px;
    font-size: 0.875rem;
    color: #a0aec0;
    background: rgba(255, 255, 255, 0.9);
    padding: 2px 6px;
    border-radius: 4px;
}

/* Price Input */
.price-input-container {
    position: relative;
    display: flex;
    align-items: center;
    background: #ffffff;
    border: 2px solid #e2e8f0;
    border-radius: 15px;
    transition: all 0.3s ease;
    overflow: hidden;
}

.price-input-container:focus-within {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    transform: translateY(-2px);
}

.currency-prefix {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 1rem 1.25rem;
    font-weight: 700;
    font-size: 1.1rem;
}

.currency-symbol {
    display: flex;
    align-items: center;
}

.price-input {
    border: none !important;
    border-radius: 0 !important;
    flex: 1;
    padding: 1rem 1.25rem;
    font-size: 1.1rem;
    font-weight: 600;
    background: transparent;
}

.price-input:focus {
    outline: none;
    box-shadow: none !important;
    transform: none !important;
}

.price-suggestion {
    margin-top: 0.5rem;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    flex-wrap: wrap;
}

.btn-secondary-custom {
    padding: 1rem 2rem;
    border: 2px solid #e2e8f0;
    background: #ffffff;
    color: #4a5568;
    border-radius: 15px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    min-width: 140px;
}

.btn-secondary-custom:hover {
    background: #f7fafc;
    border-color: #cbd5e0;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    color: #2d3748;
}

.btn-primary-custom {
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    border-radius: 15px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    min-width: 180px;
    position: relative;
    overflow: hidden;
}

.btn-primary-custom::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.btn-primary-custom:hover::before {
    left: 100%;
}

.btn-primary-custom:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
}

.btn-primary-custom:active {
    transform: translateY(-1px);
}

/* Error Messages */
.error-message {
    color: #e53e3e;
    font-size: 0.875rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    animation: slideInRight 0.3s ease;
}

/* Info Badge */
.info-badge {
    display: inline-flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.15);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    font-size: 0.875rem;
}

/* Link Validation Styles */
.link-valid {
    border-color: #10b981 !important;
}

.link-invalid {
    border-color: #ef4444 !important;
}

.link-status {
    position: absolute;
    right: 50px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 0.875rem;
    pointer-events: none;
}

.link-status.valid {
    color: #10b981;
}

.link-status.invalid {
    color: #ef4444;
}

/* Required Field Indicator */
.text-danger {
    color: #e53e3e !important;
}

/* Custom validation styles */
.form-control-custom:invalid {
    border-color: #fed7d7;
}

.form-control-custom:valid {
    border-color: #c6f6d5;
}

/* Responsive */
@media (max-width: 768px) {
    .container {
        padding-left: 1rem;
        padding-right: 1rem;
    }
    
    .card-body {
        padding: 2rem 1.5rem !important;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-secondary-custom,
    .btn-primary-custom {
        width: 100%;
        justify-content: center;
    }
    
    .floating-circle {
        width: 60px;
        height: 60px;
    }
    
    .upload-icon {
        font-size: 2rem;
    }
    
    .file-upload-area {
        padding: 2rem 1rem;
    }
}

@media (max-width: 576px) {
    .display-5 {
        font-size: 1.75rem;
    }
    
    .header-icon-container .icon-wrapper {
        width: 80px;
        height: 80px;
    }
    
    .header-icon-container .icon-wrapper i {
        font-size: 2rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // File Upload Preview
    const fileInput = document.getElementById('foto_produk');
    const fileUploadArea = document.getElementById('fileUploadArea');
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const uploadContent = fileUploadArea.querySelector('.upload-content');

    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                uploadContent.classList.add('d-none');
                previewContainer.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        }
    });

    // Remove image
    document.querySelector('.remove-image').addEventListener('click', function() {
        fileInput.value = '';
        uploadContent.classList.remove('d-none');
        previewContainer.classList.add('d-none');
        imagePreview.src = '';
    });

    // Link validation
    const linkInput = document.getElementById('link');
    const linkContainer = linkInput.parentElement;
    
    if (linkInput) {
        // Create status element
        const linkStatus = document.createElement('div');
        linkStatus.className = 'link-status';
        linkContainer.appendChild(linkStatus);

        linkInput.addEventListener('input', function() {
            const url = this.value.trim();
            
            if (url === '') {
                // Reset styles for empty input
                this.classList.remove('link-valid', 'link-invalid');
                linkStatus.textContent = '';
                linkStatus.className = 'link-status';
                return;
            }
            
            // Simple URL validation
            const urlPattern = /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/;
            
            if (urlPattern.test(url)) {
                this.classList.add('link-valid');
                this.classList.remove('link-invalid');
                linkStatus.innerHTML = '<i class="fas fa-check-circle"></i>';
                linkStatus.className = 'link-status valid';
            } else {
                this.classList.add('link-invalid');
                this.classList.remove('link-valid');
                linkStatus.innerHTML = '<i class="fas fa-times-circle"></i>';
                linkStatus.className = 'link-status invalid';
            }
        });

        // Auto-add https:// if not present
        linkInput.addEventListener('blur', function() {
            const url = this.value.trim();
            if (url && !url.match(/^https?:\/\//)) {
                this.value = 'https://' + url;
                // Trigger validation again
                linkInput.dispatchEvent(new Event('input'));
            }
        });
    }

    // Character counter for textarea
    const textarea = document.getElementById('deskripsi');
    const charCount = document.getElementById('charCount');
    
    if (textarea && charCount) {
        // Initialize counter with existing content
        charCount.textContent = textarea.value.length;
        
        textarea.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = count;
            
            if (count > 450) {
                charCount.style.color = '#e53e3e';
            } else if (count > 350) {
                charCount.style.color = '#f56500';
            } else {
                charCount.style.color = '#a0aec0';
            }
        });
    }

    // Price formatting
    const priceInput = document.getElementById('harga');
    const priceRaw = document.getElementById('harga_raw');
    
    if (priceInput) {
        priceInput.addEventListener('input', function() {
            let value = this.value.replace(/[^\d]/g, '');
            priceRaw.value = value;
            
            if (value) {
                this.value = new Intl.NumberFormat('id-ID').format(value);
            }
        });
    }

    // Form submission with validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const submitBtn = document.querySelector('.btn-primary-custom');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoader = submitBtn.querySelector('.btn-loader');
        
        // Check if all required fields are filled
        const requiredFields = this.querySelectorAll('[required]');
        let allValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                allValid = false;
                field.classList.add('is-invalid');
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        if (allValid) {
            btnText.classList.add('d-none');
            btnLoader.classList.remove('d-none');
            submitBtn.disabled = true;
        }
    });

    // Real-time validation for required fields
    const requiredInputs = document.querySelectorAll('[required]');
    requiredInputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
            }
        });
        
        input.addEventListener('blur', function() {
            if (!this.value.trim()) {
                this.classList.add('is-invalid');
            }
        });
    });
});
</script>
@endsection