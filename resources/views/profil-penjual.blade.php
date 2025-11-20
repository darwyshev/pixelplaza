@extends('sidebar')

@section('title', 'PIXEL PLAZA - Profil Penjual')
@section('page-title', 'Profil Penjual')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-700 rounded-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black bg-opacity-10"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-white bg-opacity-5 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white bg-opacity-5 rounded-full -ml-24 -mb-24"></div>
        <div class="relative z-10">
            <h2 class="text-3xl font-bold mb-2">Profil Penjual</h2>
            <p class="text-blue-100 text-lg">Kelola informasi profil dan preferensi akun Anda</p>
        </div>
    </div>

    <!-- Profile Edit Form -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100">
        <form id="profileForm" enctype="multipart/form-data" method="POST" action="{{ route('profil-penjual.update') }}">
            @csrf
            <!-- Profile Header -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <h3 class="text-2xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-user-edit text-blue-600 mr-3"></i>
                        Informasi Profil
                    </h3>
                    <div class="flex space-x-3 flex-wrap">
                        <button type="button" id="cancelBtn" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-all duration-300 hidden">
                            <i class="fas fa-times mr-2"></i>Batal
                        </button>
                        <button type="button" id="editBtn" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-2 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-edit mr-2"></i>Edit Profil
                        </button>
                        <button type="submit" id="saveBtn" class="bg-gradient-to-r from-green-500 to-blue-600 text-white px-4 py-2 rounded-lg hover:shadow-lg transition-all duration-300 transform hover:scale-105 hidden">
                            <i class="fas fa-save mr-2"></i>Simpan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Profile Content -->
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                    <!-- Profile Picture Section -->
                    <div class="lg:col-span-1">
                        <div class="text-center">
                            <div class="relative inline-block">
                                <div class="w-40 h-40 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full mx-auto mb-4 flex items-center justify-center shadow-lg overflow-hidden">
                                    <img id="profileImage" src="{{ Auth::user()->profile_picture ? asset('uploads/profiles/' . Auth::user()->profile_picture) : '' }}" alt="Profile" class="w-full h-full object-cover {{ Auth::user()->profile_picture ? '' : 'hidden' }}">
                                    <i id="profileIcon" class="fas fa-user text-white text-5xl {{ Auth::user()->profile_picture ? 'hidden' : '' }}"></i>
                                </div>
                                <div id="uploadSection" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 rounded-full opacity-0 hover:opacity-100 transition-opacity duration-300 cursor-pointer hidden">
                                    <i class="fas fa-camera text-white text-2xl"></i>
                                </div>
                                <input type="file" id="profilePicture" name="profile_picture" accept="image/*" class="hidden">
                            </div>
                            
                            <!-- Profile Status -->
                            <div class="mt-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-circle text-green-400 mr-2"></i>Aktif
                                </span>
                            </div>

                            <!-- Profile Stats -->
                            <div class="mt-6 space-y-3">
                                <div class="bg-purple-50 rounded-xl p-3">
                                    <p class="text-sm text-gray-600">Total Penjualan</p>
                                    <p class="text-lg font-bold text-purple-600" id="totalPenjualan">{{ $totalPenjualan ?? 0 }}</p>
                                </div>
                                <div class="bg-green-50 rounded-xl p-3">
                                    <p class="text-sm text-gray-600">Bergabung</p>
                                    <p class="text-sm font-semibold text-green-600" id="bergabungDate">{{ Auth::user()->created_at->translatedFormat('M Y') ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Profile Information -->
                    <div class="lg:col-span-3">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Basic Information -->
                            <div class="md:col-span-2">
                                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                    Informasi Dasar
                                </h4>
                            </div>

                            <!-- Full Name -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    <i class="fas fa-user mr-2 text-blue-500"></i>Nama Lengkap
                                </label>
                                <div class="profile-field">
                                    <span class="profile-display bg-gray-50 rounded-xl p-4 block">
                                        {{ Auth::user()->name ?? 'User' }}
                                    </span>
                                    <input 
                                        type="text" 
                                        name="name" 
                                        value="{{ Auth::user()->name ?? '' }}" 
                                        required
                                        class="profile-input hidden w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                    >
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">
                                    <i class="fas fa-envelope mr-2 text-purple-500"></i>Email
                                </label>
                                <div class="profile-field">
                                    <span class="profile-display bg-gray-50 rounded-xl p-4 block">
                                        {{ Auth::user()->email ?? 'user@example.com' }}
                                    </span>
                                    <input 
                                        type="email" 
                                        name="email" 
                                        value="{{ Auth::user()->email ?? '' }}" 
                                        required
                                        class="profile-input hidden w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-300"
                                    >
                                </div>
                            </div>
                           
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Success Message Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all duration-300 scale-95">
        <div class="text-center">
            <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-white text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Profil Berhasil Diperbarui!</h3>
            <p class="text-gray-600 mb-6">Perubahan profil Anda telah disimpan dengan sukses.</p>
            <button onclick="closeSuccessModal()" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Error Message Modal -->
<div id="errorModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md mx-4 transform transition-all duration-300 scale-95">
        <div class="text-center">
            <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-white text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Terjadi Kesalahan!</h3>
            <p class="text-gray-600 mb-6" id="errorMessage">Gagal memperbarui profil. Silakan coba lagi.</p>
            <button onclick="closeErrorModal()" class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editBtn = document.getElementById('editBtn');
    const saveBtn = document.getElementById('saveBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const profileForm = document.getElementById('profileForm');
    const uploadSection = document.getElementById('uploadSection');
    const profilePicture = document.getElementById('profilePicture');
    const profileImage = document.getElementById('profileImage');
    const profileIcon = document.getElementById('profileIcon');
    
    let isEditing = false;
    let originalData = {};

    // Toggle edit mode
    editBtn.addEventListener('click', function() {
        toggleEditMode(true);
    });

    cancelBtn.addEventListener('click', function() {
        toggleEditMode(false);
        restoreOriginalData();
    });

    // Profile picture upload
    uploadSection.addEventListener('click', function() {
        if (isEditing) {
            profilePicture.click();
        }
    });

    profilePicture.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validate file type
            const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            if (!validTypes.includes(file.type)) {
                alert('Hanya gambar (JPG, PNG, GIF) yang diperbolehkan');
                this.value = '';
                return;
            }

            // Validate file size (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar tidak boleh lebih dari 2MB');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                profileImage.src = e.target.result;
                profileImage.classList.remove('hidden');
                profileIcon.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    // Form submission
    profileForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        const originalText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
        saveBtn.disabled = true;

        // Prepare form data
        const formData = new FormData(this);

        // Send request to server
        fetch('{{ route("profil-penjual.update") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                toggleEditMode(false);
                showSuccessModal();
                
                // Refresh halaman setelah 2 detik untuk memastikan data terbaru tampil
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            } else {
                showErrorModal(data.message || 'Gagal memperbarui profil');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorModal('Terjadi kesalahan saat mengirim data');
        })
        .finally(() => {
            // Reset button
            saveBtn.innerHTML = originalText;
            saveBtn.disabled = false;
        });
    });

    function toggleEditMode(editing) {
        isEditing = editing;
        
        if (editing) {
            // Store original data
            storeOriginalData();
            
            // Show edit elements
            document.querySelectorAll('.profile-display').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.profile-input').forEach(el => el.classList.remove('hidden'));
            
            // Toggle buttons
            editBtn.classList.add('hidden');
            saveBtn.classList.remove('hidden');
            cancelBtn.classList.remove('hidden');
            uploadSection.classList.remove('hidden');
        } else {
            // Show display elements
            document.querySelectorAll('.profile-display').forEach(el => el.classList.remove('hidden'));
            document.querySelectorAll('.profile-input').forEach(el => el.classList.add('hidden'));
            
            // Toggle buttons
            editBtn.classList.remove('hidden');
            saveBtn.classList.add('hidden');
            cancelBtn.classList.add('hidden');
            uploadSection.classList.add('hidden');
        }
    }

    function storeOriginalData() {
        const inputs = document.querySelectorAll('.profile-input');
        inputs.forEach(input => {
            originalData[input.name] = input.value;
        });
    }

    function restoreOriginalData() {
        const inputs = document.querySelectorAll('.profile-input');
        inputs.forEach(input => {
            if (originalData[input.name] !== undefined) {
                input.value = originalData[input.name];
            }
        });
        
        // Reset profile picture if changed
        if (profilePicture.value) {
            profilePicture.value = '';
            if (profileImage.src && profileImage.src.startsWith('blob:')) {
                profileImage.classList.add('hidden');
                profileIcon.classList.remove('hidden');
            }
        }
    }

    function showSuccessModal() {
        const modal = document.getElementById('successModal');
        modal.classList.remove('hidden');
        modal.querySelector('.transform').classList.remove('scale-95');
        modal.querySelector('.transform').classList.add('scale-100');
    }

    function showErrorModal(message) {
        const modal = document.getElementById('errorModal');
        document.getElementById('errorMessage').textContent = message;
        modal.classList.remove('hidden');
        modal.querySelector('.transform').classList.remove('scale-95');
        modal.querySelector('.transform').classList.add('scale-100');
    }
});

function closeSuccessModal() {
    const modal = document.getElementById('successModal');
    modal.querySelector('.transform').classList.remove('scale-100');
    modal.querySelector('.transform').classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

function closeErrorModal() {
    const modal = document.getElementById('errorModal');
    modal.querySelector('.transform').classList.remove('scale-100');
    modal.querySelector('.transform').classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}
</script>
@endsection