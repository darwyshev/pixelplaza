@extends('sidebar')

@section('title', 'PIXEL PLAZA - My Lynk')
@section('page-title', 'My Lynk')

@section('content')
<style>
    /* Toast Notification Styles */
    .toast-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        min-width: 300px;
        padding: 16px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        opacity: 0;
        transform: translateX(400px);
        transition: all 0.3s ease;
        overflow: hidden;
    }
    
    .toast-notification.show {
        opacity: 1;
        transform: translateX(0);
    }
    
    .toast-notification.toast-success {
        border-left: 4px solid #10b981;
        background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
    }
    
    .toast-notification.toast-success .toast-message {
        color: #047857;
        font-weight: 500;
    }
    
    .toast-notification.toast-error {
        border-left: 4px solid #ef4444;
        background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%);
    }
    
    .toast-notification.toast-error .toast-message {
        color: #dc2626;
        font-weight: 500;
    }
    
    .toast-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .toast-message {
        flex: 1;
        font-size: 14px;
        line-height: 1.5;
    }
    
    .toast-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        background: linear-gradient(90deg, #10b981 0%, #059669 100%);
        animation: progress 4s linear forwards;
    }
    
    .toast-notification.toast-error .toast-progress {
        background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%);
        animation: progress 5s linear forwards;
    }
    
    @keyframes progress {
        from {
            width: 100%;
        }
        to {
            width: 0%;
        }
    }
    
    @media (max-width: 640px) {
        .toast-notification {
            min-width: auto;
            left: 10px;
            right: 10px;
            transform: translateY(-400px);
        }
        
        .toast-notification.show {
            transform: translateY(0);
        }
    }
</style>

<!-- Centered Container -->
<div class="max-w-4xl mx-auto px-4">
    <div class="space-y-8">
        <!-- Lynk URL Section -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-4">My URL</h3>
            
            <div class="space-y-4">
                <div class="flex items-center space-x-3 p-4 bg-gray-50 rounded-xl">
                    <span class="text-gray-600 font-medium">My URL:</span>
                    <span class="text-blue-600 font-semibold" id="displayUrl">https://pixelplaza/{{ auth()->user()->custom_url ?? auth()->user()->name }}</span>
                </div>
                
                <div class="flex space-x-3">
                    <button class="flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                        <i class="fas fa-share-alt mr-2"></i>
                        Share
                    </button>
                    <button onclick="openCustomizeUrlModal()" class="flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-edit mr-2"></i>
                        Customize URL
                    </button>
                </div>
            </div>
        </div>

        <!-- Your Pages Section -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
           

            <!-- Add New Block Button - Centered -->
           <div class="flex justify-center mb-6">
    <a href="{{ route('penjuals.create') }}" 
       class="flex items-center justify-center w-full px-10 py-6 
              bg-gradient-to-r from-blue-500 to-purple-600 
              text-white text-xl font-semibold rounded-2xl 
              hover:shadow-xl transition-all duration-300 transform hover:scale-105">
        <i class="fas fa-plus-circle mr-3 text-2xl"></i>
        <span class="font-medium">Add new Product</span>
    </a>
</div>

            <!-- Block List - Centered Content -->
            <div class="space-y-4">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-lg font-semibold text-gray-800">product List</h4>
                    <span class="text-sm text-gray-500">{{ $produk->count() }} produk</span>
                </div>
                
                @if($produk && $produk->count() > 0)
                    <!-- Product Grid - Responsive and Centered -->
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        @foreach($produk as $index => $item)
                        <div class="flex flex-col p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl border border-blue-100 hover:shadow-md transition-all duration-300">
                            <!-- Product Image -->
                            <div class="flex justify-center mb-3">
                                <div class="w-16 h-16 rounded-lg overflow-hidden bg-gray-200 flex items-center justify-center">
                                    @if($item->foto_produk)
                                        <img src="{{ asset('uploads/' . $item->foto_produk) }}" alt="{{ $item->judul_produk }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fas fa-cube text-{{ $index % 2 == 0 ? 'blue' : 'purple' }}-500 text-xl"></i>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Product Info -->
                            <div class="flex-1 text-center mb-3">
                                <p class="font-medium text-gray-800 mb-1">{{ $item->judul_produk }}</p>
                                @if($item->deskripsi)
                                    <p class="text-sm text-gray-500">{{ Str::limit($item->deskripsi, 60) }}</p>
                                @else
                                    <p class="text-sm text-gray-400 italic">Tidak ada deskripsi</p>
                                @endif
                            </div>
                            
                            <!-- Status and Actions -->
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    Aktif
                                </span>
                                <div class="relative">
                                    <button onclick="toggleDropdown({{ $item->id }})" class="p-2 text-gray-600 hover:text-gray-800 hover:bg-white hover:bg-opacity-50 rounded-lg transition-colors">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <!-- Dropdown Menu -->
                                    <div id="dropdown-{{ $item->id }}" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-10">
                                        <div class="py-1">
                                            <button onclick="openEditModal({{ $item->id }}, {{ json_encode($item->judul_produk) }}, {{ json_encode($item->deskripsi) }}, {{ $item->harga }}, {{ json_encode($item->link) }})" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                                                <i class="fas fa-edit mr-2 text-blue-500"></i>
                                                Edit Produk
                                            </button>
                                            <button onclick="openDeleteModal({{ $item->id }}, {{ json_encode($item->judul_produk) }})" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center">
                                                <i class="fas fa-trash mr-2 text-red-500"></i>
                                                Hapus Produk
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <!-- Empty State - Centered -->
                    <div class="text-center py-12">
                        <div class="w-16 h-16 mx-auto bg-gray-100 rounded-full flex items-center justify-center mb-4">
                            <i class="fas fa-cube text-gray-400 text-xl"></i>
                        </div>
                        <p class="text-gray-500 mb-4">Belum ada produk di katalog</p>
                        <a href="{{ route('penjuals.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg hover:shadow-lg transition-all duration-300">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Produk Pertama
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Produk -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto transform transition-all duration-300">
        <!-- Header dengan gradient background -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-4 flex items-center justify-between rounded-t-2xl">
            <div class="flex items-center gap-3">
                <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                    <i class="fas fa-edit text-white text-lg"></i>
                </div>
                <h3 class="text-xl font-bold text-white">Edit Produk</h3>
            </div>
            <button onclick="closeEditModal()" class="text-white hover:bg-white hover:bg-opacity-20 p-2 rounded-lg transition-colors duration-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div class="p-6">
            <div id="editFormError" class="hidden p-4 mb-4 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-lg text-red-700 text-sm font-medium flex items-start gap-3">
                <i class="fas fa-exclamation-circle mt-0.5 flex-shrink-0"></i>
                <span id="editFormErrorText"></span>
            </div>
            
            <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')
                
                <!-- Judul Produk -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">
                        <i class="fas fa-heading text-blue-500 mr-2"></i>Judul Produk
                    </label>
                    <input type="text" id="edit_judul_produk" name="judul_produk" class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 placeholder-gray-400" placeholder="Nama produk..." required>
                </div>
                
                <!-- Link Produk -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">
                        <i class="fas fa-link text-blue-500 mr-2"></i>Link Produk
                    </label>
                    <input type="url" id="edit_link" name="link" class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 placeholder-gray-400" placeholder="https://contoh.com/produk">
                    <p class="text-xs text-gray-500 mt-1.5">Link ke produk atau toko online Anda</p>
                </div>
                
                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">
                        <i class="fas fa-align-left text-blue-500 mr-2"></i>Deskripsi
                    </label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3" class="w-full px-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 placeholder-gray-400 resize-none" placeholder="Deskripsi produk..."></textarea>
                </div>
                
                <!-- Harga -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">
                        <i class="fas fa-tag text-blue-500 mr-2"></i>Harga
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-2.5 text-gray-500 font-semibold">Rp</span>
                        <input type="number" id="edit_harga" name="harga" class="w-full pl-10 pr-4 py-2.5 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 placeholder-gray-400" placeholder="0" required>
                    </div>
                </div>
                
                <!-- Foto Produk -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">
                        <i class="fas fa-image text-blue-500 mr-2"></i>Foto Produk
                    </label>
                    <div class="relative">
                        <input type="file" id="edit_foto" name="foto_produk" accept="image/*" class="hidden" onchange="previewImage(event)">
                        <label for="edit_foto" class="flex items-center justify-center gap-3 px-4 py-3 border-2 border-dashed border-blue-300 rounded-lg cursor-pointer hover:bg-blue-50 transition-colors duration-200 group">
                            <i class="fas fa-cloud-upload-alt text-blue-500 text-lg group-hover:scale-110 transition-transform"></i>
                            <div class="text-left">
                                <p class="text-sm font-medium text-gray-700">Pilih foto</p>
                                <p class="text-xs text-gray-500">atau drag & drop</p>
                            </div>
                        </label>
                        <div id="imagePreview" class="mt-3 hidden">
                            <img id="previewImg" src="" alt="Preview" class="w-full h-32 object-cover rounded-lg border-2 border-gray-200">
                            <button type="button" onclick="clearImagePreview()" class="mt-2 w-full px-3 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors text-sm font-medium">
                                <i class="fas fa-trash-alt mr-1"></i>Hapus
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1.5">Biarkan kosong jika tidak ingin mengubah foto</p>
                </div>
                
                <!-- Buttons -->
                <div class="flex gap-3 mt-8 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeEditModal()" class="flex-1 px-4 py-2.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition-all duration-200 hover:border-gray-400">
                        <i class="fas fa-times mr-2"></i>Batal
                    </button>
                    <button type="submit" id="editSubmitBtn" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105 active:scale-95">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
        </form>
    </div>
</div>

<!-- Modal Customize URL -->
<div id="customizeUrlModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Customize URL</h3>
        
        <form id="customizeUrlForm" method="POST" action="{{ route('penjuals.updateUrl') }}" class="space-y-4">
            @csrf
            <div id="customUrlError" class="hidden p-3 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm"></div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Custom URL</label>
                <div class="flex items-center bg-gray-100 rounded-lg px-3 py-2">
                    <span class="text-gray-600">https://pixelplaza/</span>
                    <input type="text" name="custom_url" id="customUrlInput" class="flex-1 bg-transparent border-0 focus:outline-none focus:ring-0 font-medium" placeholder="{{ auth()->user()->name }}" required>
                </div>
                <p class="text-xs text-gray-500 mt-2">* Gunakan huruf, angka, dan underscore saja</p>
            </div>
            
            <div class="flex space-x-3 mt-6">
                <button type="button" onclick="closeCustomizeUrlModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Batal
                </button>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Delete Produk -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4">
        <div class="text-center">
            <div class="w-16 h-16 mx-auto bg-red-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-trash text-red-600 text-xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Hapus Produk</h3>
            <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus produk "<span id="delete_product_name"></span>"? Tindakan ini tidak dapat dibatalkan.</p>
            
            <div class="flex space-x-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Batal
                </button>
                <form id="deleteForm" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle dropdown
function toggleDropdown(id) {
    const dropdown = document.getElementById(`dropdown-${id}`);
    // Tutup semua dropdown lain
    document.querySelectorAll('[id^="dropdown-"]').forEach(d => {
        if (d.id !== `dropdown-${id}`) {
            d.classList.add('hidden');
        }
    });
    // Toggle dropdown yang diklik
    dropdown.classList.toggle('hidden');
}

// Tutup dropdown ketika klik di luar
document.addEventListener('click', function(event) {
    if (!event.target.closest('[id^="dropdown-"]') && !event.target.closest('button[onclick^="toggleDropdown"]')) {
        document.querySelectorAll('[id^="dropdown-"]').forEach(d => {
            d.classList.add('hidden');
        });
    }
});

// Modal Customize URL
function openCustomizeUrlModal() {
    document.getElementById('customizeUrlModal').classList.remove('hidden');
}

function closeCustomizeUrlModal() {
    document.getElementById('customizeUrlModal').classList.add('hidden');
}

// Handle Customize URL Form Submit with AJAX
document.getElementById('customizeUrlForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const customUrl = document.getElementById('customUrlInput').value;
    const errorDiv = document.getElementById('customUrlError');
    const form = this;
    const submitBtn = form.querySelector('button[type="submit"]');
    
    // Disable button saat loading
    submitBtn.disabled = true;
    submitBtn.textContent = 'Menyimpan...';
    errorDiv.classList.add('hidden');
    
    // Send AJAX request dengan headers yang lebih lengkap
    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            custom_url: customUrl
        })
    })
    .then(response => {
        // Log response details for debugging
        console.log('Response Status:', response.status);
        console.log('Response OK:', response.ok);
        console.log('Response Headers:', {
            contentType: response.headers.get('content-type'),
            statusText: response.statusText
        });
        
        // Try to parse as JSON first (regardless of content-type header)
        return response.text().then(text => {
            console.log('Raw response text length:', text.length);
            console.log('First 100 chars:', text.substring(0, 100));
            
            let data;
            try {
                // Try JSON parse
                data = JSON.parse(text);
                console.log('Successfully parsed as JSON');
            } catch (parseError) {
                // If JSON parse fails, check content-type
                console.error('JSON parse failed:', parseError.message);
                const contentType = response.headers.get('content-type');
                
                if (!contentType || !contentType.includes('application/json')) {
                    console.error('Content-Type is not JSON:', contentType);
                    throw new Error('Server error: Expected JSON response');
                }
                
                throw parseError;
            }
            
            return {
                ok: response.ok,
                status: response.status,
                statusText: response.statusText,
                data: data
            };
        });
    })
    .then(result => {
        const { ok, status, statusText, data } = result;
        
        console.log('Parsed Response:', data);
        
        // Check if response is valid JSON object
        if (!data || typeof data !== 'object') {
            throw new Error('Response bukan object JSON yang valid');
        }
        
        if (data.success === true) {
            console.log('✅ Success! Updating display URL...');
            
            // Update URL display
            document.getElementById('displayUrl').textContent = 'https://pixelplaza/' + customUrl;
            
            // Show success toast notification
            showSuccessToast('✅ URL custom berhasil diperbarui menjadi: https://pixelplaza/' + customUrl);
            
            // Close modal
            setTimeout(() => closeCustomizeUrlModal(), 500);
            
            // Reset form
            form.reset();
            errorDiv.classList.add('hidden');
        } else if (data.success === false) {
            console.log('❌ Error from server:', data);
            
            // Show error
            let errorMessage = data.message || 'Terjadi kesalahan saat menyimpan';
            
            if (data.errors && data.errors.custom_url && Array.isArray(data.errors.custom_url)) {
                errorMessage = data.errors.custom_url[0] || errorMessage;
            }
            
            console.log('Error message:', errorMessage);
            errorDiv.textContent = errorMessage;
            errorDiv.classList.remove('hidden');
        } else {
            throw new Error('Response tidak memiliki field success. Data: ' + JSON.stringify(data));
        }
    })
    .catch(error => {
        console.error('❌ Full Error Object:', error);
        console.error('Error Message:', error.message);
        console.error('Error Stack:', error.stack);
        
        // Provide detailed error message
        let errorMessage = 'Terjadi kesalahan';
        
        // Specific error handling
        if (error.message && error.message.includes('JSON')) {
            errorMessage = 'Server error - silakan coba lagi atau hubungi admin';
            console.error('JSON issue detected');
        } else if (error.message && error.message.includes('fetch')) {
            errorMessage = 'Gagal terhubung ke server - periksa koneksi Anda';
        } else if (error.message && error.message.includes('Network')) {
            errorMessage = 'Jaringan error - periksa koneksi internet Anda';
        } else {
            errorMessage = error.message || errorMessage;
        }
        
        console.error('Final error message to show:', errorMessage);
        errorDiv.textContent = errorMessage;
        errorDiv.classList.remove('hidden');
    })
    .finally(() => {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.textContent = 'Simpan';
    });
});

// Modal Edit
function openEditModal(id, judul, deskripsi, harga, link) {
    console.log('Edit produk ID:', id);
    // Handle case when parameters are JSON strings (they will be parsed by browser)
    document.getElementById('edit_judul_produk').value = typeof judul === 'string' ? judul : '';
    document.getElementById('edit_deskripsi').value = typeof deskripsi === 'string' ? deskripsi : '';
    document.getElementById('edit_harga').value = typeof harga === 'number' ? harga : 0;
    document.getElementById('edit_link').value = typeof link === 'string' ? link : '';
    document.getElementById('editForm').action = `/penjuals/${id}`;
    document.getElementById('editForm').dataset.productId = id;
    console.log('Form action:', document.getElementById('editForm').action);
    document.getElementById('editModal').classList.remove('hidden');
    document.getElementById('editFormError').classList.add('hidden');
    
    // Tutup dropdown
    document.getElementById(`dropdown-${id}`).classList.add('hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
}

// Handle Edit Form Submit
document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = document.getElementById('editSubmitBtn');
    const errorDiv = document.getElementById('editFormError');
    const productId = form.dataset.productId;
    
    // Disable button
    submitBtn.disabled = true;
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
    errorDiv.classList.add('hidden');
    
    // Create FormData untuk file upload
    const formData = new FormData(form);
    
    // Send request
    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => {
        const status = response.status;
        return response.json().then(data => ({ status, data }));
    })
    .then(({ status, data }) => {
        console.log('Response Status:', status);
        console.log('Response Data:', data);
        
        if (status === 200 || data.success === true) {
            // Show success message
            showSuccessToast('✅ Produk berhasil diperbarui');
            
            // Close modal after 500ms
            setTimeout(() => {
                closeEditModal();
                // Reload halaman untuk update produk list
                location.reload();
            }, 800);
        } else if (data.errors) {
            // Show validation errors
            let errorMsg = '';
            for (const field in data.errors) {
                errorMsg += data.errors[field].join(', ') + ' ';
            }
            document.getElementById('editFormErrorText').textContent = errorMsg.trim() || 'Validasi gagal';
            errorDiv.classList.remove('hidden');
        } else {
            document.getElementById('editFormErrorText').textContent = data.message || 'Terjadi kesalahan';
            errorDiv.classList.remove('hidden');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('editFormErrorText').textContent = 'Terjadi kesalahan: ' + error.message;
        errorDiv.classList.remove('hidden');
    })
    .finally(() => {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});

// Modal Delete
function openDeleteModal(id, judul) {
    console.log('Delete produk ID:', id); // Debug
    document.getElementById('delete_product_name').textContent = judul;
    document.getElementById('deleteForm').action = `/penjuals/${id}`;
    console.log('Delete form action:', document.getElementById('deleteForm').action); // Debug
    document.getElementById('deleteModal').classList.remove('hidden');
    
    // Tutup dropdown
    document.getElementById(`dropdown-${id}`).classList.add('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Image Preview Functions
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}

function clearImagePreview() {
    document.getElementById('edit_foto').value = '';
    document.getElementById('imagePreview').classList.add('hidden');
    document.getElementById('previewImg').src = '';
}

// Tutup modal dengan ESC
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeEditModal();
        closeDeleteModal();
    }   
});

// Toast Notification Function
function showSuccessToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast-notification toast-success';
    toast.innerHTML = `
        <div class="toast-content">
            <div class="toast-message">${message}</div>
        </div>
        <div class="toast-progress"></div>
    `;
    document.body.appendChild(toast);
    
    // Trigger animation
    setTimeout(() => toast.classList.add('show'), 10);
    
    // Remove after 4 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

function showErrorToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast-notification toast-error';
    toast.innerHTML = `
        <div class="toast-content">
            <div class="toast-message">${message}</div>
        </div>
        <div class="toast-progress"></div>
    `;
    document.body.appendChild(toast);
    
    // Trigger animation
    setTimeout(() => toast.classList.add('show'), 10);
    
    // Remove after 5 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

</script>
@endsection