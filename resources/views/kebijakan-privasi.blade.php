<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - Aplikasi Saya</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .main-content {
            min-height: calc(100vh - 120px);
            padding-top: 2rem;
            padding-bottom: 2rem;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 1.5rem 0;
            margin-top: auto;
        }
        .privacy-icon {
            font-size: 3rem;
            opacity: 0.8;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    
    <!-- Include Navbar -->
    @include('navbar')

    <!-- Main Content -->
    <main class="main-content flex-grow-1">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-success text-white">
                            <h2 class="card-title mb-0">
                                <i class="fas fa-shield-alt me-2"></i>
                                Kebijakan Privasi
                            </h2>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted mb-4">
                                <small><i class="fas fa-calendar me-1"></i>Terakhir diperbarui: {{ date('d F Y') }}</small>
                            </p>

                            <div class="mb-5">
                                <h4 class="text-success border-bottom pb-2">1. Informasi yang Kami Kumpulkan</h4>
                                <p class="mb-3">Kami mengumpulkan beberapa jenis informasi untuk memberikan layanan terbaik:</p>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-user privacy-icon text-success mb-3"></i>
                                                <h6 class="card-title">Informasi Personal</h6>
                                                <p class="card-text small">Nama, email, nomor telepon saat registrasi</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-laptop privacy-icon text-info mb-3"></i>
                                                <h6 class="card-title">Informasi Teknis</h6>
                                                <p class="card-text small">IP address, browser, perangkat yang digunakan</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-chart-bar privacy-icon text-warning mb-3"></i>
                                                <h6 class="card-title">Data Penggunaan</h6>
                                                <p class="card-text small">Halaman dikunjungi, waktu akses, fitur digunakan</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-cookie-bite privacy-icon text-danger mb-3"></i>
                                                <h6 class="card-title">Cookies</h6>
                                                <p class="card-text small">Data kecil untuk meningkatkan pengalaman</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-5">
                                <h4 class="text-success border-bottom pb-2">2. Bagaimana Kami Menggunakan Informasi</h4>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card bg-success bg-opacity-10 h-100">
                                            <div class="card-body">
                                                <h6 class="card-title text-success">
                                                    <i class="fas fa-star me-2"></i>Tujuan Utama:
                                                </h6>
                                                <ul class="small list-unstyled">
                                                    <li><i class="fas fa-check text-success me-2"></i>Menyediakan layanan yang diminta</li>
                                                    <li><i class="fas fa-check text-success me-2"></i>Memproses transaksi</li>
                                                    <li><i class="fas fa-check text-success me-2"></i>Memberikan dukungan pelanggan</li>
                                                    <li><i class="fas fa-check text-success me-2"></i>Mengirim notifikasi penting</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-info bg-opacity-10 h-100">
                                            <div class="card-body">
                                                <h6 class="card-title text-info">
                                                    <i class="fas fa-plus me-2"></i>Tujuan Tambahan:
                                                </h6>
                                                <ul class="small list-unstyled">
                                                    <li><i class="fas fa-check text-info me-2"></i>Meningkatkan layanan</li>
                                                    <li><i class="fas fa-check text-info me-2"></i>Analisis penggunaan</li>
                                                    <li><i class="fas fa-check text-info me-2"></i>Keamanan dan pencegahan fraud</li>
                                                    <li><i class="fas fa-check text-info me-2"></i>Personalisasi konten</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-5">
                                <h4 class="text-success border-bottom pb-2">3. Perlindungan Data</h4>
                                <div class="alert alert-success border-0 shadow-sm">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-lock fa-2x text-success me-3"></i>
                                        <div>
                                            <h6 class="alert-heading mb-1">Komitmen Keamanan</h6>
                                            <p class="mb-0">
                                                Kami menggunakan enkripsi SSL, akses terbatas, dan monitoring keamanan 24/7 
                                                untuk melindungi data Anda dengan standar enterprise.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-5">
                                <h4 class="text-success border-bottom pb-2">4. Hak-Hak Anda</h4>
                                <div class="row text-center">
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3">
                                            <i class="fas fa-eye fa-3x text-success mb-3"></i>
                                            <h6>Hak Akses</h6>
                                            <small class="text-muted">Melihat data yang kami simpan tentang Anda</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3">
                                            <i class="fas fa-edit fa-3x text-success mb-3"></i>
                                            <h6>Hak Koreksi</h6>
                                            <small class="text-muted">Memperbaiki data yang tidak akurat</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="p-3">
                                            <i class="fas fa-trash fa-3x text-success mb-3"></i>
                                            <h6>Hak Hapus</h6>
                                            <small class="text-muted">Meminta penghapusan data personal</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info border-0 shadow-sm">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-envelope fa-2x text-info me-3"></i>
                                    <div>
                                        <h6 class="alert-heading mb-1">Hubungi Kami</h6>
                                        <p class="mb-0">
                                            Untuk pertanyaan tentang kebijakan privasi atau menggunakan hak-hak Anda, 
                                            silakan kirim email ke: 
                                            <a href="mailto:privacy@aplikasisaya.com" class="alert-link">
                                                <i class="fas fa-paper-plane me-1"></i>privacy@aplikasisaya.com
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Navigation Links -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <a href="{{ route('syarat-ketentuan') }}" class="btn btn-outline-success w-100">
                                        <i class="fas fa-arrow-left me-2"></i>Syarat & Ketentuan
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('pelajari-lebih-lanjut') }}" class="btn btn-outline-success w-100">
                                        Pelajari Lebih Lanjut<i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-center">
        <div class="container">
            <p class="mb-0">
                &copy; {{ date('Y') }} Aplikasi Saya. Semua hak cipta dilindungi.
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>