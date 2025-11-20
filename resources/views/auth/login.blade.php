<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pixel Plaza - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 8s ease-in-out infinite',
                        'float-delayed': 'float 8s ease-in-out infinite 2s',
                        'float-slow': 'float 10s ease-in-out infinite 4s',
                        'gradient': 'gradient 15s ease infinite',
                        'fade-in': 'fadeIn 0.6s ease-out',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'pulse-soft': 'pulseSoft 2s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px) translateX(0px) rotate(0deg)' },
                            '33%': { transform: 'translateY(-30px) translateX(20px) rotate(120deg)' },
                            '66%': { transform: 'translateY(10px) translateX(-20px) rotate(240deg)' }
                        },
                        gradient: {
                            '0%, 100%': {
                                'background-size': '200% 200%',
                                'background-position': 'left center'
                            },
                            '50%': {
                                'background-size': '200% 200%',
                                'background-position': 'right center'
                            }
                        },
                        fadeIn: {
                            'from': { transform: 'translateY(-20px)', opacity: '0' },
                            'to': { transform: 'translateY(0)', opacity: '1' }
                        },
                        slideUp: {
                            'from': { transform: 'translateY(50px)', opacity: '0' },
                            'to': { transform: 'translateY(0)', opacity: '1' }
                        },
                        pulseSoft: {
                            '0%, 100%': { opacity: '0.6' },
                            '50%': { opacity: '0.8' }
                        }
                    },
                    colors: {
                        'soft-blue': '#f0f4ff',
                        'light-purple': '#f3f0ff',
                    }
                }
            }
        }
    </script>
    
    <style>
        .animated-bg {
            background: linear-gradient(-45deg, #ffffff, #e0e7ff, #ddd6fe, #f0f4ff);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
        }
        
        .shape-1 {
            width: 100px;
            height: 100px;
            background: linear-gradient(45deg, #3b82f6, #8b5cf6);
            top: 10%;
            left: 10%;
            animation: float 8s ease-in-out infinite;
        }
        
        .shape-2 {
            width: 150px;
            height: 150px;
            background: linear-gradient(45deg, #8b5cf6, #3b82f6);
            top: 60%;
            right: 10%;
            animation: float-delayed 8s ease-in-out infinite;
        }
        
        .shape-3 {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #ffffff, #e0e7ff);
            bottom: 20%;
            left: 20%;
            animation: float-slow 10s ease-in-out infinite;
        }
        
        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        
        .btn-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }
        
        .social-btn {
            transition: all 0.3s ease;
        }
        
        .social-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="font-inter animated-bg min-h-screen">
    <!-- Floating Shapes -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>
    
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="glass-effect rounded-3xl shadow-2xl overflow-hidden w-full max-w-5xl min-h-[700px] flex animate-slide-up">
            <!-- Sidebar -->
            <div class="hidden lg:flex lg:w-2/5 bg-gradient-to-br from-blue-600 via-blue-700 to-purple-600 text-white items-center relative overflow-hidden">
                <!-- Animated background elements -->
                <div class="absolute -top-1/2 -right-1/2 w-full h-full opacity-20 animate-float">
                    <div class="w-96 h-96 bg-gradient-radial from-white/30 to-transparent rounded-full"></div>
                </div>
                <div class="absolute -bottom-1/2 -left-1/2 w-full h-full opacity-15 animate-float-delayed">
                    <div class="w-80 h-80 bg-gradient-radial from-purple-300/40 to-transparent rounded-full"></div>
                </div>
                
                <div class="relative z-10 p-12">
                    <div class="text-5xl font-bold mb-8 animate-pulse-soft">
                        <i class="fas fa-cube mr-3"></i>Pixel Plaza
                    </div>
                    <h2 class="text-3xl font-semibold mb-6 leading-tight">Selamat Datang Kembali!</h2>
                    <p class="text-blue-100 leading-relaxed text-lg">
                        Masuk ke akun Anda untuk melanjutkan pengalaman berbelanja yang luar biasa di platform terdepan kami.
                    </p>
                    <div class="mt-8 flex space-x-4">
                        <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
                        <div class="w-2 h-2 bg-white/70 rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
                        <div class="w-2 h-2 bg-white/50 rounded-full animate-pulse" style="animation-delay: 1s;"></div>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="flex-1 p-8 lg:p-12 flex items-center bg-white/50 backdrop-blur-sm">
                <div class="w-full max-w-md mx-auto">
                    <div class="text-center mb-10 animate-fade-in">
                        <h1 class="text-4xl font-bold text-gray-800 mb-3">Masuk</h1>
                        <p class="text-gray-600 text-lg">Masukkan detail akun Anda</p>
                    </div>

                    <!-- Success Alert (Laravel Session) -->
                    @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-400 rounded-lg shadow-sm animate-fade-in">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-3 text-lg"></i>
                            <span class="text-green-800 font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Error Alert (Laravel Validation) -->
                    @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-400 rounded-lg shadow-sm animate-fade-in">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-red-500 mr-3 text-lg"></i>
                            <span class="text-red-800 font-medium">{{ $errors->first() }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Social Login Buttons -->
                    <div class="grid grid-cols-1 gap-4 mb-8">
                        <a href="{{ url('login/google') }}" 
                           class="social-btn flex items-center justify-center px-6 py-4 bg-white border-2 border-gray-200 rounded-xl hover:border-red-300 hover:bg-red-50 transition-all duration-300 group">
                            <i class="fab fa-google text-red-500 mr-3 text-lg group-hover:scale-110 transition-transform"></i>
                            <span class="text-gray-700 font-medium">Login dengan Google</span>
                        </a>
                    </div>

                    <!-- Divider -->
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-6 bg-white text-gray-500 font-medium">atau masuk dengan email</span>
                        </div>
                    </div>

                    <!-- Laravel Login Form -->
                    <form method="POST" action="{{ url('/login') }}" id="loginForm">
                        @csrf
                        <div class="mb-6">
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">Email</label>
                            <input type="email" 
                                   name="email" 
                                   id="email"
                                   placeholder="nama@email.com" 
                                   value="{{ old('email') }}"
                                   required
                                   class="input-glow w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 transition-all duration-300 placeholder-gray-400 text-gray-700">
                        </div>

                        <div class="mb-6">
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-3">Password</label>
                            <div class="relative">
                                <input type="password" 
                                       name="password" 
                                       id="password"
                                       placeholder="Masukkan password Anda" 
                                       required
                                       class="input-glow w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 transition-all duration-300 placeholder-gray-400 text-gray-700 pr-14">
                                <button type="button" 
                                        onclick="togglePassword()" 
                                        class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-blue-600 transition-colors p-1">
                                    <i class="fas fa-eye text-lg" id="passwordToggle"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mb-8">
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       id="remember" 
                                       name="remember"
                                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                <label for="remember" class="ml-3 text-sm text-gray-600 font-medium">Ingat saya</label>
                            </div>
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-semibold hover:underline transition-colors">
                                Lupa password?
                            </a>
                        </div>

                        <button type="submit" 
                                id="loginBtn"
                                class="btn-hover w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-4 rounded-xl font-semibold transition-all duration-300 mb-6 text-lg">
                            <span id="btnText">Masuk Sekarang</span>
                            <span id="btnSpinner" class="hidden">
                                <i class="fas fa-spinner animate-spin mr-2"></i>
                                Memproses...
                            </span>
                        </button>
                    </form>

                    <!-- Auth Switch -->
                    <div class="text-center text-gray-600">
                        <span class="text-base">Belum punya akun?</span>
                        <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-semibold hover:underline transition-colors ml-2">
                            Daftar sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-10 rounded-2xl text-center shadow-2xl animate-fade-in">
            <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin mx-auto mb-6"></div>
            <p class="text-gray-700 text-lg font-medium">Memproses login...</p>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('passwordToggle');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Show/hide loading overlay when form is submitted
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');
            const loginBtn = document.getElementById('loginBtn');
            
            // Show loading state
            loginBtn.disabled = true;
            btnText.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            
            // Show loading overlay
            document.getElementById('loadingOverlay').classList.remove('hidden');
        });

        // Add smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';

        
    </script>
</body>
</html>