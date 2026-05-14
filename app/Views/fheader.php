<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>SDIT Nurul Rahmah Kemayoran - Sekolah Dasar Islam Terpadu Bangkalan</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- SEO Meta Tags -->
    <meta name="description" content="SDIT Nurul Rahmah Kemayoran - Sekolah Dasar Islam Terpadu unggulan di Bangkalan yang membentuk generasi cerdas, berakhlak mulia, dan berbudaya lingkungan">
    <meta name="keywords" content="SDIT Nurul Rahmah, SDIT Kemayoran, Sekolah Islam Bangkalan, SDIT Bangkalan, Sekolah Dasar Islam, Pendidikan Islam">
    <meta name="author" content="SDIT Nurul Rahmah Kemayoran">

    <!-- Open Graph Meta Tags (Facebook, LinkedIn, dll) -->
    <meta property="og:title" content="SDIT Nurul Rahmah Kemayoran - Sekolah Dasar Islam Terpadu">
    <meta property="og:description" content="Sekolah Dasar Islam Terpadu unggulan di Bangkalan yang membentuk generasi cerdas, berakhlak mulia, dan berbudaya lingkungan">
    <meta property="og:image" content="<?= base_url('img/logo-og.jpg') ?>">
    <meta property="og:url" content="https://sdifnurutrahmah.sch.id">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="SDIT Nurul Rahmah Kemayoran">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="SDIT Nurul Rahmah Kemayoran">
    <meta name="twitter:description" content="Sekolah Dasar Islam Terpadu unggulan di Bangkalan">
    <meta name="twitter:image" content="<?= base_url('img/logo-twitter.jpg') ?>">
    <meta name="twitter:site" content="@sditnurulrahmah">

    <!-- Favicon -->
    <link rel="icon" href="<?= base_url('img/icon.ico') ?>" type="image/x-icon">
    <link rel="shortcut icon" href="<?= base_url('img/icon.ico') ?>" type="image/x-icon">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('img/apple-touch-icon.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('img/favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('img/favicon-16x16.png') ?>">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?= base_url('lib/animate/animate.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('lib/owlcarousel/assets/owl.carousel.min.css') ?>" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= base_url('css/bootstrap.min.css') ?>" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="<?= base_url(''); ?>" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <img src="<?= base_url('img/logo3.png'); ?>" alt="Logo SDIT Nurul Rahmah Kemayoran" style="height: 60px; width: auto; margin-right: 10px; border-radius: 10px;">
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="<?= base_url(''); ?>" class="nav-item nav-link">Beranda</a>
                <a href="<?= base_url('about'); ?>" class="nav-item nav-link">Profil</a>
                <a href="<?= base_url('news'); ?>" class="nav-item nav-link">Berita</a>
                <a href="<?= base_url('galery'); ?>" class="nav-item nav-link">Galeri</a>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Lainnya</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="<?= base_url('guru'); ?>" class="dropdown-item">Staff & Guru</a>
                    </div>
                </div>
            </div>
            <a href="" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Daftar Sekarang<i class="fa fa-arrow-right ms-3"></i></a>
        </div>
    </nav>
    <!-- Navbar End -->