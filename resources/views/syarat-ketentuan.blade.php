<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - Aplikasi Saya</title>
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
                        <div class="card-header bg-primary text-white">
                            <h2 class="card-title mb-0">
                                <i class="fas fa-file-contract me-2"></i>
                                Syarat & Ketentuan
                            </h2>
                        </div>
                        <div class="card-body p-4">
                            <p class="text-muted mb-4">
                                <small><i class="fas fa-calendar me-1"></i>Terakhir diperbarui: {{ date('d F Y') }}</small>
                            </p>

                            <div class="mb-4">
                                <h4 class="text-primary border-bottom pb-2">1. Penerimaan Ketentuan</h4>
                                <p class="text-justify">
                                    Dengan mengakses dan menggunakan layanan ini, Anda setuju untuk terikat oleh syarat dan ketentuan yang berlaku. 
                                    Jika Anda tidak setuju dengan ketentuan ini, mohon untuk tidak menggunakan layanan kami.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h4 class="text-primary border-bottom pb-2">2. Penggunaan Layanan</h4>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 px-0">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Anda bertanggung jawab atas semua aktivitas yang terjadi dalam akun Anda
                                    </li>
                                    <li class="list-group-item border-0 px-0">
                                        <i class="fas fa-times-circle text-danger me-2"></i>
                                        Dilarang menggunakan layanan untuk tujuan ilegal atau melanggar hukum
                                    </li>
                                    <li class="list-group-item border-0 px-0">
                                        <i class="fas fa-shield-alt text-warning me-2"></i>
                                        Anda tidak boleh mengganggu atau merusak keamanan sistem
                                    </li>
                                    <li class="list-group-item border-0 px-0">
                                        <i class="fas fa-copyright text-info me-2"></i>
                                        Konten yang Anda unggah harus sesuai dengan norma dan tidak melanggar hak cipta
                                    </li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h4 class="text-primary border-bottom pb-2">3. Privasi dan Data</h4>
                                <p class="text-justify">
                                    Kami menghormati privasi Anda dan berkomitmen untuk melindungi data personal Anda. 
                                    Informasi lebih lanjut dapat dilihat dalam 
                                    <a href="{{ route('kebijakan-privasi') }}" class="text-decoration-none fw-bold">
                                        <i class="fas fa-external-link-alt me-1"></i>Kebijakan Privasi
                                    </a> kami.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h4 class="text-primary border-bottom pb-2">4. Pembatasan Tanggung Jawab</h4>
                                <p class="text-justify">
                                    Layanan ini disediakan "sebagaimana adanya" tanpa jaminan apapun. Kami tidak bertanggung jawab 
                                    atas kerugian langsung atau tidak langsung yang mungkin timbul dari penggunaan layanan ini.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h4 class="text-primary border-bottom pb-2">5. Perubahan Ketentuan</h4>
                                <p class="text-justify">
                                    Kami berhak untuk mengubah syarat dan ketentuan ini sewaktu-waktu. Perubahan akan 
                                    diberitahukan melalui website ini dan akan berlaku setelah dipublikasikan.
                                </p>
                            </div>

                            <div class="alert alert-info border-0 shadow-sm">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-info-circle fa-2x text-info me-3"></i>
                                    <div>
                                        <h6 class="alert-heading mb-1">Informasi Kontak</h6>
                                        <p class="mb-0">
                                            Jika Anda memiliki pertanyaan mengenai syarat dan ketentuan ini, 
                                            silakan hubungi kami melalui email: 
                                            <a href="mailto:info@aplikasisaya.com" class="alert-link">
                                                <i class="fas fa-envelope me-1"></i>info@aplikasisaya.com
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Navigation Links -->
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <a href="{{ route('kebijakan-privasi') }}" class="btn btn-outline-primary w-100">
                                        <i class="fas fa-arrow-left me-2"></i>Kebijakan Privasi
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="{{ route('pelajari-lebih-lanjut') }}" class="btn btn-outline-primary w-100">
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