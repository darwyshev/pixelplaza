<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Anda Sedang Disuspend</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-red-50 to-orange-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full">
        <!-- Main Card -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <!-- Header Section -->
            <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-8 text-white text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 opacity-10">
                    <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                    </svg>
                </div>
                
                <div class="relative z-10">
                    <div class="flex justify-center mb-4">
                        <div class="w-20 h-20 bg-red-500 rounded-full flex items-center justify-center">
                            <i class="fas fa-lock text-4xl text-white"></i>
                        </div>
                    </div>
                    <h1 class="text-3xl font-bold mb-2">Akun Anda Sedang Disuspend</h1>
                    <p class="text-red-100">Akses sementara telah dibatasi</p>
                </div>
            </div>

            <!-- Content Section -->
            <div class="px-6 py-8 space-y-6">
                
                <!-- Status Info -->
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-red-500 text-xl mt-0.5"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">
                                Status Akun
                            </h3>
                            <div class="mt-2 text-sm text-red-700">
                                @if($user->suspended_until)
                                    <p><strong>Akun Anda di-suspend sementara</strong></p>
                                    <p class="mt-1">Akses akan dipulihkan pada:</p>
                                    <p class="font-mono font-bold text-lg mt-2">{{ $user->suspended_until->format('d M Y H:i:s') }}</p>
                                @else
                                    <p><strong>Akun Anda di-suspend secara permanen</strong></p>
                                    <p class="mt-1">Hubungi tim support untuk informasi lebih lanjut.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Countdown Timer (jika suspend sementara) -->
                @if($user->suspended_until)
                <div class="bg-blue-50 border border-blue-200 p-6 rounded-xl">
                    <h3 class="text-center font-semibold text-blue-900 mb-4">Waktu Tersisa</h3>
                    <div class="grid grid-cols-4 gap-3 text-center">
                        <div class="bg-white rounded-lg p-4 border border-blue-200">
                            <div class="text-2xl font-bold text-blue-600" id="days">0</div>
                            <div class="text-xs text-gray-600 font-medium">HARI</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 border border-blue-200">
                            <div class="text-2xl font-bold text-blue-600" id="hours">0</div>
                            <div class="text-xs text-gray-600 font-medium">JAM</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 border border-blue-200">
                            <div class="text-2xl font-bold text-blue-600" id="minutes">0</div>
                            <div class="text-xs text-gray-600 font-medium">MENIT</div>
                        </div>
                        <div class="bg-white rounded-lg p-4 border border-blue-200">
                            <div class="text-2xl font-bold text-blue-600" id="seconds">0</div>
                            <div class="text-xs text-gray-600 font-medium">DETIK</div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Suspension Reason -->
                @if($user->suspension_reason)
                <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg">
                    <h3 class="font-semibold text-yellow-900 mb-2 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Alasan Suspend
                    </h3>
                    <p class="text-yellow-800 text-sm leading-relaxed">
                        {{ $user->suspension_reason }}
                    </p>
                </div>
                @endif

                <!-- Suspended By Info -->
                @if($user->suspended_by)
                <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg">
                    <h3 class="font-semibold text-gray-900 mb-2">Informasi Admin</h3>
                    <p class="text-gray-700 text-sm">
                        <strong>Di-suspend oleh:</strong> Admin (ID: {{ $user->suspended_by }})<br>
                        @if($user->suspended_at)
                        <strong>Tanggal Suspend:</strong> {{ $user->suspended_at->format('d M Y H:i:s') }}
                        @endif
                    </p>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="space-y-3 pt-4">
                    <a href="{{ route('login') }}" class="block w-full px-4 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors text-center">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Kembali ke Login
                    </a>
                    
                    <button onclick="sendSupportEmail()" class="block w-full px-4 py-3 bg-gray-200 text-gray-800 rounded-lg font-medium hover:bg-gray-300 transition-colors">
                        <i class="fas fa-envelope mr-2"></i>
                        Hubungi Support
                    </button>
                </div>
            </div>

            <!-- Footer Note -->
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                <p class="text-xs text-gray-600 text-center">
                    Jika Anda merasa ini adalah kesalahan, silakan hubungi tim support kami.
                </p>
            </div>
        </div>

        <!-- Info Card -->
        <div class="mt-6 bg-white rounded-lg shadow-md p-6 text-sm text-gray-600">
            <h3 class="font-semibold text-gray-900 mb-3">Apa yang bisa Anda lakukan?</h3>
            <ul class="space-y-2">
                <li class="flex items-start">
                    <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                    <span>Anda masih bisa melihat profil Anda di halaman login</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-check text-green-500 mr-3 mt-1"></i>
                    <span>Hubungi support untuk menanyakan tentang suspend ini</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-times text-red-500 mr-3 mt-1"></i>
                    <span>Anda tidak bisa login atau mengakses dashboard seller</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-times text-red-500 mr-3 mt-1"></i>
                    <span>Anda tidak bisa membuat atau mengedit produk</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Countdown Script -->
    @if($user->suspended_until)
    <script>
        function updateCountdown() {
            const endTime = new Date('{{ $user->suspended_until->toIso8601String() }}').getTime();
            
            const timer = setInterval(function() {
                const now = new Date().getTime();
                const distance = endTime - now;
                
                if (distance < 0) {
                    clearInterval(timer);
                    document.getElementById('days').textContent = '0';
                    document.getElementById('hours').textContent = '0';
                    document.getElementById('minutes').textContent = '0';
                    document.getElementById('seconds').textContent = '0';
                    return;
                }
                
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                document.getElementById('days').textContent = String(days).padStart(2, '0');
                document.getElementById('hours').textContent = String(hours).padStart(2, '0');
                document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
                document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');
            }, 1000);
        }
        
        // Update countdown when page loads
        updateCountdown();
    </script>
    @endif

    <!-- Support Email Script -->
    <script>
        function sendSupportEmail() {
            // Bisa membuka email client atau menampilkan form support
            window.location.href = 'mailto:support@example.com?subject=Bantuan%20Akun%20Disuspend&body=Halo%20Support%2C%0A%0ASaya%20membutuhkan%20bantuan%20mengenai%20akun%20yang%20sedang%20disuspend.%0A%0AEmail%3A%20{{ $user->email }}%0ANama%3A%20{{ $user->name }}%0A%0AAlasan%3A%20{{ $user->suspension_reason ?? '-' }}';
        }
    </script>
</body>
</html>
