<!-- Include Poppins Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Navbar Component -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <!-- Home Button -->
       <a class="btn btn-outline-light btn-sm me-3 home-btn" href="{{ url()->previous() }}" title="Kembali ke Halaman Sebelumnya">
    <i class="fas fa-home me-1"></i>
    <span class="d-none d-md-inline">Kembali</span>
    </a>

        
        <!-- Brand -->
        <a class="navbar-brand fw-bold brand-text" href="{{ url('/') }}">
            <i class="fas fa-cube me-2 brand-icon"></i>
            <span class="brand-name">Pixel Plaza</span>
        </a>
        
        <!-- Toggle Button for Mobile -->
        <button class="navbar-toggler border-0 custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
        
        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- Syarat & Ketentuan -->
                <li class="nav-item">
                    <a class="nav-link custom-nav-link {{ Request::is('syarat-ketentuan') ? 'active' : '' }}" 
                       href="{{ route('syarat-ketentuan') }}">
                        <i class="fas fa-file-contract me-2"></i>
                        <span>Syarat & Ketentuan</span>
                        <div class="nav-underline"></div>
                    </a>
                </li>
                
                <!-- Kebijakan Privasi -->
                <li class="nav-item">
                    <a class="nav-link custom-nav-link {{ Request::is('kebijakan-privasi') ? 'active' : '' }}" 
                       href="{{ route('kebijakan-privasi') }}">
                        <i class="fas fa-shield-alt me-2"></i>
                        <span>Kebijakan Privasi</span>
                        <div class="nav-underline"></div>
                    </a>
                </li>
                
                <!-- Pelajari Lebih Lanjut -->
                <li class="nav-item">
                    <a class="nav-link custom-nav-link {{ Request::is('pelajari-lebih-lanjut') ? 'active' : '' }}" 
                       href="{{ route('pelajari-lebih-lanjut') }}">
                        <i class="fas fa-graduation-cap me-2"></i>
                        <span>Pelajari Lebih Lanjut</span>
                        <div class="nav-underline"></div>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Apply Poppins Font Globally */
    * {
        font-family: 'Poppins', sans-serif !important;
    }
    
    /* Navbar Styling */
    .navbar {
        padding: 1rem 0;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }
    
    .navbar::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        transition: left 0.5s ease;
    }
    
    .navbar:hover::before {
        left: 100%;
    }
    
    /* Home Button Styling */
    .home-btn {
        border: 2px solid rgba(255,255,255,0.3);
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        color: white;
        font-weight: 500;
        border-radius: 25px;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }
    
    .home-btn:hover {
        background: rgba(255,255,255,0.2);
        border-color: rgba(255,255,255,0.5);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        color: white;
    }
    
    /* Brand Styling */
    .brand-text {
        color: white;
        text-decoration: none;
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: -0.5px;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .brand-icon {
        background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: pulse 2s infinite;
    }
    
    .brand-name {
        background: linear-gradient(45deg, #ffffff, #e0e0e0);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .brand-text:hover {
        transform: scale(1.05);
        text-shadow: 0 0 20px rgba(255,255,255,0.5);
    }
    
    .brand-text:hover .brand-name {
        background: linear-gradient(45deg, #ffffff, #f0f0f0);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    /* Custom Toggler */
    .custom-toggler {
        padding: 0.25rem 0.5rem;
        border: none;
        background: rgba(255,255,255,0.1);
        border-radius: 8px;
        width: 40px;
        height: 35px;
        position: relative;
        transition: all 0.3s ease;
    }
    
    .custom-toggler span {
        display: block;
        width: 20px;
        height: 2px;
        background: white;
        margin: 4px auto;
        border-radius: 1px;
        transition: all 0.3s ease;
    }
    
    .custom-toggler:hover {
        background: rgba(255,255,255,0.2);
        transform: scale(1.1);
    }
    
    /* Navigation Links */
    .custom-nav-link {
        padding: 0.75rem 1.25rem !important;
        border-radius: 12px;
        margin: 0 0.25rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        color: rgba(255,255,255,0.9) !important;
        font-weight: 500;
        position: relative;
        overflow: hidden;
        text-decoration: none;
    }
    
    .custom-nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        transition: left 0.5s ease;
    }
    
    .custom-nav-link:hover::before {
        left: 100%;
    }
    
    .custom-nav-link i {
        transition: all 0.3s ease;
    }
    
    .custom-nav-link:hover {
        background: rgba(255,255,255,0.15);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        color: white !important;
    }
    
    .custom-nav-link:hover i {
        transform: scale(1.2);
        color: #ff6b6b;
    }
    
    .nav-underline {
        position: absolute;
        bottom: 5px;
        left: 50%;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #ff6b6b, #4ecdc4);
        border-radius: 1px;
        transform: translateX(-50%);
        transition: width 0.3s ease;
    }
    
    .custom-nav-link:hover .nav-underline {
        width: 80%;
    }
    
    .custom-nav-link.active {
        background: rgba(255,255,255,0.2);
        color: white !important;
        font-weight: 600;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    
    .custom-nav-link.active .nav-underline {
        width: 90%;
        background: linear-gradient(90deg, #4ecdc4, #44a08d);
    }
    
    .custom-nav-link.active i {
        color: #4ecdc4;
        transform: scale(1.1);
    }
    
    /* Animations */
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .navbar {
            padding: 0.75rem 0;
        }
        
        .brand-text {
            font-size: 1.3rem;
        }
        
        .custom-nav-link {
            padding: 0.6rem 1rem !important;
            margin: 0.2rem 0;
            border-radius: 8px;
        }
        
        .navbar-collapse {
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 1rem;
            margin-top: 1rem;
            backdrop-filter: blur(10px);
        }
    }
    
    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
    
    /* Loading animation */
    .navbar-nav {
        animation: slideInDown 0.8s ease-out;
    }
    
    @keyframes slideInDown {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
</style>