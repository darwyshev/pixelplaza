<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->judul_produk }} | Pixel Plaza</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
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
    <!-- Header with Back Button -->
    <div class="bg-white border-b sticky top-0 z-40 shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('katalog') }}" class="p-2 hover:bg-gray-100 rounded-full transition-colors duration-200">
                        <i class="bi bi-arrow-left text-xl text-gray-600"></i>
                    </a>
                    <h1 class="text-xl font-bold text-gray-800">Detail Produk</h1>
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="shareProduct()" class="p-2 hover:bg-gray-100 rounded-full transition-colors duration-200">
                        <i class="bi bi-share text-xl text-gray-600"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Detail -->
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="grid md:grid-cols-2 gap-0">
                <!-- Product Image -->
                <div class="relative bg-gray-50 p-8">
                    <div class="aspect-square rounded-2xl overflow-hidden bg-white shadow-md relative group">
                        @if($produk->foto_produk)
                            <img src="{{ asset('uploads/' . $produk->foto_produk) }}" alt="{{ $produk->judul_produk }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                <i class="bi bi-image text-gray-400 text-6xl"></i>
                            </div>
                        @endif
                        
                        <!-- Wishlist Button -->
                        <button onclick="toggleWishlist({{ $produk->id }})" class="absolute top-4 right-4 p-3 rounded-full bg-white/90 backdrop-blur-sm hover:bg-white shadow-lg transition-all duration-200 hover:scale-110">
                            <i class="bi bi-heart text-gray-400 hover:text-red-500 text-xl"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Product Info -->
                <div class="p-8 space-y-8">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800 mb-4 leading-tight">{{ $produk->judul_produk }}</h1>
                       
                    </div>
                    
                    <!-- Price -->
                    <div class="bg-gradient-to-r from-purple-50 to-blue-50 rounded-xl p-6">
                        <div class="text-4xl font-bold bg-gradient-to-r from-purple-primary to-blue-primary bg-clip-text text-transparent mb-2">
                            Rp{{ number_format($produk->harga, 0, ',', '.') }}
                        </div>
                        <div class="text-sm text-gray-600">Harga sudah termasuk PPN</div>
                    </div>
                    
                    <!-- Availability -->
                    <div class="flex items-center space-x-2">
                        <i class="bi bi-check-circle text-green-500"></i>
                        <span class="text-gray-700">Status:</span>
                        <span class="font-semibold text-green-600">Selalu Tersedia</span>
                    </div>
                    
                    <!-- Quantity Selector -->
                    <div class="space-y-3">
                        <label class="text-gray-700 font-medium text-base">Jumlah:</label>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center border-2 border-gray-200 rounded-lg overflow-hidden">
                                <button onclick="decreaseQuantity()" class="p-3 hover:bg-gray-50 transition-colors duration-200">
                                    <i class="bi bi-dash text-gray-600"></i>
                                </button>
                                <input type="number" id="quantity" value="1" min="1" class="w-20 text-center border-none focus:outline-none text-lg font-medium py-3">
                                <button onclick="increaseQuantity()" class="p-3 hover:bg-gray-50 transition-colors duration-200">
                                    <i class="bi bi-plus text-gray-600"></i>
                                </button>
                            </div>
                            <span class="text-gray-500 text-sm">unit</span>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="space-y-4">
                        <button onclick="addToCart({{ $produk->id }})" class="w-full bg-gradient-to-r from-purple-primary to-blue-primary text-white py-4 px-6 rounded-xl font-semibold hover:shadow-xl transition-all duration-300 transform hover:scale-[1.02] flex items-center justify-center space-x-3">
                            <i class="bi bi-cart-plus text-xl"></i>
                            <span class="text-lg">Tambah ke Keranjang</span>
                        </button>
                        <button onclick="buyNow({{ $produk->id }})" class="w-full border-2 border-purple-primary text-purple-primary py-4 px-6 rounded-xl font-semibold hover:bg-purple-primary hover:text-white transition-all duration-300 transform hover:scale-[1.02] flex items-center justify-center space-x-3">
                            <i class="bi bi-lightning text-xl"></i>
                            <span class="text-lg">Beli Sekarang</span>
                        </button>
                    </div>
                    
                    <!-- Additional Info -->
                    <div class="border-t pt-6 space-y-4">
                        <div class="grid grid-cols-1 gap-3">
                            <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg">
                                <i class="bi bi-shield-check text-green-500 text-lg"></i>
                                <span class="text-gray-700 font-medium">100% Original & Terpercaya</span>
                            </div>
                            <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg">
                                <i class="bi bi-download text-blue-500 text-lg"></i>
                                <span class="text-gray-700 font-medium">Download Instan Setelah Pembayaran</span>
                            </div>
                            <div class="flex items-center space-x-3 p-3 bg-purple-50 rounded-lg">
                                <i class="bi bi-arrow-clockwise text-purple-500 text-lg"></i>
                                <span class="text-gray-700 font-medium">Garansi 30 Hari Uang Kembali</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product Description -->
            <div class="border-t bg-gray-50 p-8">
                <div class="max-w-4xl mx-auto">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Deskripsi Produk</h3>
                    <div class="bg-white rounded-lg p-6 shadow-sm">
                        <div class="text-gray-700 leading-relaxed text-base">
                            @if($produk->deskripsi)
                                {!! nl2br(e($produk->deskripsi)) !!}
                            @else
                                <p class="text-gray-500 italic text-center py-8">Deskripsi produk akan segera ditambahkan.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($produkTerkait->count() > 0)
        <div class="mt-12 bg-white rounded-lg shadow-sm p-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-8 text-center">Produk Terkait</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($produkTerkait as $item)
                    <a href="{{ route('detailproduk', $item->id) }}" class="group bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <div class="relative overflow-hidden">
                            @if($item->foto_produk)
                                <img src="{{ asset('uploads/' . $item->foto_produk) }}" alt="{{ $item->judul_produk }}" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="w-full h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                    <i class="bi bi-image text-gray-400 text-3xl"></i>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        <div class="p-4">
                            <h4 class="text-sm font-medium text-gray-800 mb-3 h-10 line-clamp-2 leading-tight group-hover:text-purple-primary transition-colors duration-200">{{ $item->judul_produk }}</h4>
                            <div class="text-purple-primary font-bold text-base">
                                Rp{{ number_format($item->harga, 0, ',', '.') }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- Cart Notification -->
    <div id="cartNotification" class="fixed top-4 right-4 bg-green-500 text-white p-4 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 z-50">
        <div class="flex items-center space-x-2">
            <i class="bi bi-check-circle"></i>
            <span>Produk berhasil ditambahkan ke keranjang!</span>
        </div>
    </div>

    <!-- Floating Cart Button -->
    <div class="fixed bottom-6 right-6 z-50">
        <button onclick="goToCart()" class="bg-purple-primary text-white p-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-110">
            <i class="bi bi-cart text-xl"></i>
            <span id="cartBadge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center hidden">0</span>
        </button>
    </div>

    <script>
        // Product data from server - properly escaped for JavaScript
        const currentProduct = {
            id: {{ $produk->id }},
            title: @json($produk->judul_produk),
            price: {{ $produk->harga }},
            image: @json($produk->foto_produk ? asset('uploads/' . $produk->foto_produk) : ''),
            description: @json($produk->deskripsi ?? '')
        };

        let cartItems = JSON.parse(localStorage.getItem('cartItems') || '[]');

        function updateCartBadge() {
            const badge = document.getElementById('cartBadge');
            const totalItems = cartItems.reduce((sum, item) => sum + item.quantity, 0);
            
            if (totalItems > 0) {
                badge.textContent = totalItems;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        function increaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value) || 1;
            quantityInput.value = currentValue + 1;
        }

        function decreaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value) || 1;
            if (currentValue > 1) {
                quantityInput.value = currentValue - 1;
            }
        }

        function addToCart(productId) {
            const quantity = parseInt(document.getElementById('quantity').value) || 1;
            
            // Check if product already in cart
            const existingItemIndex = cartItems.findIndex(item => item.id === productId);
            
            if (existingItemIndex > -1) {
                // Update quantity if already exists
                cartItems[existingItemIndex].quantity += quantity;
            } else {
                // Add new item to cart
                cartItems.push({
                    id: productId,
                    title: currentProduct.title,
                    price: currentProduct.price,
                    quantity: quantity,
                    image: currentProduct.image
                });
            }
            
            // Save to localStorage
            localStorage.setItem('cartItems', JSON.stringify(cartItems));
            
            // Update cart badge
            updateCartBadge();
            
            // Show notification
            showCartNotification();
            
            // Optional: Send to server
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            }).catch(error => {
                console.log('Cart sync error:', error);
                // Continue with local storage even if server fails
            });
        }

        function buyNow(productId) {
            const quantity = parseInt(document.getElementById('quantity').value) || 1;
            
            // Redirect to checkout page with GET parameters (sesuai dengan controller show method)
            const checkoutUrl = new URL('/checkout', window.location.origin);
            checkoutUrl.searchParams.set('product_id', productId);
            checkoutUrl.searchParams.set('quantity', quantity);
            
            // Redirect to checkout page
            window.location.href = checkoutUrl.toString();
        }

        function showCartNotification() {
            const notification = document.getElementById('cartNotification');
            notification.classList.remove('translate-x-full');
            
            setTimeout(() => {
                notification.classList.add('translate-x-full');
            }, 3000);
        }

        function toggleWishlist(productId) {
            console.log('Toggle wishlist for product:', productId);
            
            // Toggle heart icon color
            event.target.classList.toggle('text-red-500');
            event.target.classList.toggle('text-gray-400');
            
            // Optional: Send to server
            fetch('/wishlist/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({
                    product_id: productId
                })
            }).catch(error => {
                console.log('Wishlist sync error:', error);
            });
        }

        function shareProduct() {
            if (navigator.share) {
                navigator.share({
                    title: currentProduct.title,
                    text: `Lihat produk ini: ${currentProduct.title}`,
                    url: window.location.href
                });
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(window.location.href).then(() => {
                    alert('Link produk berhasil disalin!');
                });
            }
        }

        function goToCart() {
            // Redirect to cart page
            window.location.href = '/cart';
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.getElementById('quantity');
            if (quantityInput) {
                quantityInput.addEventListener('input', function() {
                    let value = parseInt(this.value) || 1;
                    
                    if (value < 1) {
                        value = 1;
                    }
                    
                    this.value = value;
                });
            }
            
            // Update cart badge on page load
            updateCartBadge();
        });
    </script>
</body>
</html>