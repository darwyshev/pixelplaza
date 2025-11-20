<!-- resources/views/sidebar2.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="w-64 bg-white shadow-sm border-r border-gray-200 relative">
            
            <!-- Sidebar Content -->
            <div class="relative z-10 p-6 h-full flex flex-col">
                <!-- Logo -->
                <div class="mb-8">
                    <div class="rounded-xl p-4 mb-3 border-2 border-gray-200">
                        <h1 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-blue-600 tracking-wide">
                            <i class="fas fa-cube mr-2 text-purple-600"></i>
                            PIXEL PLAZA
                        </h1>
                    </div>
                </div>

                <!-- Menu Title -->
                <div class="mb-4">
                    <h2 class="text-purple-600 text-xs font-semibold uppercase tracking-wider">Menu Admin</h2>
                </div>

                <!-- Navigation Menu -->
                <nav class="flex-1 space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center px-3 py-2.5 text-purple-700 rounded-lg hover:bg-purple-50 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-purple-50 text-purple-700' : '' }}">
                        <div class="w-9 h-9 rounded-lg bg-purple-50 flex items-center justify-center mr-3 {{ request()->routeIs('admin.dashboard') ? 'bg-purple-100' : '' }}">
                            <i class="fas fa-home {{ request()->routeIs('admin.dashboard') ? 'text-purple-700' : 'text-purple-600' }}"></i>
                        </div>
                        <span class="font-medium text-sm">Dashboard</span>
                    </a>

                    <a href="{{ route('admin.daftarpenjuals') }}" class="group flex items-center px-3 py-2.5 text-purple-700 rounded-lg hover:bg-indigo-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-indigo-50 flex items-center justify-center mr-3">
                            <i class="fas fa-users text-indigo-600"></i>
                        </div>
                        <span class="font-medium text-sm">Daftar Penjual</span>
                    </a>
                    
                    <a href="{{ route('laporan.keuangan') }}" class="group flex items-center px-3 py-2.5 text-purple-700 rounded-lg hover:bg-blue-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center mr-3">
                            <i class="fas fa-chart-bar text-blue-600"></i>
                        </div>
                        <span class="font-medium text-sm">Laporan Keuangan</span>
                    </a>

                    <a href="{{ route('admin.withdrawal-management') }}" class="group flex items-center px-3 py-2.5 text-purple-700 rounded-lg hover:bg-purple-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-purple-50 flex items-center justify-center mr-3">
                            <i class="fas fa-wallet text-purple-600"></i>
                        </div>
                        <span class="font-medium text-sm">Manajemen Withdrawal</span>
                    </a>

                    <a href="{{ route('allproduct') }}" class="group flex items-center px-3 py-2.5 text-purple-700 rounded-lg hover:bg-indigo-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-indigo-50 flex items-center justify-center mr-3">
                            <i class="fas fa-box text-indigo-600"></i>
                        </div>
                        <span class="font-medium text-sm">Semua Produk</span>
                    </a>

                    <a href="{{ route('admin.riwayat-aktivitas') }}" class="group flex items-center px-3 py-2.5 text-purple-700 rounded-lg hover:bg-blue-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center mr-3">
                            <i class="fas fa-clock text-blue-600"></i>
                        </div>
                        <span class="font-medium text-sm">Riwayat</span>
                    </a>
                </nav>

                <!-- Bottom Section with User Info and Logout -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <!-- User Profile Section -->
                    <a href="{{ route('admin.profil') }}" class="block mb-3 px-3 py-2 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-purple-600 text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-purple-900 text-sm font-medium truncate">{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</p>
                                <p class="text-purple-600 text-xs truncate">Administrator</p>
                            </div>
                        </div>
                    </a>

                    <!-- Logout Button -->
                    <form action="{{ route('logoutadmin') }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="group w-full flex items-center px-3 py-2.5 text-red-600 rounded-lg hover:bg-red-50 transition-colors">
                            <div class="w-9 h-9 rounded-lg bg-red-50 flex items-center justify-center mr-3 group-hover:bg-red-100">
                                <i class="fas fa-sign-out-alt text-red-600"></i>
                            </div>
                            <span class="font-medium text-sm">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <!-- Top Header Bar -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-gray-500">
                            {{ date('d F Y') }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- Active state management -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('nav a');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('bg-purple-50', 'text-purple-700');
                    const iconDiv = link.querySelector('div');
                    if (iconDiv) {
                        iconDiv.classList.add('bg-purple-100');
                    }
                    const icon = link.querySelector('i');
                    if (icon) {
                        icon.classList.add('text-purple-700');
                    }
                }
            });
        });
    </script>
</body>
</html>