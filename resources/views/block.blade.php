@extends('sidebar')

@section('title', 'PIXEL PLAZA - Add New Block')
@section('page-title', 'Add New Block')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 rounded-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black bg-opacity-10"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white bg-opacity-5 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white bg-opacity-5 rounded-full -ml-24 -mb-24"></div>
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold mb-2">Add New Block</h2>
                <p class="text-blue-100 text-lg">Pilih jenis blok yang ingin Anda tambahkan ke halaman Lynk</p>
            </div>
            <button onclick="history.back()" class="bg-white bg-opacity-20 backdrop-blur-sm text-white px-6 py-3 rounded-xl hover:bg-opacity-30 transition-all duration-300 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </button>
        </div>
    </div>

    <!-- Block Categories -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold text-gray-800">Kategori Blok</h3>
                <div class="flex space-x-2">
                    <button id="allBlocks" class="px-6 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg font-medium transition-all duration-300">
                        All Blocks
                    </button>
                    <button id="basicBlocks" class="px-6 py-2 bg-gray-100 text-gray-600 rounded-lg font-medium hover:bg-gray-200 transition-all duration-300">
                        Basic
                    </button>
                    <button id="monetizationBlocks" class="px-6 py-2 bg-gray-100 text-gray-600 rounded-lg font-medium hover:bg-gray-200 transition-all duration-300">
                        Monetization
                    </button>
                </div>
            </div>
        </div>

        <!-- Block Grid -->
        <div class="p-6">
            <div id="allBlocksContent" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Basic Blocks -->
                <div class="block-category" data-category="basic">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        Basic Blocks
                    </h4>
                    
                    <!-- Image Block -->
                    <div class="block-item bg-gradient-to-br from-green-50 to-blue-50 rounded-xl p-6 border border-green-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer mb-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-blue-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-image text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Image</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Tambahkan gambar atau foto untuk mempercantik tampilan halaman Anda</p>
                                <div class="mt-3 flex items-center text-green-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Text Block -->
                    <div class="block-item bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6 border border-blue-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer mb-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-purple-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-font text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Text</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Tambahkan teks, headline, dan deskripsi untuk menjelaskan konten Anda</p>
                                <div class="mt-3 flex items-center text-blue-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Link Block -->
                    <div class="block-item bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border border-purple-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer mb-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-pink-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-link text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Link</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Buat tombol link yang mengarah ke halaman web atau aplikasi lain</p>
                                <div class="mt-3 flex items-center text-purple-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Video Block -->
                    <div class="block-item bg-gradient-to-br from-red-50 to-orange-50 rounded-xl p-6 border border-red-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer mb-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-red-400 to-orange-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-play text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Video</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Putar video dari platform lain seperti YouTube, Vimeo, atau TikTok</p>
                                <div class="mt-3 flex items-center text-red-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Connect Block -->
                    <div class="block-item bg-gradient-to-br from-indigo-50 to-cyan-50 rounded-xl p-6 border border-indigo-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer relative">
                        <div class="absolute top-3 right-3">
                            <span class="bg-gradient-to-r from-green-400 to-blue-500 text-white text-xs px-2 py-1 rounded-full font-bold">NEW</span>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-indigo-400 to-cyan-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-share-alt text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Social Connect</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Tampilkan koneksi media sosial dan tingkatkan engagement followers</p>
                                <div class="mt-3 flex items-center text-indigo-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Monetization Blocks -->
                <div class="block-category" data-category="monetization">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                        Monetization Blocks
                    </h4>

                    <!-- Product Block -->
                    <div class="block-item bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl p-6 border border-yellow-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer mb-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-shopping-bag text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Product</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Jual produk digital atau fisik langsung dari halaman Lynk Anda</p>
                                <div class="mt-3 flex items-center text-yellow-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Donation Block -->
                    <div class="block-item bg-gradient-to-br from-pink-50 to-rose-50 rounded-xl p-6 border border-pink-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer mb-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-pink-400 to-rose-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-heart text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Donation</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Terima donasi dari pengunjung untuk mendukung karya atau konten Anda</p>
                                <div class="mt-3 flex items-center text-pink-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subscription Block -->
                    <div class="block-item bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-6 border border-emerald-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer mb-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-crown text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Subscription</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Buat sistem berlangganan untuk konten premium atau layanan eksklusif</p>
                                <div class="mt-3 flex items-center text-emerald-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Affiliate Block -->
                    <div class="block-item bg-gradient-to-br from-violet-50 to-purple-50 rounded-xl p-6 border border-violet-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-violet-400 to-purple-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-handshake text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Affiliate</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Promosikan produk affiliate dan dapatkan komisi dari setiap penjualan</p>
                                <div class="mt-3 flex items-center text-violet-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Advanced Blocks -->
                <div class="block-category" data-category="advanced">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <div class="w-3 h-3 bg-purple-500 rounded-full mr-3"></div>
                        Advanced Blocks
                    </h4>

                    <!-- Contact Form Block -->
                    <div class="block-item bg-gradient-to-br from-slate-50 to-gray-50 rounded-xl p-6 border border-slate-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer mb-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-slate-400 to-gray-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Contact Form</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Buat formulir kontak untuk menerima pesan dari pengunjung</p>
                                <div class="mt-3 flex items-center text-slate-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gallery Block -->
                    <div class="block-item bg-gradient-to-br from-amber-50 to-yellow-50 rounded-xl p-6 border border-amber-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer mb-4">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-yellow-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-images text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Gallery</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Tampilkan koleksi gambar dalam format galeri yang menarik</p>
                                <div class="mt-3 flex items-center text-amber-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Countdown Block -->
                    <div class="block-item bg-gradient-to-br from-red-50 to-pink-50 rounded-xl p-6 border border-red-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer">
                        <div class="flex items-start space-x-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-red-400 to-pink-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-white text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h5 class="font-bold text-gray-800 text-lg mb-2">Countdown</h5>
                                <p class="text-gray-600 text-sm leading-relaxed">Buat timer countdown untuk event atau promosi dengan batas waktu</p>
                                <div class="mt-3 flex items-center text-red-600 text-sm font-medium">
                                    <i class="fas fa-plus-circle mr-2"></i>
                                    Tambah Blok
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Basic Blocks Only -->
            <div id="basicBlocksContent" class="hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Repeat basic blocks here -->
                    <div class="block-item bg-gradient-to-br from-green-50 to-blue-50 rounded-xl p-6 border border-green-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-green-400 to-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-image text-white text-2xl"></i>
                            </div>
                            <h5 class="font-bold text-gray-800 text-xl mb-3">Image</h5>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">Tambahkan gambar atau foto untuk mempercantik tampilan halaman Anda</p>
                            <button class="w-full bg-gradient-to-r from-green-500 to-blue-600 text-white py-3 rounded-lg font-medium hover:shadow-lg transition-all duration-300">
                                <i class="fas fa-plus mr-2"></i>Pilih Blok
                            </button>
                        </div>
                    </div>

                    <div class="block-item bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl p-6 border border-blue-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-blue-400 to-purple-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-font text-white text-2xl"></i>
                            </div>
                            <h5 class="font-bold text-gray-800 text-xl mb-3">Text</h5>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">Tambahkan teks, headline, dan deskripsi untuk menjelaskan konten Anda</p>
                            <button class="w-full bg-gradient-to-r from-blue-500 to-purple-600 text-white py-3 rounded-lg font-medium hover:shadow-lg transition-all duration-300">
                                <i class="fas fa-plus mr-2"></i>Pilih Blok
                            </button>
                        </div>
                    </div>

                    <div class="block-item bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-6 border border-purple-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-purple-400 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-link text-white text-2xl"></i>
                            </div>
                            <h5 class="font-bold text-gray-800 text-xl mb-3">Link</h5>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">Buat tombol link yang mengarah ke halaman web atau aplikasi lain</p>
                            <button class="w-full bg-gradient-to-r from-purple-500 to-pink-600 text-white py-3 rounded-lg font-medium hover:shadow-lg transition-all duration-300">
                                <i class="fas fa-plus mr-2"></i>Pilih Blok
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monetization Blocks Only -->
            <div id="monetizationBlocksContent" class="hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="block-item bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl p-6 border border-yellow-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-shopping-bag text-white text-2xl"></i>
                            </div>
                            <h5 class="font-bold text-gray-800 text-xl mb-3">Product</h5>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">Jual produk digital atau fisik langsung dari halaman Lynk Anda</p>
                            <button class="w-full bg-gradient-to-r from-yellow-500 to-orange-600 text-white py-3 rounded-lg font-medium hover:shadow-lg transition-all duration-300">
                                <i class="fas fa-plus mr-2"></i>Pilih Blok
                            </button>
                        </div>
                    </div>

                    <div class="block-item bg-gradient-to-br from-pink-50 to-rose-50 rounded-xl p-6 border border-pink-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-pink-400 to-rose-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-heart text-white text-2xl"></i>
                            </div>
                            <h5 class="font-bold text-gray-800 text-xl mb-3">Donation</h5>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">Terima donasi dari pengunjung untuk mendukung karya atau konten Anda</p>
                            <button class="w-full bg-gradient-to-r from-pink-500 to-rose-600 text-white py-3 rounded-lg font-medium hover:shadow-lg transition-all duration-300">
                                <i class="fas fa-plus mr-2"></i>Pilih Blok
                            </button>
                        </div>
                    </div>

                    <div class="block-item bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl p-6 border border-emerald-200 hover:shadow-lg transition-all duration-300 transform hover:scale-105 cursor-pointer">
                        <div class="text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-emerald-400 to-teal-500 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-crown text-white text-2xl"></i>
                            </div>
                            <h5 class="font-bold text-gray-800 text-xl mb-3">Subscription</h5>
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">Buat sistem berlangganan untuk konten premium atau layanan eksklusif</p>
                            <button class="w-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white py-3 rounded-lg font-medium hover:shadow-lg transition-all duration-300">
                                <i class="fas fa-plus mr-2"></i>Pilih Blok
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tips Section -->
    <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-lightbulb text-yellow-500 mr-3"></i>
            Tips & Saran
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-blue-50 rounded-xl p-4 border border-blue-200">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-star text-white text-sm"></i>
                    </div>
                    <div>
                        <h5 class="font-semibold text-gray-800 mb-1">Prioritaskan Konten</h5>
                        <p class="text-sm text-gray-600">Letakkan blok paling penting di bagian atas halaman</p>
                    </div>
                </div>
            </div>

            <div class="bg-green-50 rounded-xl p-4 border border-green-200">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-mobile-alt text-white text-sm"></i>
                    </div>
                    <div>
                        <h5 class="font-semibold text-gray-800 mb-1">Mobile First</h5>
                        <p class="text-sm text-gray-600">Pastikan tampilan optimal di perangkat mobile</p>
                    </div>
                </div>
            </div>

            <div class="bg-purple-50 rounded-xl p-4 border border-purple-200">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-palette text-white text-sm"></i>
                    </div>
                    <div>
                        <h5 class="font-semibold text-gray-800 mb-1">Konsistensi Warna</h5>
                        <p class="text-sm text-gray-600">Gunakan skema warna yang konsisten untuk branding</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality
    const allBlocksBtn = document.getElementById('allBlocks');
    const basicBlocksBtn = document.getElementById('basicBlocks');
    const monetizationBlocksBtn = document.getElementById('monetizationBlocks');
    
    const allBlocksContent = document.getElementById('allBlocksContent');
    const basicBlocksContent = document.getElementById('basicBlocksContent');
    const monetizationBlocksContent = document.getElementById('monetizationBlocksContent');
    
    // Tab buttons
    const tabButtons = [allBlocksBtn, basicBlocksBtn, monetizationBlocksBtn];
    const tabContents = [allBlocksContent, basicBlocksContent, monetizationBlocksContent];
    
    function switchTab(activeIndex) {
        // Reset all buttons
        tabButtons.forEach(btn => {
            btn.classList.remove('bg-gradient-to-r', 'from-blue-500', 'to-purple-600', 'text-white');
            btn.classList.add('bg-gray-100', 'text-gray-600');
        });
        
        // Reset all contents
        tabContents.forEach(content => {
            content.classList.add('hidden');
        });
        
        // Activate selected tab
        tabButtons[activeIndex].classList.remove('bg-gray-100', 'text-gray-600');
        tabButtons[activeIndex].classList.add('bg-gradient-to-r', 'from-blue-500', 'to-purple-600', 'text-white');
        tabContents[activeIndex].classList.remove('hidden');
    }
    
    // Add click listeners
    allBlocksBtn.addEventListener('click', () => switchTab(0));
    basicBlocksBtn.addEventListener('click', () => switchTab(1));
    monetizationBlocksBtn.addEventListener('click', () => switchTab(2));
    
    // Block selection functionality
    const blockItems = document.querySelectorAll('.block-item');
    
    blockItems.forEach(item => {
        item.addEventListener('click', function() {
            // Add selection effect
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = 'scale(1.05)';
                setTimeout(() => {
                    this.style.transform = 'scale(1)';
                }, 100);
            }, 100);
            
            // Get block type from the clicked item
            const blockType = this.querySelector('h5').textContent;
            
            // Show selection feedback
            showBlockSelection(blockType);
        });
    });
    
    function showBlockSelection(blockType) {
        // Create temporary notification
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-gradient-to-r from-green-500 to-blue-600 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
        notification.innerHTML = `
            <div class="flex items-center space-x-3">
                <i class="fas fa-check-circle"></i>
                <span>Blok "${blockType}" berhasil ditambahkan!</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);
        
        // Animate out and remove
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }
    
    // Search functionality
    function addSearchFunctionality() {
        const searchInput = document.createElement('div');
        searchInput.className = 'mb-6';
        searchInput.innerHTML = `
            <div class="relative">
                <input type="text" id="blockSearch" placeholder="Cari blok..." class="w-full px-4 py-3 pl-12 pr-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
            </div>
        `;
        
        const blockGrid = document.getElementById('allBlocksContent');
        blockGrid.parentNode.insertBefore(searchInput, blockGrid);
        
        const searchField = document.getElementById('blockSearch');
        searchField.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const blocks = document.querySelectorAll('.block-item');
            
            blocks.forEach(block => {
                const blockTitle = block.querySelector('h5').textContent.toLowerCase();
                const blockDescription = block.querySelector('p').textContent.toLowerCase();
                
                if (blockTitle.includes(searchTerm) || blockDescription.includes(searchTerm)) {
                    block.parentElement.style.display = 'block';
                } else {
                    block.parentElement.style.display = 'none';
                }
            });
        });
    }
    
    // Initialize search after a delay to ensure DOM is ready
    setTimeout(addSearchFunctionality, 500);
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // ESC to go back
        if (e.key === 'Escape') {
            history.back();
        }
        
        // Number keys to switch tabs
        if (e.key >= '1' && e.key <= '3') {
            const tabIndex = parseInt(e.key) - 1;
            switchTab(tabIndex);
        }
    });
    
    // Add tooltips for better UX
    const addTooltips = () => {
        const buttons = document.querySelectorAll('button');
        buttons.forEach(button => {
            if (button.textContent.includes('Kembali')) {
                button.title = 'Tekan ESC untuk kembali';
            }
        });
        
        tabButtons.forEach((btn, index) => {
            btn.title = `Tekan ${index + 1} untuk switch ke tab ini`;
        });
    };
    
    addTooltips();
});

// Animation for page load
window.addEventListener('load', function() {
    const elements = document.querySelectorAll('.block-item');
    elements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            element.style.transition = 'all 0.5s ease';
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 100);
    });
});
</script>
@endsection