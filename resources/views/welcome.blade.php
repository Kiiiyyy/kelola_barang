<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Barang - Landing Page</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2eafc 100%);
            min-height: 100vh;
        }
        .navbar {
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .hero-section {
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('https://images.unsplash.com/photo-1515165562835-cf7747f1e8c5?auto=format&fit=crop&w=1200&q=80') center center/cover no-repeat;
            position: relative;
        }
        .hero-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255,255,255,0.85);
        }
        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 600px;
            margin: auto;
        }
        .hero-title {
            font-size: 2.8rem;
            font-weight: 700;
            color: #2d3748;
        }
        .hero-desc {
            font-size: 1.2rem;
            color: #4a5568;
            margin-bottom: 32px;
        }
        .features {
            margin-top: 60px;
        }
        .feature-icon {
            font-size: 2.5rem;
            color: #2563eb;
            margin-bottom: 16px;
        }
        .footer {
            background: #fff;
            padding: 32px 0;
            margin-top: 60px;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.04);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">KelolaBarang</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-primary text-white px-4 ms-2" href="#">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <section class="hero-section position-relative">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title mb-3">Kelola Barang Perusahaan Anda dengan Mudah & Modern</h1>
            <p class="hero-desc">Solusi profesional untuk manajemen inventaris barang perusahaan. Desain cozy, simpel, dan modern untuk pengalaman flawless dalam pengelolaan barang.</p>
            <a href="{{ route('barangs.index') }}" class="btn btn-primary btn-lg px-5">Mulai Sekarang</a>
        </div>
    </section>
    <section class="features">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="feature-icon mb-2"><i class="bi bi-box-seam"></i></div>
                    <h5 class="fw-bold">Manajemen Inventaris</h5>
                    <p>Kelola stok barang secara real-time dengan dashboard yang intuitif dan mudah digunakan.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon mb-2"><i class="bi bi-bar-chart-line"></i></div>
                    <h5 class="fw-bold">Laporan & Analitik</h5>
                    <p>Dapatkan insight bisnis melalui laporan otomatis dan analitik yang detail.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon mb-2"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold">Keamanan Data</h5>
                    <p>Data barang Anda aman dengan sistem keamanan berstandar perusahaan modern.</p>
                </div>
            </div>
        </div>
    </section>
    <footer class="footer text-center">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} KelolaBarang. All rights reserved.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>