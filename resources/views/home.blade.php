<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pixel Plaza</title>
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
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-gradient {
            background: linear-gradient(45deg, #667eea, #764ba2);
        }
        
        .btn-gradient:hover {
            background: linear-gradient(45deg, #5a67d8, #6b46c1);
        }

        .btn-no-animation:hover {
            transform: none;
        }

        .card-no-animation:hover {
            transform: none;
        }

        .search-gradient {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .search-shadow {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .search-input:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            border-color: #6366f1;
        }

        .search-suggestion {
            transition: all 0.2s ease-in-out;
        }

        .search-suggestion:hover {
            background: rgba(99, 102, 241, 0.05);
            transform: translateY(-1px);
        }

        .popular-search:hover {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }

        .profile-img {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }
    </style>
</head>

<body class="bg-gray-50 font-inter">
    <!-- Hero Section -->
    <section class="hero-gradient text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000" class="w-full h-full">
                <polygon fill="white" fill-opacity="0.1" points="0,1000 1000,0 1000,1000"/>
            </svg>
        </div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-7/12 mb-8 lg:mb-0">
                    <h1 class="text-4xl lg:text-5xl font-bold mb-6 leading-tight">
                        Tempat Terbaik <br >Jual Produk Digital
                        <span class="block text-3xl lg:text-4xl mt-2"> Di Indonesia</span>
                    </h1>
                    <p class="text-xl mb-8 opacity-90 leading-relaxed">
                        Ribuan kreator telah bergabung dan menghasilkan jutaan rupiah.
                    </p>
                    <div class="flex gap-4 flex-wrap">
                        <a href="/register" class="border-2 border-white text-white px-6 py-3 rounded-full font-semibold hover:bg-white hover:text-gray-800 transition-colors duration-300 inline-flex items-center btn-no-animation">
                            <i class="fas fa-plus mr-2"></i>Mulai Jual
                        </a>
                    </div>
                </div>
                <div class="lg:w-5/12 text-center">
                    <div class="glass-card p-6 rounded-3xl floating-animation">
                        <div class="grid grid-cols-3 gap-4 text-center">
                            <div>
                                <div class="mb-3">
                                    <i class="fas fa-users text-4xl opacity-75"></i>
                                </div>
                                <h4 class="text-xl font-bold mb-2">50K+</h4>
                                <small class="opacity-75">Kreator</small>
                            </div>
                            <div>
                                <div class="mb-3">
                                    <i class="fas fa-box text-4xl opacity-75"></i>
                                </div>
                                <h4 class="text-xl font-bold mb-2">15K+</h4>
                                <small class="opacity-75">Produk</small>
                            </div>
                            <div>
                                <div class="mb-3">
                                    <i class="fas fa-star text-4xl opacity-75"></i>
                                </div>
                                <h4 class="text-xl font-bold mb-2">4.9</h4>
                                <small class="opacity-75">Rating</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 card-no-animation">
                    <div class="w-16 h-16 bg-gradient-to-r from-red-400 to-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-2">50K+</div>
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Pengguna Aktif</div>
                </div>
                
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 card-no-animation">
                    <div class="w-16 h-16 bg-gradient-to-r from-teal-400 to-teal-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-box text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-2">15K+</div>
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Produk Digital</div>
                </div>
                
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 card-no-animation">
                    <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-handshake text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-2">100K+</div>
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Transaksi</div>
                </div>
                
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 card-no-animation">
                    <div class="w-16 h-16 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-star text-white text-2xl"></i>
                    </div>
                    <div class="text-3xl font-bold text-gray-800 mb-2">4.9</div>
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Rating Rata-rata</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Best Sellers Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Penjual Terbaik</h2>
                <p class="text-gray-600">Kreator terpopuler dengan produk berkualitas tinggi</p>
            </div>
           
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- F14 Store -->
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 relative overflow-hidden card-no-animation">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-red-400 to-red-500"></div>
                    <div class="w-16 h-16 rounded-full mx-auto mb-4 overflow-hidden border-3 border-white shadow-md profile-img">
                        F14
                    </div>
                    <div class="text-lg font-bold text-gray-800 mb-2">@F14 store</div>
                    <div class="text-sm text-gray-600 mb-4 leading-relaxed">
                      Digital Marketing Specialist dengan 5+ tahun pengalaman membuat strategi pemasaran yang efektif
                    </div>
                    <div class="flex justify-between mb-4">
                        <div class="text-center flex-1">
                            <span class="block text-lg font-bold text-primary-blue">23</span>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">Produk</span>
                        </div>
                        <div class="text-center flex-1">
                            <span class="block text-lg font-bold text-primary-blue">4.3</span>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">Rating</span>
                        </div>
                    </div>
                    <div class="flex justify-center gap-2">
                        <a href="#" class="w-8 h-8 bg-gray-100 hover:bg-primary-blue hover:text-white rounded-lg flex items-center justify-center text-gray-600 transition-colors duration-300 btn-no-animation">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-gray-100 hover:bg-primary-blue hover:text-white rounded-lg flex items-center justify-center text-gray-600 transition-colors duration-300 btn-no-animation">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-gray-100 hover:bg-primary-blue hover:text-white rounded-lg flex items-center justify-center text-gray-600 transition-colors duration-300 btn-no-animation">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>

                <!-- Sarah Digital -->
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 relative overflow-hidden card-no-animation">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-red-400 to-red-500"></div>
                    <div class="w-16 h-16 rounded-full mx-auto mb-4 overflow-hidden border-3 border-white shadow-md profile-img">
                        SD
                    </div>
                    <div class="text-lg font-bold text-gray-800 mb-2">@sarah.digital</div>
                    <div class="text-sm text-gray-600 mb-4 leading-relaxed">
                        Digital Marketing Specialist dengan 5+ tahun pengalaman membuat strategi pemasaran yang efektif
                    </div>
                    <div class="flex justify-between mb-4">
                        <div class="text-center flex-1">
                            <span class="block text-lg font-bold text-primary-blue">45</span>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">Produk</span>
                        </div>
                        <div class="text-center flex-1">
                            <span class="block text-lg font-bold text-primary-blue">4.9</span>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">Rating</span>
                        </div>
                    </div>
                    <div class="flex justify-center gap-2">
                        <a href="#" class="w-8 h-8 bg-gray-100 hover:bg-primary-blue hover:text-white rounded-lg flex items-center justify-center text-gray-600 transition-colors duration-300 btn-no-animation">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-gray-100 hover:bg-primary-blue hover:text-white rounded-lg flex items-center justify-center text-gray-600 transition-colors duration-300 btn-no-animation">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-gray-100 hover:bg-primary-blue hover:text-white rounded-lg flex items-center justify-center text-gray-600 transition-colors duration-300 btn-no-animation">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>

                <!-- Ridho HLM -->
                <div class="bg-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 border border-gray-100 relative overflow-hidden card-no-animation">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-red-400 to-red-500"></div>
                    <div class="w-16 h-16 rounded-full mx-auto mb-4 overflow-hidden border-3 border-white shadow-md profile-img">
                        RH
                    </div>
                    <div class="text-lg font-bold text-gray-800 mb-2">@ridho hlm</div>
                    <div class="text-sm text-gray-600 mb-4 leading-relaxed">
                        Digital Marketing Specialist dengan 5+ tahun pengalaman membuat strategi pemasaran yang efektif
                    </div>
                    <div class="flex justify-between mb-4">
                        <div class="text-center flex-1">
                            <span class="block text-lg font-bold text-primary-blue">45</span>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">Produk</span>
                        </div>
                        <div class="text-center flex-1">
                            <span class="block text-lg font-bold text-primary-blue">4.9</span>
                            <span class="text-xs text-gray-500 uppercase tracking-wider">Rating</span>
                        </div>
                    </div>
                    <div class="flex justify-center gap-2">
                        <a href="#" class="w-8 h-8 bg-gray-100 hover:bg-primary-blue hover:text-white rounded-lg flex items-center justify-center text-gray-600 transition-colors duration-300 btn-no-animation">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-gray-100 hover:bg-primary-blue hover:text-white rounded-lg flex items-center justify-center text-gray-600 transition-colors duration-300 btn-no-animation">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-8 h-8 bg-gray-100 hover:bg-primary-blue hover:text-white rounded-lg flex items-center justify-center text-gray-600 transition-colors duration-300 btn-no-animation">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Kategori Populer</h2>
                <p class="text-gray-600">Temukan produk digital sesuai kebutuhan Anda</p>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="bg-white rounded-2xl p-4 text-center shadow-md hover:shadow-lg transition-shadow duration-300 cursor-pointer card-no-animation">
                    <div class="w-12 h-12 bg-gradient-to-r from-red-400 to-red-500 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-book text-white text-lg"></i>
                    </div>
                    <div class="font-semibold text-gray-800 mb-1 text-sm">E-book</div>
                    <div class="text-xs text-gray-500">2.3K+ produk</div>
                </div>
                
                <div class="bg-white rounded-2xl p-4 text-center shadow-md hover:shadow-lg transition-shadow duration-300 cursor-pointer card-no-animation">
                    <div class="w-12 h-12 bg-gradient-to-r from-teal-400 to-teal-500 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-laptop text-white text-lg"></i>
                    </div>
                    <div class="font-semibold text-gray-800 mb-1 text-sm">Template</div>
                    <div class="text-xs text-gray-500">5.7K+ produk</div>
                </div>
                
                <div class="bg-white rounded-2xl p-4 text-center shadow-md hover:shadow-lg transition-shadow duration-300 cursor-pointer card-no-animation">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-400 to-blue-500 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-palette text-white text-lg"></i>
                    </div>
                    <div class="font-semibold text-gray-800 mb-1 text-sm">Desain</div>
                    <div class="text-xs text-gray-500">1.8K+ produk</div>
                </div>
                
                <div class="bg-white rounded-2xl p-4 text-center shadow-md hover:shadow-lg transition-shadow duration-300 cursor-pointer card-no-animation">
                    <div class="w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-graduation-cap text-white text-lg"></i>
                    </div>
                    <div class="font-semibold text-gray-800 mb-1 text-sm">Kelas Online</div>
                    <div class="text-xs text-gray-500">980+ produk</div>
                </div>
                
                <div class="bg-white rounded-2xl p-4 text-center shadow-md hover:shadow-lg transition-shadow duration-300 cursor-pointer card-no-animation">
                    <div class="w-12 h-12 bg-gradient-to-r from-pink-400 to-pink-500 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-child text-white text-lg"></i>
                    </div>
                    <div class="font-semibold text-gray-800 mb-1 text-sm">Anak</div>
                    <div class="text-xs text-gray-500">3.2K+ produk</div>
                </div>
                
                <div class="bg-white rounded-2xl p-4 text-center shadow-md hover:shadow-lg transition-shadow duration-300 cursor-pointer card-no-animation">
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-400 to-purple-500 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-camera text-white text-lg"></i>
                    </div>
                    <div class="font-semibold text-gray-800 mb-1 text-sm">Preset</div>
                    <div class="text-xs text-gray-500">1.5K+ produk</div>
                </div>
            </div>
        </div>
    </section>

    <!-- How Creators Using Pixel Plaza -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-gray-200">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Bagaimana Kreator Menggunakan Pixel Plaza</h2>
                <p class="text-gray-600">Berbagai cara untuk memonetisasi kreativitas dan keahlian Anda</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gradient-to-br from-red-400 to-red-500 text-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 card-no-animation">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                        <i class="fas fa-book text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-3">Produk Digital</h4>
                    <p class="opacity-90 leading-relaxed text-sm">Jual e-book, desain, template, atau file digital lain melalui sistem aman Pixel Plaza dengan komisi terjangkau.</p>
                </div>

                <div class="bg-gradient-to-br from-teal-400 to-teal-500 text-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 card-no-animation">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                        <i class="fas fa-graduation-cap text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-3">Kelas Virtual</h4>
                    <p class="opacity-90 leading-relaxed text-sm">Bagikan pengetahuanmu secara online. Atur sendiri durasi, materi, dan harga kelas sesuai keahlianmu.</p>
                </div>

                <div class="bg-gradient-to-br from-yellow-400 to-orange-400 text-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 card-no-animation">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                        <i class="fas fa-link text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-3">Link Terpusat</h4>
                    <p class="opacity-90 leading-relaxed text-sm">Gabungkan semua akun media sosial dan portofoliomu di satu tempat. Mudahkan pengikut menjangkaumu.</p>
                </div>

                <div class="bg-gradient-to-br from-purple-400 to-purple-500 text-white rounded-2xl p-6 text-center shadow-md hover:shadow-lg transition-shadow duration-300 card-no-animation">
                    <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-sm">
                        <i class="fas fa-cog text-2xl"></i>
                    </div>
                    <h4 class="text-lg font-bold mb-3">Kustomisasi</h4>
                    <p class="opacity-90 leading-relaxed text-sm">Kustomisasi katalogmu dengan sesuka hati</p>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="text-center mt-12">
                <div class="bg-white rounded-2xl shadow-md p-8 border border-gray-200">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3">Siap Memulai Perjalanan Kreatifmu?</h3>
                    <p class="text-gray-600 mb-6">Bergabunglah dengan ribuan kreator yang telah mempercayai Pixel Plaza untuk mengembangkan bisnis digital mereka.</p>
                    <div class="flex gap-4 justify-center flex-wrap">
                        <a href="#" onclick="openCreateStore()" class="btn-gradient text-white px-6 py-3 rounded-full font-semibold hover:shadow-lg transition-shadow duration-300 inline-flex items-center btn-no-animation">
                            <i class="fas fa-rocket mr-2"></i>Mulai Gratis Sekarang
                        </a>
                        <a href="pelajari-lebih-lanjut" class="border-2 border-primary-blue text-primary-blue px-6 py-3 rounded-full font-semibold hover:bg-primary-blue hover:text-white transition-colors duration-300 inline-flex items-center btn-no-animation">
                            <i class="fas fa-info-circle mr-2"></i>Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 hero-gradient">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center text-white gap-8">
                <div class="lg:w-8/12 mb-6 lg:mb-0">
                    <h2 class="text-2xl lg:text-3xl font-bold mb-3">Mulai Jual Produk Digital Anda</h2>
                    <p class="text-lg opacity-90">Bergabunglah dengan ribuan kreator yang sudah menghasilkan jutaan rupiah dari karya mereka.</p>
                </div>
                <div class="lg:w-4/12 text-center lg:text-right">
                    <a href="#" onclick="openCreateStore()" class="bg-white text-gray-800 px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition-colors duration-300 inline-flex items-center btn-no-animation">
                        <i class="fas fa-rocket mr-2"></i>Mulai Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-50 py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="mb-6 lg:mb-0">
                    <h5 class="text-lg font-bold text-gray-800 mb-3">