<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pixel Plaza - Daftar</title>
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

        .password-strength {
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 8px;
        }
        
        .strength-bar {
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        
        .strength-weak { background: #ef4444; width: 25%; }
        .strength-fair { background: #f59e0b; width: 50%; }
        .strength-good { background: #10b981; width: 75%; }
        .strength-strong { background: #059669; width: 100%; }
    </style>
</head>
<body class="font-inter animated-bg min-h-screen">
    <!-- Floating Shapes -->
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>
    
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="glass-effect rounded-3xl shadow-2xl overflow-hidden w-full max-w-5xl min-h-[800px] flex animate-slide-up">
            <!-- Sidebar -->
            <div class="hidden lg:flex lg:w-2/5 bg-gradient-to-br from-purple-600 via-purple-700 to-blue-600 text-white items-center relative overflow-hidden">
                <!-- Animated background elements -->
                <div class="absolute -top-1/2 -right-1/2 w-full h-full opacity-20 animate-float">
                    <div class="w-96 h-96 bg-gradient-radial from-white/30 to-transparent rounded-full"></div>
                </div>
                <div class="absolute -bottom-1/2 -left-1/2 w-full h-full opacity-15 animate-float-delayed">
                    <div class="w-80 h-80 bg-gradient-radial from-blue-300/40 to-transparent rounded-full"></div>
                </div>
                
                <div class="relative z-10 p-12">
                    <div class="text-5xl font-bold mb-8 animate-pulse-soft">
                        <i class="fas fa-cube mr-3"></i>Pixel Plaza
                    </div>
                    <h2 class="text-3xl font-semibold mb-6 leading-tight">Bergabunglah dengan Kami!</h2>
                    <p class="text-purple-100 leading-relaxed text-lg">
                        Daftarkan akun Anda sekarang dan nikmati pengalaman berbelanja yang tak terlupakan dengan ribuan produk berkualitas.
                    </p>
                    <div class="mt-8">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-check-circle text-green-300 mr-3"></i>
                            <span class="text-purple-100">Gratis selamanya</span>
                        </div>
                        <div class="flex items-center mb-4">
                            <i class="fas fa-check-circle text-green-300 mr-3"></i>
                            <span class="text-purple-100">Akses ke ribuan produk</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-300 mr-3"></i>
                            <span class="text-purple-100">Keamanan data terjamin</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="flex-1 p-8 lg:p-12 flex items-center bg-white/50 backdrop-blur-sm">
                <div class="w-full max-w-md mx-auto">
                    <div class="text-center mb-10 animate-fade-in">
                        <h1 class="text-4xl font-bold text-gray-800 mb-3">Daftar</h1>
                        <p class="text-gray-600 text-lg">Buat akun baru untuk memulai</p>
                    </div>

                    <!-- Error Alert (Laravel Validation) -->
                    @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-400 rounded-lg shadow-sm animate-fade-in">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-red-500 mr-3 text-lg"></i>
                            <span class="text-red-800 font-medium">{{ $errors->first() }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Social Login Button -->
                    <div class="mb-8">
                        <a href="{{ url('login/google') }}" 
                           class="social-btn flex items-center justify-center px-6 py-4 bg-white border-2 border-gray-200 rounded-xl hover:border-red-300 hover:bg-red-50 transition-all duration-300 group w-full">
                            <i class="fab fa-google text-red-500 mr-3 text-lg group-hover:scale-110 transition-transform"></i>
                            <span class="text-gray-700 font-medium">Daftar dengan Google</span>
                        </a>
                    </div>

                    <!-- Divider -->
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-6 bg-white text-gray-500 font-medium">atau daftar dengan email</span>
                        </div>
                    </div>

                    <!-- Laravel Register Form -->
                    <form method="POST" action="{{ url('/register') }}" id="registerForm">
                        @csrf
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">Nama Lengkap</label>
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   placeholder="Masukkan nama lengkap Anda" 
                                   value="{{ old('name') }}"
                                   required
                                   class="input-glow w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 transition-all duration-300 placeholder-gray-400 text-gray-700">
                        </div>

                        <div class="mb-6">
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">Email</label>
                            <input type="email" 
                                   name="email" 
                                   id="email"
                                   placeholder="nama@email.com" 
                                   value="{{ old('email') }}"
                                   required
                                   class="input-glow w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 transition-all duration-300 placeholder-gray-400 text-gray-700">
                        </div>

                        <div class="mb-6">
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-3">Password</label>
                            <div class="relative">
                                <input type="password" 
                                       name="password" 
                                       id="password"
                                       placeholder="Minimal 8 karakter" 
                                       required
                                       onkeyup="checkPasswordStrength()"
                                       class="input-glow w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 transition-all duration-300 placeholder-gray-400 text-gray-700 pr-14">
                                <button type="button" 
                                        onclick="togglePassword('password')" 
                                        class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-purple-600 transition-colors p-1">
                                    <i class="fas fa-eye text-lg" id="passwordToggle"></i>
                                </button>
                            </div>
                            <!-- Password Strength Indicator -->
                            <div class="password-strength">
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2" id="strengthText">Ketik password untuk melihat kekuatan</p>
                        </div>

                        <div class="mb-8">
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-3">Konfirmasi Password</label>
                            <div class="relative">
                                <input type="password" 
                                       name="password_confirmation" 
                                       id="password_confirmation"
                                       placeholder="Ulangi password Anda" 
                                       required
                                       onkeyup="checkPasswordMatch()"
                                       class="input-glow w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 transition-all duration-300 placeholder-gray-400 text-gray-700 pr-14">
                                <button type="button" 
                                        onclick="togglePassword('password_confirmation')" 
                                        class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-purple-600 transition-colors p-1">
                                    <i class="fas fa-eye text-lg" id="confirmToggle"></i>
                                </button>
                            </div>
                            <p class="text-xs mt-2" id="matchText"></p>
                        </div>

                        <div class="mb-8">
                            <div class="flex items-start">
                                <input type="checkbox" 
                                       id="terms" 
                                       required
                                       class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500 focus:ring-2 mt-1">
                                <label for="terms" class="ml-3 text-sm text-gray-600 leading-relaxed">
                                    Saya setuju dengan <a href="/syarat-ketentuan" class="text-purple-600 hover:text-purple-800 font-semibold hover:underline">Syarat & Ketentuan</a> 
                                    dan <a href="/kebijakan-privasi" class="text-purple-600 hover:text-purple-800 font-semibold hover:underline">Kebijakan Privasi</a>
                                </label>
                            </div>
                        </div>

                        <button type="submit" 
                                id="registerBtn"
                                class="btn-hover w-full bg-gradient-to-r from-purple-600 to-blue-600 text-white py-4 rounded-xl font-semibold transition-all duration-300 mb-6 text-lg">
                            <span id="btnText">Daftar Sekarang</span>
                            <span id="btnSpinner" class="hidden">
                                <i class="fas fa-spinner animate-spin mr-2"></i>
                                Memproses...
                            </span>
                        </button>
                    </form>

                    <!-- Auth Switch -->
                    <div class="text-center text-gray-600">
                        <span class="text-base">Sudah punya akun?</span>
                        <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-800 font-semibold hover:underline transition-colors ml-2">
                            Masuk sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-10 rounded-2xl text-center shadow-2xl animate-fade-in">
            <div class="w-16 h-16 border-4 border-purple-200 border-t-purple-600 rounded-full animate-spin mx-auto mb-6"></div>
            <p class="text-gray-700 text-lg font-medium">Membuat akun...</p>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const toggleIcon = document.getElementById(fieldId === 'password' ? 'passwordToggle' : 'confirmToggle');
            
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

        // Check password strength
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            let text = '';
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            
            strengthBar.className = 'strength-bar';
            
            if (password.length === 0) {
                text = 'Ketik password untuk melihat kekuatan';
                strengthBar.style.width = '0%';
            } else if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
                text = 'Password lemah';
            } else if (strength === 3) {
                strengthBar.classList.add('strength-fair');
                text = 'Password cukup';
            } else if (strength === 4) {
                strengthBar.classList.add('strength-good');
                text = 'Password baik';
            } else {
                strengthBar.classList.add('strength-strong');
                text = 'Password kuat';
            }
            
            strengthText.textContent = text;
            strengthText.className = `text-xs mt-2 ${
                strength <= 2 ? 'text-red-500' : 
                strength === 3 ? 'text-yellow-500' : 
                'text-green-500'
            }`;
        }

        // Check password match
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const matchText = document.getElementById('matchText');
            
            if (confirmPassword.length === 0) {
                matchText.textContent = '';
                return;
            }
            
            if (password === confirmPassword) {
                matchText.textContent = 'Password cocok ✓';
                matchText.className = 'text-xs mt-2 text-green-500';
            } else {
                matchText.textContent = 'Password tidak cocok ✗';
                matchText.className = 'text-xs mt-2 text-red-500';
            }
        }

        // Show/hide loading overlay when form is submitted
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            // Check if passwords match before submitting
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok!');
                return;
            }
            
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');
            const registerBtn = document.getElementById('registerBtn');
            
            // Show loading state
            registerBtn.disabled = true;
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