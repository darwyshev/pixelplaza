<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelajari Lebih Lanjut - Aplikasi Saya</title>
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
        .feature-icon {
            font-size: 3rem;
            opacity: 0.8;
        }
        .accordion-button:not(.collapsed) {
            background-color: #e3f2fd;
            border-color: #2196f3;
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
                        <div class="card-header bg-info text-white">
                            <h2 class="card-title mb-0">
                                <i class="fas fa-graduation-cap me-2"></i>
                                Pelajari Lebih Lanjut
                            </h2>
                        </div>
                        <div class="card-body p-4">
                            <p class="lead text-center mb-5 text-muted">
                                <i class="fas fa-lightbulb me-2"></i>
                                Temukan informasi lengkap tentang layanan kami dan cara memaksimalkan penggunaannya
                            </p>

                            <!-- Tentang Aplikasi -->
                            <div class="mb-5">
                                <h4 class="text-info border-bottom pb-2 mb-4">
                                    <i class="fas fa-info-circle me-2"></i>Tentang Aplikasi
                                </h4>
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <p class="text-justify">
                                            Aplikasi ini dirancang untuk memberikan pengalaman terbaik bagi pengguna dalam mengelola 
                                            kebutuhan digital mereka. Dengan teknologi Laravel yang handal, kami menyediakan platform 
                                            yang aman, cepat, dan mudah digunakan.
                                        </p>
                                        <p class="text-justify">
                                            Tim kami terdiri dari developer berpengalaman yang berkomitmen untuk terus mengembangkan 
                                            fitur-fitur inovatif sesuai dengan kebutuhan pengguna modern.
                                        </p>
                                        <div class="d-flex flex-wrap gap-2 mt-3">
                                            <span class="badge bg-info"><i class="fas fa-code me-1"></i>Laravel</span>
                                            <span class="badge bg-success"><i class="fas fa-database me-1"></i>MySQL</span>
                                            <span class="badge bg-warning"><i class="fab fa-js-square me-1"></i>JavaScript</span>
                                            <span class="badge bg-danger"><i class="fab fa-bootstrap me-1"></i>Bootstrap</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-center">
                                        <div class="card bg-light border-0">
                                            <div class="card-body">
                                                <i class="fas fa-rocket feature-icon text-info mb-3"></i>
                                                <h5>Teknologi Terdepan</h5>
                                                <small class="text-muted">Pengalaman optimal dengan stack modern</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fitur Utama -->
                            <div class="mb-5">
                                <h4 class="text-info border-bottom pb-2 mb-4">
                                    <i class="fas fa-star me-2"></i>Fitur Utama
                                </h4>
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100 border-info border-2">
                                            <div class="card-body text-center">
                                                <i class="fas fa-shield-alt feature-icon text-info mb-3"></i>
                                                <h5 class="card-title">Keamanan Tinggi</h5>
                                                <p class="card-text">
                                                    Sistem enkripsi end-to-end dan autentikasi multi-faktor untuk melindungi data Anda.
                                                </p>
                                                <div class="mt-3">
                                                    <span class="badge bg-info">SSL</span>
                                                    <span class="badge bg-info">2FA</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100 border-info border-2">
                                            <div class="card-body text-center">
                                                <i class="fas fa-mobile-alt feature-icon text-info mb-3"></i>
                                                <h5 class="card-title">Responsive Design</h5>
                                                <p class="card-text">
                                                    Interface yang optimal di semua perangkat, dari desktop hingga smartphone.
                                                </p>
                                                <div class="mt-3">
                                                    <span class="badge bg-info">Mobile</span>
                                                    <span class="badge bg-info">Tablet</span>
                                                    <span class="badge bg-info">Desktop</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100 border-info border-2">
                                            <div class="card-body text-center">
                                                <i class="fas fa-bolt feature-icon text-info mb-3"></i>
                                                <h5 class="card-title">Performa Cepat</h5>
                                                <p class="card-text">
                                                    Optimasi database dan caching untuk memastikan loading yang super cepat.
                                                </p>
                                                <div class="mt-3">
                                                    <span class="badge bg-info">Redis</span>
                                                    <span class="badge bg-info">CDN</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100 border-info border-2">
                                            <div class="card-body text-center">
                                                <i class="fas fa-headset feature-icon text-info mb-3"></i>
                                                <h5 class="card-title">Dukungan 24/7</h5>
                                                <p class="card-text">
                                                    Tim support kami siap membantu Anda kapan saja melalui berbagai channel.
                                                </p>
                                                <div class="mt-3">
                                                    <span class="badge bg-info">Email</span>
                                                    <span class="badge bg-info">Chat</span>
                                                    <span class="badge bg-info">Phone</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tutorial & Panduan -->
                            <div class="mb-5">
                                <h4 class="text-info border-bottom pb-2 mb-4">
                                    <i class="fas fa-book-open me-2"></i>Tutorial & Panduan
                                </h4>
                                <div class="accordion" id="tutorialAccordion">
                                    <div class="accordion-item border-info">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true">
                                                <i class="fas fa-play-circle me-2 text-info"></i>
                                                <strong>Memulai dengan Aplikasi</strong>
                                            </button>
                                        </h2>
                                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#tutorialAccordion">
                                            <div class="accordion-body">
                                                <div class="row">
                                                    <div class="col-md-8">
                                                        <ol class="list-group list-group-numbered">
                                                            <li class="list-group-item border-0">
                                                                <strong>Registrasi Akun</strong><br>
                                                                <small class="text-muted">Daftarkan akun dengan email yang valid</small>
                                                            </li>
                                                            <li class="list-group-item border-0">
                                                                <strong>Verifikasi Email</strong><br>
                                                                <small class="text-muted">Klik link verifikasi yang dikirimkan</small>
                                                            </li>
                                                            <li class="list-group-item border-0">
                                                                <strong>Lengkapi Profil</strong><br>
                                                                <small class="text-muted">Isi informasi yang diperlukan</small>
                                                            </li>
                                                            <li class="list-group-item border-0">
                                                                <strong>Mulai Eksplorasi</strong><br>
                                                                <small class="text-muted">Jelajahi fitur yang tersedia</small>
                                                            </li>
                                                        </ol>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="alert alert-info border-0">
                                                            <i class="fas fa-clock me-2"></i>
                                                            <strong>Estimasi Waktu:</strong><br>
                                                            <span class="text-muted">5-10 menit</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="accordion-item border-info">
                                        <h2 class="accordion-header" id="headingTwo">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                                <i class="fas fa-cogs me-2 text-info"></i>
                                                <strong>Konfigurasi Lanjutan</strong>
                                            </button>
                                        </h2>
                                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#tutorialAccordion">
                                            <div class="accordion-body">
                                                <p>Pelajari cara mengoptimalkan penggunaan aplikasi:</p>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <ul class="list-group list-group-flush">
                                                            <li class="list-group-item border-0 px-0">
                                                                <i class="fas fa-bell text-warning me-2"></i>
                                                                Pengaturan notifikasi dan preferensi
                                                            </li>
                                                            <li class="list-group-item border-0 px-0">
                                                                <i class="fas fa-plug text-success me-2"></i>
                                                                Integrasi dengan aplikasi eksternal
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <ul class="list-group list-group-flush">
                                                            <li class="list-group-item border-0 px-0">
                                                                <i class="fas fa-cloud text-primary me-2"></i>
                                                                Backup dan sinkronisasi data
                                                            </li>
                                                            <li class="list-group-item border-0 px-0">
                                                                <i class="fas fa-lock text-danger me-2"></i>
                                                                Keamanan akun dan privacy settings
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="accordion-item border-info">
                                        <h2 class="accordion-header" id="headingThree">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                                <i class="fas fa-question-circle me-2 text-info"></i>
                                                <strong>FAQ - Pertanyaan Umum</strong>
                                            </button>
                                        </h2>
                                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#tutorialAccordion">
                                            <div class="accordion-body">
                                                <div class="mb-3 p-3 border-start border-info border-4">
                                                    <strong class="text-info">Q: Bagaimana cara mengubah password?</strong><br>
                                                    <span class="text-muted">A: Masuk ke Pengaturan → Keamanan → Ubah Password</span>
                                                </div>
                                                <div class="mb-3 p-3 border-start border-info border-4">
                                                    <strong class="text-info">Q: Bisakah data di-export?</strong><br>
                                                    <span class="text-muted">A: Ya, Anda dapat export data dalam format CSV atau PDF di menu Export Data</span>
                                                </div>
                                                <div class="mb-3 p-3 border-start border-info border-4">
                                                    <strong class="text-info">Q: Apakah ada batasan storage?</strong><br>
                                                    <span class="text-muted">A: Akun gratis mendapat 5GB, premium unlimited storage</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kontak & Dukungan -->
                            <div class="mb-4">
                                <h4 class="text-info border-bottom pb-2 mb-4">
                                    <i class="fas fa-phone-alt me-2"></i>Kontak & Dukungan
                                </h4>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="card bg-light border-info h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-envelope fa-3x text-info mb-3"></i>
                                                <h5>Email Support</h5>
                                                <p class="mb-2">
                                                    <a href="mailto:support@aplikasisaya.com" class="text-decoration-none">
                                                        support@aplikasisaya.com
                                                    </a>
                                                </p>
                                                <small class="badge bg-success">Response dalam 2-4 jam</small>
                                            </div>
                                        </div>
                                    </div>
                                   
                                </div>
                            </div>

                            <!-- Navigation Links -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <a href="{{ route('syarat-ketentuan') }}" class="btn btn-outline-info w-100">
                                        <i class="fas fa-arrow-left me-2"></i>Syarat & Ketentuan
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