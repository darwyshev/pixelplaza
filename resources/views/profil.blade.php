<!-- resources/views/profil.blade.php -->
@extends('sidebar2')

@section('title', 'Profil Admin')
@section('page-title', 'Profil Admin')

@section('content')
<div class="min-h-screen bg-gray-50 p-4 sm:p-6">
    <div class="w-full space-y-6">
        <!-- Profile Header with Gradient -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <!-- Gradient Header -->
            <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-purple-700 px-8 py-12 relative">
                
                <div class="relative flex items-center space-x-6">
                    <!-- Profile Avatar -->
                    <div class="w-24 h-24 bg-white bg-opacity-20 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white border-opacity-30">
                        <i data-lucide="user" class="w-12 h-12 text-white"></i>
                    </div>
                    
                    <!-- Profile Info -->
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-white mb-2">
                            {{ Auth::guard('admin')->user()->name ?? 'Administrator' }}
                        </h1>
                        <p class="text-blue-100 text-lg mb-3">
                            {{ Auth::guard('admin')->user()->email ?? 'admin@system.com' }}
                        </p>
                        <div class="flex items-center space-x-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white bg-opacity-20 text-white border border-white border-opacity-30">
                                <i data-lucide="shield-check" class="w-4 h-4 mr-2"></i>
                                Administrator
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-500 bg-opacity-90 text-white">
                                <i data-lucide="activity" class="w-4 h-4 mr-2"></i>
                                Aktif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Information Cards -->
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center mr-4">
                        <i data-lucide="user-circle" class="w-6 h-6 text-white"></i>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-900">Informasi Personal</h2>
                </div>
                
                <div class="space-y-6">
                    <!-- Name Field -->
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-500 mb-3">
                            Nama Lengkap
                        </label>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 group-hover:border-blue-200 transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-purple-400 rounded-lg flex items-center justify-center">
                                    <i data-lucide="user" class="w-5 h-5 text-white"></i>
                                </div>
                                <span class="text-gray-900 font-medium">
                                    {{ Auth::guard('admin')->user()->name ?? 'Nama tidak tersedia' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-500 mb-3">
                            Email Address
                        </label>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 group-hover:border-blue-200 transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-purple-400 rounded-lg flex items-center justify-center">
                                    <i data-lucide="mail" class="w-5 h-5 text-white"></i>
                                </div>
                                <span class="text-gray-900 font-medium">
                                    {{ Auth::guard('admin')->user()->email ?? 'Email tidak tersedia' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Information -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-blue-500 rounded-xl flex items-center justify-center mr-4">
                        <i data-lucide="settings" class="w-6 h-6 text-white"></i>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-900">Informasi Akun</h2>
                </div>
                
                <div class="space-y-6">
                    <!-- Role Field -->
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-500 mb-3">
                            Peran Pengguna
                        </label>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 group-hover:border-purple-200 transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-blue-400 rounded-lg flex items-center justify-center">
                                    <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                                </div>
                                <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-gradient-to-r from-blue-600 to-purple-600 text-white">
                                    Administrator
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Status Field -->
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-500 mb-3">
                            Status Akun
                        </label>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 group-hover:border-green-200 transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-r from-green-400 to-emerald-400 rounded-lg flex items-center justify-center">
                                    <i data-lucide="activity" class="w-5 h-5 text-white"></i>
                                </div>
                                <span class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold bg-gradient-to-r from-green-500 to-emerald-500 text-white">
                                    Aktif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Created At -->
                    @if(Auth::guard('admin')->user()->created_at)
                    <div class="group">
                        <label class="block text-sm font-medium text-gray-500 mb-3">
                            Bergabung Sejak
                        </label>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 group-hover:border-blue-200 transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-purple-400 rounded-lg flex items-center justify-center">
                                    <i data-lucide="calendar" class="w-5 h-5 text-white"></i>
                                </div>
                                <span class="text-gray-900 font-medium">
                                    {{ Auth::guard('admin')->user()->created_at->format('d F Y') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
       

        <!-- Statistics Cards -->
    </div>
</div>

<script>
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Action functions with improved UX
    function editProfile() {
        // Add loading state
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        button.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 mr-3 animate-spin"></i>Loading...';
        
        setTimeout(() => {
            button.innerHTML = originalContent;
            lucide.createIcons();
            alert('Fitur edit profil akan segera tersedia');
        }, 1500);
    }

    function changePassword() {
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        button.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 mr-3 animate-spin"></i>Loading...';
        
        setTimeout(() => {
            button.innerHTML = originalContent;
            lucide.createIcons();
            alert('Fitur ubah password akan segera tersedia');
        }, 1500);
    }

    function downloadData() {
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        button.innerHTML = '<i data-lucide="loader-2" class="w-5 h-5 mr-3 animate-spin"></i>Downloading...';
        
        setTimeout(() => {
            button.innerHTML = originalContent;
            lucide.createIcons();
            alert('Fitur download data akan segera tersedia');
        }, 2000);
    }

    // Add smooth scroll and page entrance animation
    document.addEventListener('DOMContentLoaded', function() {
        // Animate cards on load
        const cards = document.querySelectorAll('.bg-white');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>

<style>
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #3b82f6, #8b5cf6);
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to bottom, #2563eb, #7c3aed);
    }

    /* Loading animation */
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    .animate-spin {
        animation: spin 1s linear infinite;
    }

    /* Hover effects for gradient backgrounds */
    .bg-gradient-to-r:hover {
        filter: brightness(1.1);
    }
</style>
@endsection