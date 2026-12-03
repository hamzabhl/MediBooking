<?php
include_once __DIR__ . '/../../racine.php';
include_once RACINE . '/services/RdvService.php';
include_once RACINE . '/services/PatientService.php';
include_once RACINE . '/classes/Rdv.php';
include_once RACINE . '/classes/Medecin.php';
include_once RACINE . '/classes/Patient.php';
include_once RACINE . '/classes/User.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../../controller/auth_guard.php';
requirePatientRole();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    header('Location: login');
    exit();
}

if (!isset($baseUrl)) {
    $projectFolder = 'medibooking_production';
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $baseUrl = $protocol . $host . ($projectFolder ? '/' . trim($projectFolder, '/') : '');
}

$user = $_SESSION['user'];
$rd = new RdvService();
$rdvs = $rd->getRdvByPatientId($user->getId());

$ps = new PatientService();
$stats = $ps->stats($user->getId());

$initials = strtoupper(
    mb_substr(trim($user->getPrenom()), 0, 1) .
    mb_substr(trim($user->getNom()), 0, 1)
);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Espace Patient — MediBooking</title>
    <link rel="icon" type="image/png" href="<?= $baseUrl ?>/img/stethoscope(1).png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5.3, Bootstrap Icons & DataTables -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        :root {
            --navy-sidebar: #0B192C;
            --navy-elevated: #132C4E;
            --medical-blue: #0F62FE;
            --medical-blue-hover: #0353E9;
            --medical-blue-soft: #EDF5FF;
            --canvas-bg: #EBF1F8;
            --surface-white: #FFFFFF;
            --surface-muted: #F8FAFC;
            --ink-primary: #0F172A;
            --ink-secondary: #475569;
            --ink-muted: #64748B;
            --border-hairline: #D8E2EE;
            --emerald-bg: #ECFDF5;
            --emerald-text: #059669;
            --emerald-border: #A7F3D0;
            --rose-bg: #FFF1F2;
            --rose-text: #E11D48;
            --rose-border: #FECDD3;
            --radius-card: 18px;
            --radius-control: 11px;
            --shadow-card: 0 2px 6px rgba(15, 23, 42, 0.04), 0 12px 28px rgba(15, 23, 42, 0.05);
            --shadow-float: 0 16px 36px rgba(11, 25, 44, 0.13);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            background-color: var(--canvas-bg);
            color: var(--ink-primary);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }

        /* Full-bleed Dashboard Shell */
        .dashboard-shell {
            display: flex;
            height: 100vh;
            width: 100%;
            overflow: hidden;
            background-color: var(--canvas-bg);
        }

        main.dashboard-main {
            flex: 1;
            min-width: 0;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            background-color: var(--canvas-bg);
            padding: 2rem 2.25rem 3rem;
        }

        .dashboard-container {
            width: 100%;
            max-width: 1120px;
            margin: 0 auto;
        }

        /* Prevent initial flash of default section before JS syncs */
        main[data-section-ready="false"] .content-section {
            display: none !important;
        }

        .content-section {
            display: none;
            width: 100%;
        }

        .content-section.active {
            display: block;
            animation: sectionReveal 0.18s ease-out;
        }

        @keyframes sectionReveal {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Midnight Navy Sidebar */
        .sidebar-wrapper {
            width: 256px;
            flex-shrink: 0;
            height: 100vh;
            overflow-y: auto;
            background-color: var(--navy-sidebar);
            color: #F8FAFC;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            padding: 1.5rem 0;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.18rem;
            color: #FFFFFF;
            text-decoration: none;
            letter-spacing: -0.02em;
        }

        .brand-mark:hover {
            color: #FFFFFF;
        }

        .brand-icon-box {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--medical-blue), #38BDF8);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(15, 98, 254, 0.35);
        }

        .sidebar-divider {
            border-color: rgba(255, 255, 255, 0.08);
            margin: 1rem 1.1rem;
        }

        .nav-group-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #64748B;
            padding: 0 1.25rem;
            margin-bottom: 0.45rem;
        }

        .sidebar .nav-link.sub {
            color: #CBD5E1;
            border-radius: var(--radius-control);
            padding: 0.68rem 1rem;
            margin: 0.18rem 0.85rem;
            font-size: 0.91rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.16s ease;
        }

        .sidebar .nav-link.sub i {
            font-size: 1.05rem;
            color: #94A3B8;
            transition: color 0.16s ease;
        }

        .sidebar .nav-link.sub:hover {
            background-color: rgba(255, 255, 255, 0.07);
            color: #FFFFFF;
        }

        .sidebar .nav-link.sub:hover i {
            color: #FFFFFF;
        }

        .sidebar .nav-link.sub.active {
            background-color: var(--medical-blue);
            color: #FFFFFF;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(15, 98, 254, 0.38);
        }

        .sidebar .nav-link.sub.active i {
            color: #FFFFFF;
        }

        .sidebar .nav-link.sub.logout-link {
            color: #FDA4AF;
        }

        .sidebar .nav-link.sub.logout-link i {
            color: #FB7185;
        }

        .sidebar .nav-link.sub.logout-link:hover {
            background-color: rgba(244, 63, 94, 0.14);
            color: #FFE4E6;
        }

        /* Hero Banner & Aligned Floating Search Bar */
        .hero-banner {
            width: 100%;
            background: linear-gradient(135deg, var(--navy-sidebar) 0%, var(--navy-elevated) 60%, #0F4C81 100%);
            border-radius: var(--radius-card);
            padding: 2.35rem 2.25rem 4rem;
            color: #FFFFFF;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-card);
        }

        .hero-banner::after {
            content: "";
            position: absolute;
            top: -40%;
            right: -8%;
            width: 360px;
            height: 360px;
            background: radial-gradient(circle, rgba(15, 98, 254, 0.35) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #E0F2FE;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            margin-bottom: 0.9rem;
        }

        /* Nested inside hero width so left/right edges never stick out */
        .floating-search-wrapper {
            margin: -2.25rem 1.75rem 2rem;
            position: relative;
            z-index: 20;
        }

        .floating-search-bar {
            background: var(--surface-white);
            border: 1px solid var(--border-hairline);
            border-radius: 15px;
            padding: 0.55rem;
            box-shadow: var(--shadow-float);
            position: relative;
        }

        .search-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) 1px minmax(180px, 0.85fr) auto;
            align-items: center;
            gap: 0.25rem;
        }

        .search-field {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.25rem 0.75rem;
            min-width: 0;
        }

        .search-field i {
            color: var(--ink-muted);
            font-size: 1rem;
            flex-shrink: 0;
        }

        .search-field input {
            border: none;
            outline: none;
            background: transparent;
            width: 100%;
            min-width: 0;
            font-size: 0.94rem;
            color: var(--ink-primary);
            padding: 0.45rem 0;
        }

        .search-field input::placeholder {
            color: #94A3B8;
        }

        .search-sep {
            width: 1px;
            height: 28px;
            background-color: var(--border-hairline);
        }

        #autocompleteList {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            right: 0;
            z-index: 1050;
            max-height: 250px;
            overflow-y: auto;
            border-radius: 13px;
            border: 1px solid var(--border-hairline);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.12);
        }

        /* Layered White Surface Cards */
        .surface-card {
            width: 100%;
            background: var(--surface-white);
            border: 1px solid var(--border-hairline);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-card);
        }

        .surface-header {
            padding: 1.35rem 1.75rem;
            border-bottom: 1px solid var(--border-hairline);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.85rem;
        }

        .surface-body {
            padding: 1.75rem;
        }

        /* KPI Metric Cards & Segmented Pill Control */
        .period-pills {
            background: var(--surface-muted);
            border: 1px solid var(--border-hairline);
            border-radius: 11px;
            padding: 4px;
            display: inline-flex;
            gap: 4px;
        }

        .period-pills .btn-period {
            border: none;
            background: transparent;
            color: var(--ink-secondary);
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.4rem 0.95rem;
            border-radius: 8px;
            transition: all 0.15s ease;
        }

        .period-pills .btn-period:hover {
            color: var(--ink-primary);
        }

        .period-pills .btn-period.active {
            background: var(--medical-blue);
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(15, 98, 254, 0.28);
        }

        .kpi-card {
            background: var(--surface-muted);
            border: 1px solid var(--border-hairline);
            border-radius: 15px;
            padding: 1.4rem 1.5rem;
            height: 100%;
            position: relative;
            overflow: hidden;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
        }

        .kpi-card:hover {
            background: var(--surface-white);
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        }

        .kpi-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .kpi-card.kpi-total::before {
            background: var(--medical-blue);
        }

        .kpi-card.kpi-confirmed::before {
            background: #10B981;
        }

        .kpi-card.kpi-cancelled::before {
            background: #F43F5E;
        }

        .kpi-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        .kpi-total .kpi-icon {
            background: var(--medical-blue-soft);
            color: var(--medical-blue);
        }

        .kpi-confirmed .kpi-icon {
            background: var(--emerald-bg);
            color: var(--emerald-text);
        }

        .kpi-cancelled .kpi-icon {
            background: var(--rose-bg);
            color: var(--rose-text);
        }

        .kpi-label {
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--ink-muted);
        }

        .kpi-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1.15;
            color: var(--ink-primary);
            margin: 0.4rem 0 0.3rem;
        }

        .kpi-sub {
            font-size: 0.83rem;
            color: var(--ink-secondary);
        }

        /* Semantic Status Pills */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.34rem 0.8rem;
            border-radius: 999px;
        }

        .status-pill::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .status-pill.status-reserved {
            background: var(--emerald-bg);
            color: var(--emerald-text);
            border: 1px solid var(--emerald-border);
        }

        .status-pill.status-reserved::before {
            background: var(--emerald-text);
        }

        .status-pill.status-cancelled {
            background: var(--rose-bg);
            color: var(--rose-text);
            border: 1px solid var(--rose-border);
        }

        .status-pill.status-cancelled::before {
            background: var(--rose-text);
        }

        .status-pill.status-unknown {
            background: var(--surface-muted);
            color: var(--ink-secondary);
            border: 1px solid var(--border-hairline);
        }

        .status-pill.status-unknown::before {
            background: var(--ink-muted);
        }

        /* DataTable & Table Styling */
        #rdvTable thead th {
            background-color: var(--surface-muted);
            color: var(--ink-muted);
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 1px solid var(--border-hairline);
            padding: 0.85rem 1rem;
        }

        #rdvTable tbody td {
            padding: 0.95rem 1rem;
            border-bottom: 1px solid var(--border-hairline);
            color: var(--ink-primary);
            font-size: 0.92rem;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border-radius: 9px;
            border: 1px solid #CBD5E1;
            padding: 0.35rem 0.65rem;
        }

        .page-item.active .page-link {
            background-color: var(--medical-blue);
            border-color: var(--medical-blue);
        }

        /* Primary Controls & Forms */
        .btn-medical {
            background-color: var(--medical-blue);
            border-color: var(--medical-blue);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: var(--radius-control);
            padding: 0.65rem 1.4rem;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .btn-medical:hover {
            background-color: var(--medical-blue-hover);
            border-color: var(--medical-blue-hover);
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(15, 98, 254, 0.25);
        }

        .form-control {
            border-radius: var(--radius-control);
            border-color: #CBD5E1;
            padding: 0.62rem 0.9rem;
            font-size: 0.94rem;
        }

        .form-control:focus {
            border-color: var(--medical-blue);
            box-shadow: 0 0 0 3.5px rgba(15, 98, 254, 0.12);
        }

        .form-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--ink-secondary);
            margin-bottom: 0.4rem;
        }

        /* Profile Summary Card */
        .avatar-monogram {
            width: 56px;
            height: 56px;
            border-radius: 15px;
            background: linear-gradient(135deg, var(--navy-sidebar), var(--medical-blue));
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .info-tile {
            background: var(--surface-muted);
            border: 1px solid var(--border-hairline);
            border-radius: 12px;
            padding: 0.95rem 1.1rem;
        }

        .info-tile-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--ink-muted);
        }

        .info-tile-value {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--ink-primary);
            margin-top: 0.2rem;
            word-break: break-word;
        }

        /* Availability Split Picker */
        .dispos-container {
            display: flex;
            height: 360px;
            background-color: var(--surface-white);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border-hairline);
        }

        .days-list {
            width: 28%;
            max-width: 220px;
            height: 100%;
            background: var(--surface-muted);
            padding: 10px;
            border-right: 1px solid var(--border-hairline);
            overflow-y: auto;
        }

        .days-list .list-group-item {
            border-radius: 9px !important;
            border: none;
            margin-bottom: 6px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .days-list .list-group-item.active {
            background-color: var(--medical-blue);
            color: #FFFFFF;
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
        }

        /* Mobile Offcanvas Sidebar */
        #sidebarOverlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(11, 25, 44, 0.55);
            backdrop-filter: blur(2px);
            z-index: 1035;
        }

        #sidebarOverlay.active {
            display: block;
        }

        @media (max-width: 991.98px) {
            .search-grid {
                grid-template-columns: 1fr;
                gap: 0.35rem;
            }

            .search-sep {
                width: 100%;
                height: 1px;
            }

            .search-grid .btn-medical {
                width: 100%;
            }
        }

        @media (max-width: 767.98px) {
            .sidebar-wrapper {
                position: fixed;
                left: -280px;
                width: 270px;
                z-index: 1040;
                transition: left 0.22s ease;
            }

            .sidebar-wrapper.active {
                left: 0;
            }

            main.dashboard-main {
                padding: 1.15rem 1rem 2rem;
            }

            .hero-banner {
                padding: 1.75rem 1.35rem 3.25rem;
            }

            .floating-search-wrapper {
                margin: -2rem 0.75rem 1.5rem;
            }

            .dispos-container {
                height: 400px;
            }

            .days-list {
                width: 42%;
            }

            .times-list {
                width: 58%;
            }
        }
    </style>
</head>

<body>
    <div id="sidebarOverlay"></div>

    <div class="dashboard-shell">
        <!-- Midnight Navy Sidebar -->
        <nav id="sidebarWrapper" class="sidebar sidebar-wrapper">
            <div class="d-flex align-items-center justify-content-between px-3 mb-2">
                <a class="brand-mark" href="<?= $baseUrl ?>/">
                    <span class="brand-icon-box">
                        <img src="<?= $baseUrl ?>/img/stethoscope(1).png" alt="MediBooking"
                            style="width: 20px; height: 20px; filter: brightness(0) invert(1);">
                    </span>
                    <span>MediBooking</span>
                </a>
                <button id="closeSidebarBtn" class="btn btn-sm btn-outline-light border-0 d-md-none"
                    style="display: none;" aria-label="Fermer le menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <hr class="sidebar-divider">

            <div class="mb-2">
                <div class="nav-group-label">Rendez-vous</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link sub" href="#accueil" data-section="accueil"
                            onclick="showSection('accueil', event)">
                            <i class="bi bi-grid-1x2"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sub" href="#rendezvous" data-section="rendezvous"
                            onclick="showSection('rendezvous', event)">
                            <i class="bi bi-calendar2-check"></i> Mes Rendez-vous
                        </a>
                    </li>
                </ul>
            </div>

            <hr class="sidebar-divider">

            <div class="mb-2">
                <div class="nav-group-label">Profil</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link sub" href="#editInfos" data-section="editInfos"
                            onclick="showSection('editInfos', event)">
                            <i class="bi bi-person-lines-fill"></i> Modifier mes infos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sub" href="#changePassword" data-section="changePassword"
                            onclick="showSection('changePassword', event)">
                            <i class="bi bi-shield-lock"></i> Mot de passe
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mt-auto">
                <hr class="sidebar-divider">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="<?= $baseUrl ?>/logout" id="logoutBtn" class="nav-link sub logout-link">
                            <i class="bi bi-box-arrow-right"></i> Se déconnecter
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="dashboard-main" data-section-ready="false">
            <script>
                // Synchronously activate saved section before sections paint to eliminate #accueil flash
                (function () {
                    const allowed = ['accueil', 'rendezvous', 'editInfos', 'changePassword'];
                    const hash = window.location.hash ? window.location.hash.replace(/^#/, '') : '';
                    const saved =
                        sessionStorage.getItem('medibooking_active_section') ||
                        localStorage.getItem('medibooking_active_section') ||
                        localStorage.getItem('lastViewedSection') ||
                        localStorage.getItem('activeSection');
                    const chosen = allowed.includes(hash) ? hash : (allowed.includes(saved) ? saved : 'accueil');

                    document.querySelectorAll('.content-section').forEach(el => el.classList.remove('active'));
                    const target = document.getElementById(chosen);
                    if (target) target.classList.add('active');

                    document.querySelectorAll('.nav-link.sub[data-section]').forEach(link => {
                        link.classList.toggle('active', link.getAttribute('data-section') === chosen);
                    });

                    document.currentScript.parentElement.setAttribute('data-section-ready', 'true');
                })();
            </script>

            <div class="dashboard-container">
                <!-- Mobile Header Bar -->
                <div class="d-flex d-md-none align-items-center justify-content-between mb-3">
                    <button id="openSidebarBtn" class="btn btn-medical btn-sm">
                        <i class="bi bi-list me-1"></i> Menu
                    </button>
                    <span class="fw-bold small text-secondary">Espace Patient</span>
                </div>

                <!-- ===================== ACCUEIL SECTION ===================== -->
                <div id="accueil" class="content-section">
                    <div class="hero-banner">
                        <div class="hero-pill">
                            <i class="bi bi-heart-pulse"></i> Espace Patient MediBooking
                        </div>
                        <h2 class="fw-bold mb-2" style="letter-spacing: -0.02em;">
                            Bonjour, <?= htmlspecialchars($user->getPrenom()) ?>
                        </h2>
                        <p class="mb-0 text-white-50" style="max-width: 580px;">
                            Recherchez un médecin par nom ou spécialité, consultez les créneaux disponibles et gérez vos
                            consultations.
                        </p>
                    </div>

                    <!-- Floating Search Bar (nested symmetrically inside hero width) -->
                    <div class="floating-search-wrapper">
                        <div class="floating-search-bar">
                            <div class="search-grid">
                                <div class="search-field">
                                    <i class="bi bi-search"></i>
                                    <input type="text" id="searchInput" placeholder="Nom du médecin ou spécialité..."
                                        onkeyup="autocompleteDoctors()" autocomplete="off">
                                </div>

                                <div class="search-sep"></div>

                                <div class="search-field">
                                    <i class="bi bi-geo-alt"></i>
                                    <input type="text" id="cityInput" placeholder="Ville (ex: Marrakech)"
                                        autocomplete="off">
                                </div>

                                <button class="btn btn-medical" type="button" onclick="searchDoctors()">
                                    Rechercher
                                </button>
                            </div>
                            <div id="autocompleteList" class="list-group"></div>
                        </div>
                    </div>

                    <!-- Dynamic Search Results -->
                    <div id="searchResults" class="mb-4"></div>

                    <!-- KPI Metric Cards -->
                    <div class="surface-card">
                        <div class="surface-header">
                            <div>
                                <h5 class="mb-0 fw-bold">Aperçu de vos Rendez-vous</h5>
                                <small class="text-secondary">Suivi de vos consultations par période</small>
                            </div>
                            <div class="period-pills" role="group" aria-label="Filtrer les statistiques">
                                <button type="button" class="btn-period active" data-period="day"
                                    onclick="setStatsPeriod('day', this)">Jour</button>
                                <button type="button" class="btn-period" data-period="week"
                                    onclick="setStatsPeriod('week', this)">Semaine</button>
                                <button type="button" class="btn-period" data-period="month"
                                    onclick="setStatsPeriod('month', this)">Mois</button>
                                <button type="button" class="btn-period" data-period="year"
                                    onclick="setStatsPeriod('year', this)">Année</button>
                            </div>
                        </div>
                        <div class="surface-body">
                            <?php if (empty($stats)): ?>
                                <p class="text-secondary text-center mb-0">Aucune donnée statistique disponible.</p>
                            <?php else: ?>
                                <div class="row g-3" id="statsRectangles">
                                    <div class="col-md-4">
                                        <div class="kpi-card kpi-total">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <span class="kpi-label">Total RDVs</span>
                                                <span class="kpi-icon"><i class="bi bi-calendar2-week"></i></span>
                                            </div>
                                            <div class="kpi-value" id="statTotal">0</div>
                                            <div class="kpi-sub" id="statPeriodLabel">Jour</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="kpi-card kpi-confirmed">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <span class="kpi-label">Confirmés</span>
                                                <span class="kpi-icon"><i class="bi bi-check2-circle"></i></span>
                                            </div>
                                            <div class="kpi-value" id="statConfirmes">0</div>
                                            <div class="kpi-sub">Rendez-vous validés</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="kpi-card kpi-cancelled">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <span class="kpi-label">Annulés</span>
                                                <span class="kpi-icon"><i class="bi bi-x-circle"></i></span>
                                            </div>
                                            <div class="kpi-value" id="statAnnules">0</div>
                                            <div class="kpi-sub">Rendez-vous annulés</div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- ===================== MES RENDEZ-VOUS SECTION ===================== -->
                <div id="rendezvous" class="content-section">
                    <div class="surface-card">
                        <div class="surface-header">
                            <div>
                                <h4 class="mb-0 fw-bold" style="letter-spacing: -0.015em;">Mes Rendez-vous</h4>
                                <small class="text-secondary">Historique complet et gestion de vos réservations</small>
                            </div>
                            <span class="badge rounded-pill px-3 py-2"
                                style="background: var(--medical-blue-soft); color: var(--medical-blue); font-weight: 600;">
                                <?= count($rdvs) ?> rendez-vous
                            </span>
                        </div>
                        <div class="surface-body">
                            <?php if (empty($rdvs)): ?>
                                <div class="text-center py-4">
                                    <p class="text-secondary mb-3">Vous n'avez aucun rendez-vous pour le moment.</p>
                                    <button type="button" class="btn btn-medical" onclick="showSection('accueil')">
                                        <i class="bi bi-search me-1"></i> Trouver un médecin
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table id="rdvTable" class="table table-hover align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th data-sortable="true">Date</th>
                                                <th data-sortable="true">Heure</th>
                                                <th data-sortable="true">Médecin</th>
                                                <th data-sortable="true">État</th>
                                                <th data-sortable="false">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($rdvs as $rdv): ?>
                                                <tr>
                                                    <td class="fw-semibold"><?= htmlspecialchars($rdv['date']) ?></td>
                                                    <td>
                                                        <span class="badge bg-light text-dark border fw-medium px-2 py-1">
                                                            <?= (new DateTime($rdv['heureRdv']))->format('H:i') ?>
                                                        </span>
                                                    </td>
                                                    <td class="fw-medium">Dr.
                                                        <?= htmlspecialchars($rdv['medecin_nom'] . ' ' . $rdv['medecin_prenom']) ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        switch ($rdv['etat']) {
                                                            case 'valide':
                                                                echo '<span class="status-pill status-reserved">Réservé</span>';
                                                                break;
                                                            case 'annule':
                                                                echo '<span class="status-pill status-cancelled">Annulé</span>';
                                                                break;
                                                            default:
                                                                echo '<span class="status-pill status-unknown">Inconnu</span>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($rdv['etat'] === 'valide'): ?>
                                                            <form method="post" action="<?= $baseUrl ?>/update-rdv"
                                                                class="d-inline">
                                                                <input type="hidden" name="rdv_id"
                                                                    value="<?= htmlspecialchars($rdv['id']) ?>">
                                                                <input type="hidden" name="action" value="annule">
                                                                <input type="hidden" name="current_section" value="rendezvous">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-outline-danger rounded-3"
                                                                    onclick="confirmRdvUpdate(this)">
                                                                    <i class="bi bi-x-circle me-1"></i> Annuler
                                                                </button>
                                                            </form>

                                                            <a href="<?= $baseUrl ?>/download-rdv?id=<?= htmlspecialchars($rdv['id']) ?>"
                                                                target="_blank"
                                                                class="btn btn-sm btn-outline-secondary rounded-3 ms-1">
                                                                <i class="bi bi-file-earmark-pdf me-1"></i> PDF
                                                            </a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- ===================== EDIT INFOS SECTION ===================== -->
                <div id="editInfos" class="content-section">
                    <div style="max-width: 780px; margin: 0 auto;">
                        <div class="surface-card mb-4">
                            <div class="surface-header">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-monogram"><?= htmlspecialchars($initials) ?></div>
                                    <div>
                                        <h5 class="mb-0 fw-bold">
                                            <?= htmlspecialchars($user->getPrenom() . ' ' . $user->getNom()) ?>
                                        </h5>
                                        <small class="text-secondary">Compte Patient Vérifié</small>
                                    </div>
                                </div>
                            </div>
                            <div class="surface-body">
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <div class="info-tile">
                                            <div class="info-tile-label">Nom</div>
                                            <div class="info-tile-value"><?= htmlspecialchars($user->getNom()) ?></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="info-tile">
                                            <div class="info-tile-label">Prénom</div>
                                            <div class="info-tile-value"><?= htmlspecialchars($user->getPrenom()) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="info-tile">
                                            <div class="info-tile-label">Email</div>
                                            <div class="info-tile-value"><?= htmlspecialchars($user->getEmail()) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="info-tile">
                                            <div class="info-tile-label">Téléphone</div>
                                            <div class="info-tile-value"><?= htmlspecialchars($user->getTelephone()) ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="surface-card">
                            <div class="surface-header">
                                <div>
                                    <h5 class="mb-0 fw-bold">Modifier mes informations</h5>
                                    <small class="text-secondary">Mettez à jour vos coordonnées personnelles</small>
                                </div>
                            </div>
                            <div class="surface-body">
                                <form id="profileForm" method="post" action="<?= $baseUrl ?>/update-patient">
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label for="nom" class="form-label">Nom</label>
                                            <input type="text" class="form-control" id="nom" name="nom"
                                                value="<?= htmlspecialchars($user->getNom()) ?>" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="prenom" class="form-label">Prénom</label>
                                            <input type="text" class="form-control" id="prenom" name="prenom"
                                                value="<?= htmlspecialchars($user->getPrenom()) ?>" required>
                                        </div>
                                    </div>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" name="email"
                                                value="<?= htmlspecialchars($user->getEmail()) ?>" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="telephone" class="form-label">Téléphone</label>
                                            <input type="text" class="form-control" id="telephone" name="telephone"
                                                value="<?= htmlspecialchars($user->getTelephone()) ?>" required>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-medical" onclick="confirmFormSubmit('profileForm', {
                                        title: 'Confirmer la mise à jour ?',
                                        text: 'Vos informations personnelles vont être mises à jour.'
                                    })">
                                        <i class="bi bi-check2 me-1"></i> Enregistrer les modifications
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===================== CHANGE PASSWORD SECTION ===================== -->
                <div id="changePassword" class="content-section">
                    <div class="surface-card" style="max-width: 780px; margin: 0 auto;">
                        <div class="surface-header">
                            <div>
                                <h5 class="mb-0 fw-bold">Sécurité & Mot de passe</h5>
                                <small class="text-secondary">Choisissez un mot de passe robuste pour protéger votre
                                    compte</small>
                            </div>
                        </div>
                        <div class="surface-body">
                            <form id="passwordForm" method="post" action="<?= $baseUrl ?>/update-password">
                                <div class="mb-3">
                                    <label for="currentPassword" class="form-label">Mot de passe actuel</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="currentPassword"
                                            name="currentPassword" required>
                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="togglePasswordVisibility('currentPassword', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    <a href="<?= $baseUrl ?>/password-forgotten"
                                        class="d-inline-block mt-1 text-decoration-none small fw-semibold"
                                        style="color: var(--medical-blue);">
                                        Mot de passe oublié ?
                                    </a>
                                </div>
                                <div class="mb-3">
                                    <label for="newPassword" class="form-label">Nouveau mot de passe</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="newPassword" name="newPassword"
                                            required>
                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="togglePasswordVisibility('newPassword', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="confirmNewPassword" class="form-label">Confirmer le nouveau mot de
                                        passe</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="confirmNewPassword"
                                            name="confirmNewPassword" required>
                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="togglePasswordVisibility('confirmNewPassword', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-medical" onclick="confirmFormSubmit('passwordForm', {
                                    title: 'Changer le mot de passe ?',
                                    text: 'Votre mot de passe sera mis à jour.'
                                })">
                                    <i class="bi bi-shield-check me-1"></i> Mettre à jour le mot de passe
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const logoutBtn = document.getElementById("logoutBtn");
            if (logoutBtn) {
                logoutBtn.addEventListener("click", (e) => {
                    e.preventDefault();
                    localStorage.clear();
                    sessionStorage.clear();
                    window.location.href = "<?= $baseUrl ?>/logout";
                });
            }
        });
    </script>

    <?php
    include_once RACINE . '/views/js/script.php';
    ?>
</body>

</html>