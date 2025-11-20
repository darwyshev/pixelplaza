<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PIXEL PLAZA - Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Prevent browser caching -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <script>
        function handleLogout() {
            // Clear any local data
            localStorage.clear();
            sessionStorage.clear();
            
            // Prevent back button after logout
            history.pushState(null, null, location.href);
            window.onpopstate = function () {
                history.go(1);
            };
        }

        // Check authentication status
        window.addEventListener('load', function() {
            @guest
                // Jika tidak login, redirect ke login
                window.location.replace('/login');
            @endguest
            
            // Prevent back button access to protected pages
            if (performance.navigation.type === 2) {
                // User came via back button, reload page to check auth
                window.location.reload();
            }
            
            // Set up back button prevention
            history.pushState(null, null, location.href);
            window.onpopstate = function () {
                history.go(1);
            };
        });

        // Additional security: prevent page caching
        window.addEventListener('beforeunload', function() {
            // This helps prevent page caching
        });
    </script>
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
                        <h1 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 tracking-wide">
                            <i class="fas fa-cube mr-2 text-purple-600"></i>
                            PIXEL PLAZA
                        </h1>
                    </div>
                </div>

                <!-- Menu Title -->
                <div class="mb-4">
                    <h2 class="text-indigo-600 text-xs font-semibold uppercase tracking-wider">Menu</h2>
                </div>

                <!-- Navigation Menu -->
                <nav class="flex-1 space-y-1">
                    <a href="{{ route('dashboard') }}" class="group flex items-center px-3 py-2.5 text-indigo-700 rounded-lg hover:bg-indigo-50 transition-colors {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : '' }}">
                        <div class="w-9 h-9 rounded-lg bg-indigo-50 flex items-center justify-center mr-3 {{ request()->routeIs('dashboard') ? 'bg-indigo-100' : '' }}">
                            <i class="fas fa-home {{ request()->routeIs('dashboard') ? 'text-indigo-700' : 'text-indigo-600' }}"></i>
                        </div>
                        <span class="font-medium text-sm">Home</span>
                    </a>

                    <a href="{{ route('my-lynk') }}" class="group flex items-center px-3 py-2.5 text-indigo-700 rounded-lg hover:bg-purple-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-purple-50 flex items-center justify-center mr-3">
                            <i class="fas fa-link text-purple-600"></i>
                        </div>
                        <span class="font-medium text-sm">My Product</span>
                    </a>
                    
                    <a href="{{ route('appearance') }}" class="group flex items-center px-3 py-2.5 text-indigo-700 rounded-lg hover:bg-blue-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center mr-3">
                            <i class="fas fa-brush text-blue-600"></i>
                        </div>
                        <span class="font-medium text-sm">Appearance</span>
                    </a>

                    <a href="{{ route('statistic') }}" class="group flex items-center px-3 py-2.5 text-indigo-700 rounded-lg hover:bg-indigo-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-indigo-50 flex items-center justify-center mr-3">
                            <i class="fas fa-chart-line text-indigo-600"></i>
                        </div>
                        <span class="font-medium text-sm">Statistic</span>
                    </a>
                    
                    <a href="{{ route('history') }}" class="group flex items-center px-3 py-2.5 text-indigo-700 rounded-lg hover:bg-purple-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-purple-50 flex items-center justify-center mr-3">
                            <i class="fas fa-clock text-purple-600"></i>
                        </div>
                        <span class="font-medium text-sm">History</span>
                    </a>

                   

                    <a href="{{ route('pembayaran') }}" class="group flex items-center px-3 py-2.5 text-indigo-700 rounded-lg hover:bg-blue-50 transition-colors">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center mr-3">
                            <i class="fas fa-money-bill text-blue-600"></i>
                        </div>
                        <span class="font-medium text-sm">Payment</span>
                    </a>
                </nav>

                <!-- Bottom Section with User Info and Logout -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <!-- User Profile Section -->
                    <a href="{{ route('profil-penjual') }}" class="block mb-3 px-3 py-2 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center mr-3">
                                <i class="fas fa-user text-indigo-600 text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-indigo-900 text-sm font-medium truncate">{{ Auth::user()->name ?? 'User' }}</p>
                                <p class="text-indigo-600 text-xs truncate">{{ Auth::user()->email ?? 'user@example.com' }}</p>
                            </div>
                        </div>
                    </a>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="w-full" onsubmit="handleLogout()">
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
            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>