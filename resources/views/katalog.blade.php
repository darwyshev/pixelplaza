<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Produk | Marketplace</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    @php
        // Ambil appearance settings dari user yang login
        $appearance = [];
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->appearance_settings) {
                $appearance = json_decode($user->appearance_settings, true);
            }
        }
        
        // Default values
        $primaryColor = $appearance['primary_color'] ?? 'blue';
        $accentColor = $appearance['accent_color'] ?? 'cyan';
        
        // Color hex mappings untuk CSS variables
        $colorHex = [
            'blue' => '#3b82f6',
            'indigo' => '#4f46e5',
            'purple' => '#a855f7',
            'violet' => '#8b5cf6',
            'cyan' => '#06b6d4',
            'pink' => '#ec4899',
            'rose' => '#f43f5e',
            'teal' => '#14b8a6',
        ];
    @endphp
    
    <style>
        :root {
            --primary-color: {{ $colorHex[$primaryColor] ?? '#3b82f6' }};
            --accent-color: {{ $colorHex[$accentColor] ?? '#06b6d4' }};
            --primary-light: {{ $colorHex[$primaryColor] ?? '#3b82f6' }}22;
            --accent-light: {{ $colorHex[$accentColor] ?? '#06b6d4' }}22;
        }
        
        .primary-gradient {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
        }
        
        .primary-text {
            color: var(--primary-color);
        }
        
        .primary-border {
            border-color: var(--primary-color);
        }
        
        .primary-bg {
            background-color: var(--primary-color);
        }
        
        .hover-primary:hover {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .focus-primary:focus {
            border-color: var(--primary-color);
            outline: none;
        }
    </style>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'purple-primary': '#6366f1',
                        'blue-primary': '#3b82f6'
                    }
                }
            }
        }
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <div class="bg-white border-b">
        <div class="container mx-auto px-4 py-6">
            <div class="flex items-start space-x-6">
                <!-- Marketplace Logo dengan warna primary -->
                <div class="w-20 h-20 primary-gradient rounded-full flex items-center justify-center text-white text-2xl font-bold">
                    MP
                </div>
                
                <!-- Marketplace Info -->
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-2">
                        <h1 class="text-2xl font-bold text-gray-800">Semua Produk</h1>
                        
                    </div>
                    <p class="text-gray-600 mb-3">
                        Temukan berbagai produk dari penjual terpercaya di platform kami
                    </p>
                    
                    <!-- Stats -->
                    <div class="flex items-center space-x-8 text-sm">
                        <div><span class="font-semibold">{{ $produk->count() }}</span> <span class="text-gray-600">Total Produk</span></div>
                        
                            
                            
                            
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                @auth
                    
                @else
                    <div class="flex space-x-3">
                        <a href="{{ route('login') }}" class="px-4 py-2 bg-purple-primary text-white rounded hover:bg-purple-600">
                            <i class="bi bi-box-arrow-in-right mr-2"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 border border-purple-primary text-purple-primary rounded hover:bg-purple-50">
                            <i class="bi bi-person-plus mr-2"></i>Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="bg-white border-b">
        <div class="container mx-auto px-4">
            <nav class="flex space-x-8">
                <a href="/" class="py-4 px-2 border-b-2 border-transparent text-gray-600 hover-primary">Beranda</a>
                <a href="{{ route('katalog.semua') }}" class="py-4 px-2 border-b-2 primary-border primary-text font-semibold">Semua Produk</a>
               
            </nav>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white border-b">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <button class="flex items-center space-x-2 px-3 py-2 border border-gray-300 rounded text-sm hover-primary">
                        <i class="bi bi-funnel"></i>
                        <span>FILTER</span>
                    </button>
                    <div class="text-sm text-gray-600">
                        <span>Menampilkan:</span>
                        <span class="text-gray-800 ml-1">{{ $produk->count() }} produk dari semua penjual</span>
                    </div>
                </div>
                <select class="border border-gray-300 rounded px-3 py-2 text-sm focus-primary">
                    <option>Terbaru</option>
                    <option>Terlama</option>
                    <option>Harga Terendah</option>
                    <option>Harga Tertinggi</option>
                    <option>Rating Tertinggi</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="container mx-auto px-4 py-6">
        @if($produk->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
                @foreach($produk as $item)
                    <a href="{{ route('detailproduk', $item->id) }}" onclick="incrementProductView({{ $item->id }})" class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <div class="relative">
                            @if($item->foto_produk)
                                <img src="{{ asset('uploads/' . $item->foto_produk) }}" alt="{{ $item->judul_produk }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <i class="bi bi-image text-gray-400 text-2xl"></i>
                                 </div>
                            @endif

                            <button onclick="event.preventDefault(); toggleWishlist({{ $item->id }})" class="absolute top-2 right-2 p-1 rounded-full bg-white/80 hover:bg-white">
                                <i class="bi bi-heart text-gray-400 hover:text-red-500"></i>
                            </button>

                            <!-- Badge Penjual -->
                            @if($item->user)
                                <div class="absolute bottom-2 left-2 bg-black/70 text-white text-xs px-2 py-1 rounded">
                                    {{ $item->user->name }}
                                </div>
                            @endif
                        </div>
                        <div class="p-3">
                            <h3 class="text-sm text-gray-800 mb-2 h-10 line-clamp-2 leading-tight">{{ $item->judul_produk }}</h3>
                            <div class="mb-2">
                                <span class="text-purple-primary font-semibold text-base">Rp{{ number_format($item->harga, 0, ',', '.') }}</span>
                            </div>
                            
                            <!-- Info Penjual -->
                            @if($item->user)
                                <div class="mb-2 text-xs text-gray-500">
                                    <i class="bi bi-shop text-xs"></i>
                                    <a href="{{ route('katalog.penjual', $item->user->id) }}" 
                                       onclick="event.preventDefault(); event.stopPropagation(); window.open(this.href, '_blank');"
                                       class="hover:text-purple-primary">
                                        {{ $item->user->name }}
                                    </a>
                                </div>
                            @endif

                            <div class="flex items-center justify-between text-xs text-gray-500">
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded">Tersedia</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination jika diperlukan -->
            <div class="mt-8 flex justify-center">
                <!-- Pagination links akan ada di sini -->
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="w-24 h-24 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <i class="bi bi-box text-gray-400 text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Belum Ada Produk</h3>
                <p class="text-gray-500 mb-6">Belum ada produk yang ditambahkan oleh penjual manapun</p>
                @auth
                   
                @else
                    
                @endauth
            </div>
        @endif
    </div>

    <!-- Seller Info Section -->
    @if($produk->count() > 0)
        <div class="bg-white border-t mt-8">
            <div class="container mx-auto px-4 py-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-6 text-center">Penjual Terpercaya</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach($produk->pluck('user')->unique('id')->take(6) as $seller)
                        @if($seller)
                            <a href="{{ route('katalog.penjual', $seller->id) }}" class="text-center p-4 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="w-12 h-12 mx-auto mb-2 bg-gradient-to-br from-purple-primary to-blue-primary rounded-full flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr($seller->name, 0, 2)) }}
                                </div>
                                <h4 class="text-sm font-medium text-gray-800 mb-1">{{ $seller->name }}</h4>
                                <p class="text-xs text-gray-500">{{ $seller->produk->count() }} produk</p>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <script>
        function incrementProductView(productId) {
            // Kirim AJAX request untuk increment views
            fetch(`/api/product/${productId}/increment-views`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('View incremented:', data);
            })
            .catch(error => console.error('Error:', error));
        }

        function toggleWishlist(productId) {
            console.log('Toggle wishlist for product:', productId);
            // Implementasi wishlist bisa ditambahkan nanti
        }
    </script>
</body>
</html>