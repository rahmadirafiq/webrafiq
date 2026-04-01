<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cerita Lebaranku - [Nama Kamu]</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Menggunakan warna gradasi dari referensi kamu */
        body {
            background: linear-gradient(135deg, #a7d8db 0%, #d0e8e9 100%);
            font-family: 'Poppins', sans-serif; /* Font modern */
            color: #2c3e50;
        }

        /* Navbar Style ala Referensi */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(5px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .navbar-brand {
            font-weight: 700;
            color: #1a7f83 !important;
        }
        .nav-link {
            color: #555 !important;
            font-weight: 500;
            margin-left: 15px;
        }
        .nav-link.active {
            color: #1a7f83 !important;
            font-weight: 700;
        }

        /* Container Utama dengan kelengkungan ala referensi */
        .main-wrapper {
            background-color: white;
            border-radius: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 30px;
            margin-bottom: 30px;
            overflow: hidden; /* Biar radiusnya rapi */
            padding: 40px;
        }

        /* Hero Section ala Referensi (Masjid Kiri, Teks Kanan) */
        .hero-section {
            padding: 40px 0;
            display: flex;
            align-items: center;
        }
        .hero-graphics {
            text-align: center;
        }
        .hero-graphics img {
            max-width: 100%;
            height: auto;
            /* Kamu bisa ganti ini dengan ilustrasi masjid biru kalau punya */
        }
        .hero-text h1 {
            color: #1a7f83;
            font-weight: 700;
            font-size: 2.8rem;
        }
        .btn-learn-more {
            background-color: #1a7f83;
            color: white;
            border-radius: 20px;
            padding: 10px 25px;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-learn-more:hover {
            background-color: #136366;
            color: white;
        }

        /* Card Content Style */
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .card-custom:hover {
            transform: translateY(-5px);
        }
        .card-title-custom {
            color: #1a7f83;
            font-weight: 600;
        }

        /* Sidebar Style */
        .sidebar-box {
            background-color: #f8fbfb;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .sidebar-title {
            color: #1a7f83;
            font-weight: 600;
            margin-bottom: 15px;
            border-bottom: 2px solid #a7d8db;
            padding-bottom: 5px;
        }

        /* Footer Style ala Referensi */
        .footer-custom {
            background-color: white;
            padding: 20px 0;
            border-top: 1px solid #eee;
        }
        .social-icons a {
            color: #1a7f83;
            margin: 0 10px;
            font-size: 1.2rem;
            transition: 0.3s;
        }
        .social-icons a:hover {
            color: #136366;
            transform: scale(1.1);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-moon me-2"></i>LebaranStory
            </a>
            <button class="navbar-expand-lg" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link active" href="#">HOME</a></li>
                    <li class="nav-item"><a class="nav-link" href="#cerita">CERITA</a></li>
                    <li class="nav-item"><a class="nav-link" href="#galeri">GALERI</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">KONTAK</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-wrapper">

        <div class="row hero-section">
            <div class="col-md-6 hero-graphics">
                <img src="https://cdni.iconscout.com/illustration/premium/thumb/ramadan-kareem-greeting-with-mosque-5168434-4323677.png" alt="Ilustrasi Masjid">
            </div>
            <div class="col-md-6 hero-text text-center text-md-start">
                <h1>Selamat Hari Raya<br>Idul Fitri 1447 H</h1>
                <p class="lead text-muted my-4">
                    Kumpulan cerita hangat, foto ceria, dan momen tak terlupakan bersama keluarga di hari kemenangan.
                </p>
                <a href="#cerita" class="btn btn-learn-more">BACA CERITA</a>
            </div>
        </div>

        <hr class="my-5" style="border-color: #a7d8db;">

        <div class="row">
            
            <div class="col-md-8">
                
                <div id="cerita" class="mb-5">
                    <h2 class="card-title-custom mb-4"><i class="fas fa-book-open me-2"></i>Momen Terindah Tahun Ini</h2>
                    <div class="card card-custom p-4">
                        <h4>Sungkeman dan Maaf-maafan</h4>
                        <p>Tulis cerita detailmu di sini bi. Contoh: "Suasana pagi hari raya selalu haru. Setelah sholat Ied, kami sekeluarga berkumpul di ruang tamu untuk sungkeman. Air mata haru dan senyum bahagia campur aduk saat meminta maaf pada Ayah dan Ibu..."</p>
                    </div>
                </div>

                <div id="galeri" class="mb-5">
                    <h2 class="card-title-custom mb-4"><i class="fas fa-camera me-2"></i>Galeri Kemenangan</h2>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card card-custom">
                                <img src="https://images.unsplash.com/photo-1621217730922-37eb87a151b7?q=80&w=600&auto=format&fit=crop" class="card-img-top rounded-top-4" alt="Foto Keluarga">
                                <div class="card-body">
                                    <p class="card-text text-muted">Foto keluarga besar setelah sholat Ied.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card card-custom">
                                <img src="https://images.unsplash.com/photo-1620589139198-5a4847e7ebaa?q=80&w=600&auto=format&fit=crop" class="card-img-top rounded-top-4" alt="Ketupat">
                                <div class="card-body">
                                    <p class="card-text text-muted">Menu wajib: Ketupat dan Opor ayam Ibu.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card card-custom p-3">
                                <h5 class="card-title-custom">Cuplikan Kemeriahan (Video)</h5>
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="YouTube video" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-md-4">
                
                <div class="sidebar-box sticky-top" style="top: 80px;">
                    <h5 class="sidebar-title"><i class="fas fa-tags me-2"></i>Topik Populer</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-light text-success border border-success rounded-pill p-2">#Mudik2026</span>
                        <span class="badge bg-light text-success border border-success rounded-pill p-2">#KetupatMamak</span>
                        <span class="badge bg-light text-success border border-success rounded-pill p-2">#SungkemanHaru</span>
                        <span class="badge bg-light text-success border border-success rounded-pill p-2">#Silaturahmi</span>
                    </div>
                </div>

                <div class="sidebar-box">
                    <h5 class="sidebar-title"><i class="fas fa-archive me-2"></i>Arsip Cerita</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none text-muted">• Lebaran 1446 H</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">• Lebaran 1445 H</a></li>
                        <li><a href="#" class="text-decoration-none text-muted">• Ramadhan Vibes</a></li>
                    </ul>
                </div>

            </div>
        </div>

    </div> <footer class="footer-custom text-center">
        <div class="container">
            <div class="social-icons mb-3">
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>
            <p class="text-muted mb-0">&copy; 2026 | Dibuat dengan Laravel oleh [Nama Kamu] untuk Tugas Kampus.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>