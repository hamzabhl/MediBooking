<?php

include_once __DIR__ . '/../racine.php';
include_once RACINE . '/services/MedecinService.php';
include_once RACINE . '/services/SpecialiteService.php';

if (!isset($baseUrl)) {
    $projectFolder = 'medibooking_production';
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $baseUrl = $protocol . $host . ($projectFolder ? '/' . trim($projectFolder, '/') : '');
}

$ms = new MedecinService();
$specialties = $ms->findSpecialties();
$cities = $ms->findCities();

session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>MediBooking — Accueil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="<?= $baseUrl ?>/img/stethoscope(1).png">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy-950: #0B192C;
            --navy-900: #11243E;
            --navy-800: #1A365D;
            --medical-blue: #0F62FE;
            --medical-blue-hover: #0353E9;
            --medical-blue-soft: #EDF5FF;
            --canvas-bg: #EBF1F8;
            --surface-white: #FFFFFF;
            --surface-muted: #F8FAFC;
            --border-hairline: #D8E2EE;
            --ink-primary: #0F172A;
            --ink-secondary: #475569;
            --ink-muted: #64748B;
            --emerald-600: #059669;
            --emerald-50: #ECFDF5;
            --radius-card: 18px;
            --radius-control: 11px;
            --shadow-card: 0 2px 6px rgba(15, 23, 42, 0.04), 0 12px 28px rgba(15, 23, 42, 0.05);
            --shadow-float: 0 20px 45px rgba(5, 14, 28, 0.32);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            overflow-x: hidden;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--canvas-bg);
            color: var(--ink-primary);
            -webkit-font-smoothing: antialiased;
            margin: 0;
            scroll-behavior: smooth;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .navbar-brand {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -0.02em;
        }

        /* Navbar */
        .navbar {
            background-color: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-hairline);
            padding: 0.85rem 0;
            z-index: 1030;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.32rem;
            color: var(--navy-950) !important;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
        }

        .brand-icon-wrap {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--medical-blue-soft);
            border: 1px solid rgba(15, 98, 254, 0.18);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .brand-icon-wrap img {
            width: 22px;
            height: 22px;
        }

        .nav-link {
            color: var(--ink-secondary) !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.5rem 1rem !important;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: var(--medical-blue) !important;
            background-color: var(--medical-blue-soft);
        }

        .btn-nav-signup {
            background-color: var(--medical-blue);
            color: #FFFFFF !important;
            font-weight: 600;
            font-size: 0.92rem;
            padding: 0.55rem 1.25rem;
            border-radius: 10px;
            border: none;
            box-shadow: 0 4px 12px rgba(15, 98, 254, 0.22);
            transition: all 0.2s ease;
        }

        .btn-nav-signup:hover {
            background-color: var(--medical-blue-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 98, 254, 0.3);
        }

        /* Hero & Unified Search Section */
        .hero-search-wrapper {
            background: radial-gradient(circle at 85% 20%, rgba(15, 98, 254, 0.28) 0%, transparent 45%),
                linear-gradient(135deg, var(--navy-950) 0%, var(--navy-900) 55%, var(--navy-800) 100%);
            color: #FFFFFF;
            padding: 4.5rem 0 5rem;
            position: relative;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #93C5FD;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.4rem 0.9rem;
            border-radius: 999px;
            margin-bottom: 1.25rem;
        }

        .hero-search-wrapper h1 {
            font-size: clamp(2rem, 3.6vw, 2.95rem);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 1rem;
            color: #FFFFFF;
        }

        .hero-subtitle {
            color: #CBD5E1;
            font-size: 1.06rem;
            line-height: 1.6;
            max-width: 550px;
            margin-bottom: 2rem;
        }

        /* Floating Search Bar (class matches views/js/script.php selectors) */
        .floating-search-bar {
            background: var(--surface-white);
            border-radius: 16px;
            padding: 0.55rem;
            box-shadow: var(--shadow-float);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 20;
        }

        .search-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) 1px minmax(170px, 0.8fr) auto;
            align-items: center;
            gap: 0.3rem;
        }

        .search-field {
            display: flex;
            align-items: center;
            padding: 0 0.85rem;
            gap: 0.65rem;
            min-width: 0;
        }

        .search-field i {
            color: var(--medical-blue);
            font-size: 1.08rem;
            flex-shrink: 0;
        }

        .search-field input {
            border: none;
            box-shadow: none !important;
            padding: 0.7rem 0;
            font-size: 0.95rem;
            color: var(--ink-primary);
            background: transparent;
            width: 100%;
            min-width: 0;
        }

        .search-field input::placeholder {
            color: var(--ink-muted);
        }

        .search-divider {
            width: 1px;
            height: 28px;
            background-color: var(--border-hairline);
        }

        .search-btn {
            height: 48px;
            padding: 0 1.55rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            background-color: var(--medical-blue);
            color: #FFFFFF;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .search-btn:hover {
            background-color: var(--medical-blue-hover);
            color: #FFFFFF;
        }

        #autocompleteList {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            z-index: 2050;
            max-height: 280px;
            overflow-y: auto;
            background: var(--surface-white);
            border-radius: 14px;
            border: 1px solid var(--border-hairline);
            box-shadow: 0 24px 48px rgba(11, 25, 44, 0.22);
            text-align: left;
            color: var(--ink-primary);
        }

        #autocompleteList:empty {
            display: none;
        }

        #autocompleteList .list-group-item {
            border-color: #F1F5F9;
            padding: 0.75rem 1rem;
            cursor: pointer;
        }

        #autocompleteList .list-group-item:hover {
            background-color: var(--medical-blue-soft);
        }

        .hero-trust-row {
            display: flex;
            flex-wrap: wrap;
            gap: 1.25rem;
            margin-top: 1.5rem;
            font-size: 0.88rem;
            color: #CBD5E1;
        }

        .hero-trust-item {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .hero-trust-item i {
            color: #34D399;
            font-size: 1rem;
        }

        .hero-visual-card {
            position: relative;
            border-radius: 22px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.35);
        }

        .hero-visual-card img {
            border-radius: 16px;
            width: 100%;
            max-height: 410px;
            object-fit: cover;
        }

        /* =========================================================
           Search Results — Styled to match searchDoctors() markup
           ========================================================= */
        .search-results-section {
            padding-top: 2.5rem;
        }

        .search-results-section:has(#searchResults:empty) {
            display: none;
        }

        #searchResults {
            background: transparent;
            border: none;
            box-shadow: none;
            padding: 0;
            color: var(--ink-primary);
        }

        #searchResults:empty {
            display: none;
        }

        .surface-card {
            width: 100%;
            background-color: var(--surface-white);
            border: 1px solid var(--border-hairline);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }

        #searchResults .surface-card:hover {
            transform: translateY(-3px);
            border-color: #B6CCEA;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }

        #searchResults .card-body {
            padding: 1.75rem 1.5rem !important;
        }

        #searchResults .card-body .bi-person-circle {
            display: inline-block;
            font-size: 2.5rem !important;
            color: var(--medical-blue);
            line-height: 1;
        }

        #searchResults .card-body h5.fw-bold {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--ink-primary);
            letter-spacing: -0.015em;
        }

        #searchResults .card-body .badge.rounded-pill {
            background-color: var(--medical-blue-soft) !important;
            color: var(--medical-blue) !important;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.34rem 0.9rem !important;
            border: 1px solid rgba(15, 98, 254, 0.12);
        }

        #searchResults .card-body p.small.text-secondary {
            color: var(--ink-muted) !important;
            font-size: 0.86rem;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        #searchResults .card-body p.small.text-secondary i {
            color: var(--ink-muted);
        }

        #searchResults .card-body p.fw-bold[style*="ink-primary"] {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--ink-primary) !important;
            margin-top: 0.35rem;
        }

        .btn-medical {
            background-color: var(--medical-blue);
            border: 1px solid var(--medical-blue);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.92rem;
            border-radius: var(--radius-control);
            padding: 0.68rem 1.25rem;
            white-space: nowrap;
            transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
        }

        .btn-medical:hover,
        .btn-medical:focus {
            background-color: var(--medical-blue-hover);
            border-color: var(--medical-blue-hover);
            color: #FFFFFF;
            box-shadow: 0 6px 16px rgba(15, 98, 254, 0.25);
        }

        /* =========================================================
           Availability Split-View Modal (loadDisponibilites)
           ========================================================= */
        .dispos-container {
            display: flex;
            height: 360px;
            background-color: var(--surface-white);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-hairline);
        }

        .days-list {
            width: 30%;
            max-width: 220px;
            height: 100%;
            background: var(--surface-muted);
            padding: 10px;
            border-right: 1px solid var(--border-hairline);
            overflow-y: auto;
            box-sizing: border-box;
        }

        .days-list .list-group-item {
            border-radius: 9px !important;
            border: none;
            margin-bottom: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--ink-primary);
            background-color: var(--surface-white);
            transition: all 0.15s ease;
        }

        .days-list .list-group-item:hover {
            background-color: var(--medical-blue-soft);
            color: var(--medical-blue);
        }

        .days-list .list-group-item.active {
            background-color: var(--medical-blue);
            color: #FFFFFF;
            font-weight: 600;
        }

        .times-list {
            flex: 1;
            height: 100%;
            overflow-y: auto;
            padding: 16px;
            background: var(--surface-white);
            display: flex;
            flex-wrap: wrap;
            align-content: flex-start;
            gap: 10px;
            box-sizing: border-box;
        }

        .times-list button {
            flex: 0 1 auto;
            min-width: 82px;
            border-radius: 9px;
            font-size: 0.88rem;
            font-weight: 600;
            transition: 0.15s ease;
        }

        /* Section Containers */
        .section-block {
            padding: 5rem 0;
        }

        .section-kicker {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--medical-blue);
            background: var(--medical-blue-soft);
            border: 1px solid rgba(15, 98, 254, 0.16);
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            margin-bottom: 0.75rem;
        }

        .section-heading {
            font-size: clamp(1.65rem, 2.6vw, 2.2rem);
            font-weight: 700;
            color: var(--ink-primary);
            margin-bottom: 0.75rem;
        }

        .section-lead {
            color: var(--ink-secondary);
            font-size: 1.02rem;
            max-width: 620px;
            margin: 0 auto 3rem;
        }

        /* Features */
        .feature-box {
            background: var(--surface-white);
            border: 1px solid var(--border-hairline);
            border-radius: var(--radius-card);
            padding: 2rem 1.75rem;
            height: 100%;
            text-align: left;
            box-shadow: var(--shadow-card);
            transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            border-color: #B6CCEA;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 1.25rem;
        }

        .feature-icon.blue {
            background: var(--medical-blue-soft);
            color: var(--medical-blue);
        }

        .feature-icon.emerald {
            background: var(--emerald-50);
            color: var(--emerald-600);
        }

        .feature-icon.navy {
            background: #EEF2F6;
            color: var(--navy-950);
        }

        .feature-box h5 {
            font-weight: 700;
            font-size: 1.15rem;
            margin-bottom: 0.6rem;
        }

        .feature-box p {
            color: var(--ink-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 0;
        }

        /* About */
        .about-surface {
            background: var(--surface-white);
            border: 1px solid var(--border-hairline);
            border-radius: 22px;
            padding: 2.5rem;
            box-shadow: var(--shadow-card);
        }

        .about-surface img {
            border-radius: 16px;
            width: 100%;
            max-height: 360px;
            object-fit: cover;
        }

        /* Testimonials */
        .testimonial {
            background: var(--surface-white);
            border: 1px solid var(--border-hairline);
            border-radius: var(--radius-card);
            padding: 1.75rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--shadow-card);
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }

        .testimonial:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
        }

        .testimonial-stars {
            color: #F59E0B;
            font-size: 0.95rem;
            margin-bottom: 0.85rem;
        }

        .testimonial-quote {
            color: var(--ink-primary);
            font-size: 0.96rem;
            line-height: 1.65;
            margin-bottom: 1.25rem;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-top: 1rem;
            border-top: 1px solid #F1F5F9;
        }

        .author-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--medical-blue-soft);
            color: var(--medical-blue);
            font-weight: 700;
            font-size: 0.84rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Footer */
        footer {
            background-color: var(--navy-950);
            color: #CBD5E1;
            font-size: 0.92rem;
            padding: 4rem 0 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .footer-title {
            color: #FFFFFF;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .city-badge,
        .specialty-badge {
            cursor: pointer;
            font-size: 0.82rem;
            font-weight: 500;
            border-radius: 999px;
            padding: 0.42rem 0.9rem;
            transition: all 0.2s ease;
            display: inline-block;
            white-space: nowrap;
        }

        .city-badge {
            background: rgba(15, 98, 254, 0.16);
            color: #93C5FD;
            border: 1px solid rgba(147, 197, 253, 0.22);
        }

        .city-badge:hover {
            background: var(--medical-blue);
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .specialty-badge {
            background: rgba(16, 185, 129, 0.15);
            color: #6EE7B7;
            border: 1px solid rgba(110, 231, 183, 0.22);
        }

        .specialty-badge:hover {
            background: var(--emerald-600);
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .footer-link {
            color: #94A3B8;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-link:hover {
            color: #FFFFFF;
        }

        .footer-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: 2.5rem;
            padding-top: 2rem;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: 2rem;
            padding-top: 1.5rem;
            color: #64748B;
            font-size: 0.85rem;
        }

        .footer-accounts {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 0.75rem 1rem;
            padding: 1.25rem 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin: 1.5rem 0;
        }

        .footer-accounts-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .footer-account-buttons {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.55rem;
        }

.btn-footer-account {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.45rem 0.9rem;
    font-size: 0.86rem;
    font-weight: 600;
    color: #FFFFFF;
    background-color: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: var(--radius-control, 11px);
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-footer-account:hover {
    color: #FFFFFF;
    background-color: var(--medical-blue, #0F62FE);
    border-color: var(--medical-blue, #0F62FE);
    transform: translateY(-1px);
}

.btn-footer-admin {
    background-color: rgba(15, 98, 254, 0.18);
    border-color: rgba(15, 98, 254, 0.45);
}

        /* Responsive */
        @media (max-width: 991.98px) {
            .search-grid {
                grid-template-columns: 1fr;
                gap: 0.45rem;
            }

            .search-divider {
                display: none;
            }

            .search-field {
                border-bottom: 1px solid var(--border-hairline);
                padding-bottom: 0.25rem;
            }

            .search-field:last-of-type {
                border-bottom: none;
            }

            .search-btn {
                width: 100%;
            }
        }

        @media (max-width: 767.98px) {
            .hero-search-wrapper {
                padding: 3rem 0 3.5rem;
            }

            .about-surface {
                padding: 1.5rem;
            }

            .dispos-container {
                height: 400px;
            }

            .days-list {
                width: 44%;
                padding: 6px;
            }

            .times-list {
                width: 56%;
                padding: 10px;
            }
        }

        @media (max-width: 575.98px) {
            #searchResults .card-body {
                padding: 1.35rem 1.15rem !important;
            }

            #searchResults .card-body h5.fw-bold {
                font-size: 1.05rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="home">
                <span class="brand-icon-wrap">
                    <img src="<?= $baseUrl ?>/img/stethoscope(1).png" alt="MediBooking">
                </span>
                MediBooking
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#features">Fonctionnalités</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">À propos</a></li>
                    <li class="nav-item"><a class="nav-link" href="login">Connexion</a></li>
                    <li class="nav-item ms-lg-1">
                        <a class="btn btn-nav-signup" href="signup">Créer un compte</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero & Search Section -->
    <section class="hero-search-wrapper">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <div class="hero-eyebrow">
                        <i class="bi bi-shield-check"></i> Plateforme médicale sécurisée
                    </div>
                    <h1>Une meilleure façon de gérer vos rendez-vous médicaux</h1>
                    <p class="hero-subtitle">
                        Trouvez un médecin près de chez vous, consultez ses créneaux en temps réel et réservez en toute
                        simplicité — pour patients, médecins et administrateurs.
                    </p>

                    <!-- Floating Search Bar -->
                    <div class="floating-search-bar">
                        <div class="search-grid">
                            <div class="search-field">
                                <i class="bi bi-search"></i>
                                <input type="text" id="searchInput" class="form-control"
                                    placeholder="Rechercher un Médecin ou une Spécialité..."
                                    onkeyup="autocompleteDoctors()" autocomplete="off">
                            </div>
                            <div class="search-divider"></div>
                            <div class="search-field">
                                <i class="bi bi-geo-alt"></i>
                                <input type="text" id="cityInput" class="form-control" placeholder="Ville"
                                    onkeyup="autocompleteDoctors()" autocomplete="off">
                            </div>
                            <button class="search-btn" type="button" onclick="searchDoctors()">
                                <i class="bi bi-search"></i> Rechercher
                            </button>
                        </div>
                        <div id="autocompleteList" class="list-group"></div>
                    </div>

                    <div class="hero-trust-row">
                        <span class="hero-trust-item"><i class="bi bi-check-circle-fill"></i> Disponibilités en
                            direct</span>
                        <span class="hero-trust-item"><i class="bi bi-check-circle-fill"></i> Confirmation
                            rapide</span>
                        <span class="hero-trust-item"><i class="bi bi-check-circle-fill"></i> Données protégées</span>
                    </div>
                </div>

                <div class="col-lg-5 d-none d-lg-block">
                    <div class="hero-visual-card">
                        <img src="<?= $baseUrl ?>/img/doctor.jpg" alt="Professionnel de santé MediBooking">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Search Results (on clear #EBF1F8 canvas) -->
    <section class="search-results-section">
        <div class="container">
            <div id="searchResults"></div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="section-block">
        <div class="container text-center">
            <span class="section-kicker">Espaces dédiés</span>
            <h2 class="section-heading">Fonctionnalités principales</h2>
            <p class="section-lead">
                Professionnel, sécurisé et simple à utiliser — pensé pour fluidifier le quotidien de chaque acteur.
            </p>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon blue">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <h5>Patients</h5>
                        <p>Réservez facilement vos consultations et accédez à vos dossiers en toute sécurité.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon emerald">
                            <i class="bi bi-heart-pulse"></i>
                        </div>
                        <h5>Médecins</h5>
                        <p>Gérez votre agenda et suivez vos patients grâce à un tableau de bord intelligent.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon navy">
                            <i class="bi bi-shield-lock-fill"></i>
                        </div>
                        <h5>Administrateurs</h5>
                        <p>Contrôlez la plateforme, modérez les comptes et assurez le bon fonctionnement du service.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="pb-5">
        <div class="container">
            <div class="about-surface">
                <div class="row align-items-center g-4">
                    <div class="col-md-6">
                        <img src="<?= $baseUrl ?>/img/doc2.jpg" alt="À propos de MediBooking">
                    </div>
                    <div class="col-md-6 ps-md-4">
                        <span class="section-kicker">Notre mission</span>
                        <h2 class="section-heading mb-3">À propos de MediBooking</h2>
                        <p class="text-secondary mb-4" style="line-height: 1.7;">
                            MediBooking simplifie la relation entre patients et professionnels de santé. Notre mission :
                            rendre les soins plus accessibles et mieux organisés.
                        </p>
                        <a href="signup" class="btn btn-nav-signup px-4 py-2">
                            Créer un compte <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="section-block">
        <div class="container">
            <div class="text-center">
                <span class="section-kicker">Retours d'expérience</span>
                <h2 class="section-heading">Témoignages</h2>
                <p class="section-lead">Découvrez l'avis de nos patients, médecins et administrateurs.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial">
                        <div>
                            <div class="testimonial-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i>
                            </div>
                            <p class="testimonial-quote">"L'application est très intuitive et m'a permis de prendre
                                rendez-vous rapidement."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">IM</div>
                            <div>
                                <div class="fw-semibold small text-dark">Imane</div>
                                <div class="text-muted" style="font-size: 0.8rem;">Patiente</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial">
                        <div>
                            <div class="testimonial-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i>
                            </div>
                            <p class="testimonial-quote">"Gérer mon planning n’a jamais été aussi simple. Tout est
                                centralisé."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">AL</div>
                            <div>
                                <div class="fw-semibold small text-dark">Dr. Ali</div>
                                <div class="text-muted" style="font-size: 0.8rem;">Cardiologue</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial">
                        <div>
                            <div class="testimonial-stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                    class="bi bi-star-fill"></i>
                            </div>
                            <p class="testimonial-quote">"Plateforme sécurisée et fiable, parfaite pour administrer la
                                clinique."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">AM</div>
                            <div>
                                <div class="fw-semibold small text-dark">Amine</div>
                                <div class="text-muted" style="font-size: 0.8rem;">Administrateur</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="footer-title">
                        <i class="bi bi-geo-alt-fill text-primary"></i> Villes disponibles
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($cities as $city): ?>
                            <span class="city-badge"
                                onclick="filterByCity('<?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>')">
                                <?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="footer-title">
                        <i class="bi bi-heart-pulse-fill text-success"></i> Spécialités médicales
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($specialties as $spec): ?>
                            <span class="specialty-badge"
                                onclick="filterBySpecialty('<?= htmlspecialchars($spec, ENT_QUOTES, 'UTF-8') ?>')">
                                <?= htmlspecialchars($spec, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="footer-divider">
                <div class="row g-4 align-items-start">
                    <div class="col-md-4">
                        <div class="footer-title">MediBooking</div>
                        <p class="mb-0" style="color: #94A3B8; max-width: 320px;">
                            Simplifiez la relation patient-médecin. Sécurité, simplicité et efficacité.
                        </p>
                    </div>

                    <div class="col-md-5">
                        <div class="footer-title">Accès aux comptes</div>
                        <div class="footer-account-buttons">
                            <a href="<?= $baseUrl ?>/request-credentials" class="btn-footer-account btn-footer-admin">
                                <i class="bi bi-shield-lock"></i>
                                <span>Admin</span>
                            </a>
                            <a href="<?= $baseUrl ?>/signup" class="btn-footer-account">
                                <i class="bi bi-heart-pulse"></i>
                                <span>Médecin</span>
                            </a>
                            <a href="<?= $baseUrl ?>/signup" class="btn-footer-account">
                                <i class="bi bi-person"></i>
                                <span>Patient</span>
                            </a>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="footer-title">Contact</div>
                        <p class="mb-0">
                            <a href="mailto:hamzabahloul.pro@gmail.com"
                                class="footer-link">hamzabahloul.pro@gmail.com</a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <div>&copy; <?= date('Y') ?> MediBooking. Tous droits réservés.</div>
                <div style="color: #94A3B8; font-size: 0.85rem;">Plateforme de prise de rendez-vous médicaux</div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            ['searchInput', 'cityInput'].forEach(id => {
                const input = document.getElementById(id);
                if (input) {
                    input.addEventListener('keydown', e => {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            if (typeof searchDoctors === 'function') {
                                searchDoctors();
                            }
                        }
                    });
                }
            });
        });
    </script>

    <?php include_once RACINE . '/views/js/script.php'; ?>