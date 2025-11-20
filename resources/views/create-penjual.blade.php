<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Toko - Pixel Plaza</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'primary-blue': '#6366f1',
                        'dark-blue': '#4f46e5',
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .btn-gradient {
            background: linear-gradient(45deg, #667eea, #764ba2);
        }
        
        .btn-gradient:hover {
            background: linear-gradient(45deg, #5a67d8, #6b46c1);
        }

        .step-active {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }

        .step-completed {
            background: #10b981;
            color: white;
        }

        .step-inactive {
            background: #e5e7eb;
            color: #6b7280;
        }

        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>

<body class="bg-gray-50 font-inter">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-100">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-shopping-bag mr-2 text-primary-blue"></i>Pixel Plaza
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    <a href="/" class="text-gray-600 hover:text-gray-800 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Home
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="gradient-bg text-white py-16">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto">
                <div class="floating-animation mb-8">
                    <div class="w-24 h-24 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto backdrop-blur-sm">
                        <i class="fas fa-store text-4xl"></i>
                    </div>
                </div>
                <h1 class="text-4xl lg:text-5xl font-bold mb-6">Buat Toko Digital Anda</h1>
                <p class="text-xl opacity-90 mb-8">Mulai perjalanan sebagai kreator digital dan raih penghasilan dari karya Anda</p>
                
                <!-- Progress Steps -->
                <div class="flex justify-center items-center gap-4 mb-8">
                    <div class="flex items-center">
                        <div class="step-active w-10 h-10 rounded-full flex items-center justify-center font-semibold">1</div>
                        <span class="ml-2 text-sm opacity-90">Informasi Toko</span>
                    </div>
                    <div class="w-8 h-0.5 bg-white opacity-30"></div>
                    <div class="flex items-center">
                        <div class="step-inactive w-10 h-10 rounded-full flex items-center justify-center font-semibold">2</div>
                        <span class="ml-2 text-sm opacity-90">Verifikasi</span>
                    </div>
                    <div class="w-8 h-0.5 bg-white opacity-30"></div>
                    <div class="flex items-center">
                        <div class="step-inactive w-10 h-10 rounded-full flex items-center justify-center font-semibold">3</div>
                        <span class="ml-2 text-sm opacity-90">Selesai</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Form Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-3xl shadow-lg p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Toko</h2>
                            
                            <form id="storeForm" class="space-y-6">
                                <!-- Store Name -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Toko *</label>
                                    <input type="text" id="storeName" required 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-blue focus:border-transparent"
                                           placeholder="Masukkan nama toko Anda">
                                    <p class="text-xs text-gray-500 mt-1">URL toko: pixelplaza.com/<span id="storeUrl">nama-toko</span></p>
                                </div>

                                <!-- Store Description -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Toko *</label>
                                    <textarea id="storeDescription" required rows="4"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-blue focus:border-transparent"
                                              placeholder="Ceritakan tentang toko dan produk yang akan Anda jual..."></textarea>
                                    <p class="text-xs text-gray-500 mt-1">Maksimal 500 karakter</p>
                                </div>

                                <!-- Category -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Utama *</label>
                                    <select id="storeCategory" required 
                                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-blue focus:border-transparent">
                                        <option value="">Pilih kategori utama</option>
                                        <option value="ebook">E-book & Digital Publishing</option>
                                        <option value="template">Template & Design</option>
                                        <option value="course">Kelas Online & Edukasi</option>
                                        <option value="graphic">Desain Grafis</option>
                                        <option value="photography">Fotografi & Preset</option>
                                        <option value="music">Musik & Audio</option>
                                        <option value="software">Software & Tools</option>
                                        <option value="other">Lainnya</option>
                                    </select>
                                </div>

                                <!-- Contact Information -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email Kontak *</label>
                                        <input type="email" id="contactEmail" required 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-blue focus:border-transparent"
                                               placeholder="email@domain.com">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">No. WhatsApp</label>
                                        <input type="tel" id="whatsappNumber" 
                                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-blue focus:border-transparent"
                                               placeholder="+62812345678">
                                    </div>
                                </div>

                                <!-- Social Media -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-4">Media Sosial (Opsional)</label>
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-gradient-to-r from-pink-500 to-orange-500 rounded-lg flex items-center justify-center">
                                                <i class="fab fa-instagram text-white"></i>
                                            </div>
                                            <input type="text" id="instagram" 
                                                   class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-blue focus:border-transparent"
                                                   placeholder="@username">
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                                                <i class="fab fa-twitter text-white"></i>
                                            </div>
                                            <input type="text" id="twitter" 
                                                   class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-blue focus:border-transparent"
                                                   placeholder="@username">
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-red-500 rounded-lg flex items-center justify-center">
                                                <i class="fab fa-youtube text-white"></i>
                                            </div>
                                            <input type="text" id="youtube" 
                                                   class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-blue focus:border-transparent"
                                                   placeholder="Channel URL">
                                        </div>
                                    </div>
                                </div>

                                <!-- Store Logo -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Logo Toko</label>
                                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-primary-blue transition-colors cursor-pointer" 
                                         onclick="document.getElementById('logoUpload').click()">
                                        <div class="mb-4">
                                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                                        </div>
                                        <p class="text-gray-600 mb-2">Klik untuk upload logo atau drag & drop</p>
                                        <p class="text-xs text-gray-500">PNG, JPG hingga 2MB. Ukuran rekomendasi: 300x300px</p>
                                        <input type="file" id="logoUpload" class="hidden" accept="image/*">
                                    </div>
                                </div>

                                <!-- Terms Agreement -->
                                <div class="flex items-start gap-3 p-4 bg-gray-50 rounded-xl">
                                    <input type="checkbox" id="agreeTerms" required class="mt-1">
                                    <label for="agreeTerms" class="text-sm text-gray-700">
                                        Saya setuju dengan <a href="#" class="text-primary-blue hover:underline">Syarat & Ketentuan</a> 
                                        dan <a href="#" class="text-primary-blue hover:underline">Kebijakan Privasi</a> Pixel Plaza.
                                        Saya juga memahami bahwa informasi yang saya berikan akan digunakan untuk verifikasi toko.
                                    </label>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" 
                                        class="w-full btn-gradient text-white py-4 rounded-xl font-semibold hover:shadow-lg transition-all duration-300 flex items-center justify-center">
                                    <i class="fas fa-arrow-right mr-2"></i>
                                    Lanjutkan ke Verifikasi
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-8 space-y-6">
                            <!-- Benefits -->
                            <div class="bg-white rounded-3xl shadow-lg p-6">
                                <h3 class="text-lg font-bold text-gray-800 mb-4">✨ Manfaat Bergabung</h3>
                                <div class="space-y-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-check text-green-600 text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-700">Komisi rendah, hanya 5%</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-check text-green-600 text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-700">Sistem pembayaran otomatis</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-check text-green-600 text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-700">Analytics & laporan detail</span>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-check text-green-600 text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-700">Support 24/7</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Tips -->
                            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl p-6 border border-blue-100">
                                <h3 class="text-lg font-bold text-gray-800 mb-4">💡 Tips Sukses</h3>
                                <div class="space-y-3 text-sm text-gray-700">
                                    <p>• Gunakan nama toko yang mudah diingat dan mencerminkan brand Anda</p>
                                    <p>• Tulis deskripsi yang jelas dan menarik untuk menarik pembeli</p>
                                    <p>• Upload logo berkualitas tinggi untuk terlihat profesional</p>
                                    <p>• Lengkapi semua informasi untuk meningkatkan kepercayaan</p>
                                </div>
                            </div>

                            <!-- Support -->
                            <div class="bg-white rounded-3xl shadow-lg p-6 text-center">
                                <div class="w-16 h-16 bg-gradient-to-r from-primary-blue to-dark-blue rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i class="fas fa-headset text-white text-2xl"></i>
                                </div>
                                <h3 class="font-bold text-gray-800 mb-2">Butuh Bantuan?</h3>
                                <p class="text-sm text-gray-600 mb-4">Tim support kami siap membantu Anda 24/7</p>
                                <a href="#" class="btn-gradient text-white px-6 py-2 rounded-full text-sm font-semibold hover:shadow-lg transition-all duration-300 inline-flex items-center">
                                    <i class="fas fa-comment mr-2"></i>Chat Support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-8 text-center transform transition-all duration-300 scale-95 opacity-0" id="successModalContent">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-check text-green-600 text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Berhasil Dikirim!</h3>
            <p class="text-gray-600 mb-6">Informasi toko Anda telah berhasil dikirim. Tim kami akan melakukan verifikasi dalam 1-2 hari kerja.</p>
            <p class="text-sm text-gray-500 mb-6">Anda akan menerima email konfirmasi setelah verifikasi selesai.</p>
            <button onclick="closeSuccessModal()" class="w-full btn-gradient text-white py-3 rounded-xl font-semibold">
                Oke, Mengerti
            </button>
        </div>
    </div>

    <script>
        // Update store URL preview
        document.getElementById('storeName').addEventListener('input', function() {
            const storeName = this.value.toLowerCase().replace(/[^a-z0-9]/g, '-').replace(/-+/g, '-');
            document.getElementById('storeUrl').textContent = storeName || 'nama-toko';
        });

        // Handle form submission
        document.getElementById('storeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate required fields
            const requiredFields = ['storeName', 'storeDescription', 'storeCategory', 'contactEmail'];
            let isValid = true;
            
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (!field.value.trim()) {
                    field.classList.add('border-red-500');
                    isValid = false;
                } else {
                    field.classList.remove('border-red-500');
                }
            });
            
            // Check terms agreement
            if (!document.getElementById('agreeTerms').checked) {
                isValid = false;
                alert('Anda harus menyetujui Syarat & Ketentuan untuk melanjutkan');
                return;
            }
            
            if (!isValid) {
                alert('Mohon lengkapi semua field yang wajib diisi');
                return;
            }
            
            // Simulate form submission
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                showSuccessModal();
            }, 2000);
        });

        // Handle file upload
        document.getElementById('logoUpload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const uploadArea = document.querySelector('.border-dashed');
                    uploadArea.innerHTML = `
                        <img src="${e.target.result}" alt="Preview" class="max-w-full max-h-32 mx-auto rounded-lg mb-2">
                        <p class="text-sm text-gray-600">Logo berhasil diupload</p>
                        <p class="text-xs text-gray-500 mt-1">Klik untuk mengganti</p>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });

        // Show success modal
        function showSuccessModal() {
            const modal = document.getElementById('successModal');
            const modalContent = document.getElementById('successModalContent');
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        // Close success modal
        function closeSuccessModal() {
            const modal = document.getElementById('successModal');
            const modalContent = document.getElementById('successModalContent');
            
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                // Redirect to homepage or dashboard
                window.location.href = '/';
            }, 300);
        }

        // Character counter for description
        document.getElementById('storeDescription').addEventListener('input', function() {
            const maxLength = 500;
            const currentLength = this.value.length;
            const helpText = this.nextElementSibling;
            
            helpText.textContent = `${currentLength}/${maxLength} karakter`;
            
            if (currentLength > maxLength) {
                helpText.classList.add('text-red-500');
                this.classList.add('border-red-500');
            } else {
                helpText.classList.remove('text-red-500');
                this.classList.remove('border-red-500');
            }
        });

        // Drag and drop functionality
        const uploadArea = document.querySelector('.border-dashed');
        
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('border-primary-blue', 'bg-blue-50');
        });
        
        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('border-primary-blue', 'bg-blue-50');
        });
        
        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('border-primary-blue', 'bg-blue-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const file = files[0];
                if (file.type.startsWith('image/')) {
                    document.getElementById('logoUpload').files = files;
                    document.getElementById('logoUpload').dispatchEvent(new Event('change'));
                }
            }
        });

        // Auto-format WhatsApp number
        document.getElementById('whatsappNumber').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.startsWith('62')) {
                value = '+' + value;
            } else if (value.startsWith('0')) {
                value = '+62' + value.substring(1);
            } else if (value && !value.startsWith('+62')) {
                value = '+62' + value;
            }
            this.value = value;
        });

        // Real-time validation
        const inputs = document.querySelectorAll('input[required], textarea[required], select[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('border-red-500');
                } else {
                    this.classList.remove('border-red-500');
                }
            });
        });

        // Email validation
        document.getElementById('contactEmail').addEventListener('blur', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (this.value && !emailRegex.test(this.value)) {
                this.classList.add('border-red-500');
                this.nextElementSibling?.remove();
                const errorMsg = document.createElement('p');
                errorMsg.className = 'text-xs text-red-500 mt-1';
                errorMsg.textContent = 'Format email tidak valid';
                this.parentNode.appendChild(errorMsg);
            } else {
                this.classList.remove('border-red-500');
                const errorMsg = this.parentNode.querySelector('.text-red-500');
                errorMsg?.remove();
            }
        });
    </script>

</body>
</html>