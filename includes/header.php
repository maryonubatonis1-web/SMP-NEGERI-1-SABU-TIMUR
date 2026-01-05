<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SMP N1 Sabu Timur — Pendidikan berkualitas, kurikulum merdeka, prestasi, dan program unggulan di Nusa Tenggara Timur.">
    <meta name="keywords" content="SMP, Sabu Timur, Pendidikan, Kurikulum Merdeka, Sekolah, NTT">
    <meta name="author" content="SMP N1 Sabu Timur">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>SMP N1 Sabu Timur</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- GLightbox -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.2.0/css/glightbox.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <style>
        :root {
            --accent: #667eea;
            --accent-2: #764ba2;
            --glass: rgba(255,255,255,0.06);
        }

        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', 'Arial', sans-serif;
            background: linear-gradient(180deg,#f8f9fa 0%, #f0f4ff 100%);
            overflow-x: hidden;
            color: #222;
        }

        .navbar {
            background-color: rgba(52, 58, 64, 0.85);
            backdrop-filter: blur(8px);
        }

        .hero {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-2) 100%);
            color: white;
            padding: 140px 0 100px 0;
            position: relative;
            overflow: hidden;
        }

        .hero .container { position: relative; z-index: 2; }
        .hero::after {
            content: '';
            position: absolute;
            inset: -20% -10% -10% -10%;
            background: radial-gradient(ellipse at center, rgba(255,255,255,0.08), transparent 40%);
            transform: rotate(15deg);
            z-index:1;
        }

        .hero h1 {
            font-size: 3.2rem;
            letter-spacing: -1px;
            font-weight:700;
            text-shadow: 0 6px 30px rgba(0,0,0,0.2);
        }

        .hero p { font-size: 1.15rem; opacity: .95; }

        .card {
            transition: all 0.35s cubic-bezier(.2,.9,.2,1);
            box-shadow: 0 8px 20px rgba(27,39,74,0.06);
            border-radius: 12px;
            cursor: default;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 18px 40px rgba(39,52,102,0.12);
        }

        .card-click { cursor: pointer; }
        .card-click:focus { outline: 3px solid rgba(102,126,234,0.3); }

        .glass {
            background: rgba(255,255,255,0.6);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
        }

        .achievement-counter {
            font-size: 2.25rem;
            font-weight: 800;
            color: #0b5ed7;
        }

        .gallery-thumb {
            border-radius: 8px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.08);
            transition: transform .2s ease;
        }

        .gallery-thumb:hover { transform: translateY(-6px) scale(1.02); }

        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 2000;
            display: none;
        }

        @media (max-width: 768px){
            .hero { padding: 100px 0 60px; }
            .hero h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand animate__animated animate__bounce" href="index.php">
                <img src="logosmp.png" alt="Logo SMP N1 Sabu Timur" class="site-logo me-2" onerror="this.onerror=null;this.src='https://via.placeholder.com/64?text=Logo';" style="height: 40px;">
                <span class="brand-text">SMP N1 Sabu Timur</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="news.php">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="gallery.php">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="staff.php">Staf & Guru</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Kontak</a></li>
                    <?php if (is_logged_in()): ?>
                        <?php if (is_admin()): ?>
                            <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin Panel</a></li>
                        <?php elseif (is_teacher()): ?>
                            <li class="nav-item"><a class="nav-link" href="teacher/dashboard.php">Dashboard Guru</a></li>
                        <?php elseif (is_student()): ?>
                            <li class="nav-item"><a class="nav-link" href="student/dashboard.php">Dashboard Siswa</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="btn btn-outline-light ms-3" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="btn btn-light ms-2" href="register.php">Daftar</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid" style="padding-top: 80px;">
