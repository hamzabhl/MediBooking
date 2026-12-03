<?php
include_once __DIR__ . '/../../racine.php';
include_once RACINE . '/classes/User.php';
include_once RACINE . '/classes/Medecin.php';
include_once RACINE . '/classes/Patient.php';
include_once RACINE . '/classes/Specialite.php';
include_once RACINE . '/services/MedecinService.php';
include_once RACINE . '/services/PatientService.php';
include_once RACINE . '/services/SpecialiteService.php';

session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header('Location: login');
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($baseUrl)) {
    $projectFolder = 'medibooking_production';
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $baseUrl = $protocol . $host . ($projectFolder ? '/' . trim($projectFolder, '/') : '');
}

$adminUser = $_SESSION['user'];
$adminNom = is_object($adminUser) && method_exists($adminUser, 'getNom') ? (string) $adminUser->getNom() : '';
$adminPrenom = is_object($adminUser) && method_exists($adminUser, 'getPrenom') ? (string) $adminUser->getPrenom() : '';
$adminEmail = is_object($adminUser) && method_exists($adminUser, 'getEmail') ? (string) $adminUser->getEmail() : '';
$adminTel = is_object($adminUser) && method_exists($adminUser, 'getTelephone') ? (string) $adminUser->getTelephone() : '';
$adminSexe = is_object($adminUser) && method_exists($adminUser, 'getSexe') ? (string) $adminUser->getSexe() : '';
$adminDateNaissance = is_object($adminUser) && method_exists($adminUser, 'getDateNaissance') ? (string) $adminUser->getDateNaissance() : '';

$adminFullName = trim($adminPrenom . ' ' . $adminNom) ?: 'Administrateur';
$adminInitials = strtoupper(
    mb_substr(trim($adminPrenom ?: 'A'), 0, 1) .
    mb_substr(trim($adminNom ?: 'D'), 0, 1)
);

$ms = new MedecinService();
$allMedecins = $ms->findAll() ?: [];
$confirmedMedecins = array_values(array_filter($allMedecins, fn($m) => (int) $m->getIsConfirmed() === 1));
$pendingMedecins = array_values(array_filter($allMedecins, fn($m) => (int) $m->getIsConfirmed() === 0));

$ps = new PatientService();
$patients = $ps->findAll() ?: [];

$ss = new SpecialiteService();
$specialites = $ss->findAll() ?: [];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Espace Administration — MediBooking</title>
    <link rel="icon" type="image/png" href="<?= $baseUrl ?>/img/stethoscope(1).png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --orange-sidebar-top: #9A3412;
            --orange-sidebar-bottom: #7C2D12;
            --orange-elevated: #B45309;
            --brand-orange: #EA580C;
            --brand-orange-hover: #C2410C;
            --brand-orange-soft: #FFF7ED;
            --brand-orange-border: #FED7AA;
            --canvas-bg: #F6F2EE;
            --surface-white: #FFFFFF;
            --surface-muted: #FAF8F5;
            --ink-primary: #1C1917;
            --ink-secondary: #57534E;
            --ink-muted: #78716C;
            --border-hairline: #E7E0D8;
            --emerald-bg: #ECFDF5;
            --emerald-text: #059669;
            --emerald-border: #A7F3D0;
            --rose-bg: #FFF1F2;
            --rose-text: #E11D48;
            --rose-border: #FECDD3;
            --radius-card: 18px;
            --radius-control: 11px;
            --shadow-card: 0 2px 6px rgba(28, 25, 23, 0.04), 0 12px 28px rgba(28, 25, 23, 0.05);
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
            height: 100%;
            overflow: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }

        /* Full-bleed App-Shell (locks sidebar, scrolls only main content) */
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
            max-width: 1160px;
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

        /* Burnt Orange Sidebar */
        .sidebar-wrapper {
            width: 256px;
            flex-shrink: 0;
            height: 100vh;
            overflow-y: auto;
            background: linear-gradient(180deg, var(--orange-sidebar-top) 0%, var(--orange-sidebar-bottom) 100%);
            color: #FFF7ED;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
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
            background: linear-gradient(135deg, #F97316, #FBBF24);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(67, 20, 7, 0.35);
        }

        .sidebar-divider {
            border-color: rgba(255, 237, 213, 0.16);
            margin: 1rem 1.1rem;
        }

        .nav-group-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #FDBA74;
            padding: 0 1.25rem;
            margin-bottom: 0.45rem;
        }

        .sidebar .nav-link.sub {
            color: #FFEDD5;
            border-radius: var(--radius-control);
            padding: 0.68rem 1rem;
            margin: 0.18rem 0.85rem;
            font-size: 0.91rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            transition: all 0.16s ease;
        }

        .sidebar .nav-link.sub i {
            font-size: 1.05rem;
            color: #FED7AA;
            transition: color 0.16s ease;
        }

        .sidebar .nav-link.sub:hover {
            background-color: rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
        }

        .sidebar .nav-link.sub:hover i {
            color: #FFFFFF;
        }

        .sidebar .nav-link.sub.active {
            background-color: #FFFFFF;
            color: var(--brand-orange-hover);
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(67, 20, 7, 0.28);
        }

        .sidebar .nav-link.sub.active i {
            color: var(--brand-orange);
        }

        .nav-count-badge {
            margin-left: auto;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.15rem 0.52rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            color: #FFFFFF;
        }

        .sidebar .nav-link.sub.active .nav-count-badge {
            background: var(--brand-orange-soft);
            color: var(--brand-orange-hover);
        }

        .sidebar .nav-link.sub.logout-link {
            color: #FECDD3;
        }

        .sidebar .nav-link.sub.logout-link i {
            color: #FDA4AF;
        }

        .sidebar .nav-link.sub.logout-link:hover {
            background-color: rgba(225, 29, 72, 0.25);
            color: #FFFFFF;
        }

        /* Orange Hero Banner */
        .hero-banner {
            width: 100%;
            background: linear-gradient(135deg, #7C2D12 0%, #C2410C 58%, #EA580C 100%);
            border-radius: var(--radius-card);
            padding: 2.1rem 2.25rem;
            margin-bottom: 1.75rem;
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
            background: radial-gradient(circle, rgba(251, 146, 60, 0.38) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #FFEDD5;
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            margin-bottom: 0.85rem;
        }

        .hero-meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #FFF7ED;
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.35rem 0.85rem;
            border-radius: 10px;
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

        /* Admin Info Tiles & Overview Shortcuts */
        .info-tile {
            background: var(--surface-muted);
            border: 1px solid var(--border-hairline);
            border-radius: 13px;
            padding: 1rem 1.15rem;
            height: 100%;
        }

        .info-tile-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--ink-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .info-tile-value {
            font-size: 0.97rem;
            font-weight: 600;
            color: var(--ink-primary);
            margin-top: 0.3rem;
            word-break: break-word;
        }

        .stat-shortcut-card {
            background: var(--surface-muted);
            border: 1px solid var(--border-hairline);
            border-radius: 15px;
            padding: 1.25rem 1.35rem;
            height: 100%;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease, border-color 0.16s ease;
        }

        .stat-shortcut-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--brand-orange);
        }

        .stat-shortcut-card:hover {
            background: var(--surface-white);
            border-color: var(--brand-orange-border);
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(28, 25, 23, 0.06);
        }

        .stat-shortcut-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: var(--brand-orange-soft);
            color: var(--brand-orange);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }

        /* Section Search Bar */
        .section-search-wrap {
            background: var(--surface-muted);
            border: 1px solid var(--border-hairline);
            border-radius: 14px;
            padding: 0.95rem 1.1rem;
            margin-bottom: 1.4rem;
        }

        .search-input-group {
            position: relative;
            flex: 1;
            min-width: 0;
        }

        .search-input-group .search-leading-icon {
            position: absolute;
            left: 0.95rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ink-muted);
            pointer-events: none;
            font-size: 0.98rem;
        }

        .search-input-group input.form-control {
            padding-left: 2.55rem;
            padding-right: 2.4rem;
            background-color: var(--surface-white);
        }

        .search-clear-btn {
            position: absolute;
            right: 0.6rem;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--ink-muted);
            padding: 0.2rem 0.45rem;
            border-radius: 8px;
            display: none;
            line-height: 1;
        }

        .search-clear-btn:hover {
            background: var(--brand-orange-soft);
            color: var(--brand-orange);
        }

        .search-clear-btn.visible {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .search-feedback-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.65rem;
            font-size: 0.83rem;
            color: var(--ink-secondary);
        }

        /* Directory Entity Cards */
        .entity-card {
            background: var(--surface-muted);
            border: 1px solid var(--border-hairline);
            border-radius: 15px;
            padding: 1.5rem 1.35rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease, border-color 0.16s ease;
        }

        .entity-card:hover {
            background: var(--surface-white);
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(28, 25, 23, 0.06);
        }

        .entity-card.search-match-highlight {
            background: var(--surface-white);
            border: 2px solid var(--brand-orange);
            box-shadow: 0 10px 26px rgba(234, 88, 12, 0.16);
        }

        .avatar-monogram {
            width: 56px;
            height: 56px;
            border-radius: 15px;
            background: linear-gradient(135deg, #9A3412, #F97316);
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.15rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.9rem;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.24);
        }

        .avatar-monogram-inline {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: linear-gradient(135deg, #9A3412, #F97316);
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.24);
        }

        .specialty-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--brand-orange-soft);
            color: var(--brand-orange-hover);
            border: 1px solid var(--brand-orange-border);
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
        }

        .specialty-tile {
            background: var(--surface-muted);
            border: 1px solid var(--border-hairline);
            border-radius: 14px;
            padding: 1.15rem 1.25rem;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            transition: transform 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
        }

        .specialty-tile:hover {
            background: var(--surface-white);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(28, 25, 23, 0.05);
        }

        .specialty-tile-main {
            min-width: 0;
            flex: 1 1 auto;
        }

        .specialty-name {
            min-width: 0;
            font-size: 1rem;
            line-height: 1.35;
            white-space: normal;
            overflow-wrap: break-word;
            word-break: normal;
        }

        .specialty-name.is-long {
            font-size: 0.84rem;
            line-height: 1.25;
        }

        /* Primary Orange Controls & Forms */
        .btn-orange {
            background-color: var(--brand-orange);
            border-color: var(--brand-orange);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: var(--radius-control);
            padding: 0.6rem 1.25rem;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .btn-orange:hover {
            background-color: var(--brand-orange-hover);
            border-color: var(--brand-orange-hover);
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.28);
        }

        .btn-orange-soft {
            background-color: var(--brand-orange-soft);
            border: 1px solid var(--brand-orange-border);
            color: var(--brand-orange-hover);
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.15s ease;
        }

        .btn-orange-soft:hover {
            background-color: var(--brand-orange);
            border-color: var(--brand-orange);
            color: #FFFFFF;
        }

        .form-control {
            border-radius: var(--radius-control);
            border-color: #D6D3D1;
            padding: 0.62rem 0.9rem;
            font-size: 0.94rem;
        }

        .form-control:focus {
            border-color: var(--brand-orange);
            box-shadow: 0 0 0 3.5px rgba(234, 88, 12, 0.14);
        }

        /* SweetAlert Certificate Image */
        .swal2-popup .swal-cert-img {
            max-height: 60vh;
            width: auto;
            object-fit: contain;
            display: block;
            margin: 0 auto;
            border-radius: 10px;
        }

        /* Mobile Offcanvas Sidebar */
        #sidebarOverlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(67, 20, 7, 0.55);
            backdrop-filter: blur(2px);
            z-index: 1035;
        }

        #sidebarOverlay.active {
            display: block;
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
                padding: 1.65rem 1.35rem;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div id="sidebarOverlay"></div>

    <div class="dashboard-shell">
        <!-- Burnt Orange Sidebar -->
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
                <div class="nav-group-label">Administration</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link sub" href="#accueilSection" data-section="accueilSection"
                            onclick="showSection('accueilSection', event)">
                            <i class="bi bi-person-vcard"></i>
                            <span>Mon Profil</span>
                        </a>
                    </li>
                </ul>
            </div>

            <hr class="sidebar-divider">

            <div class="mb-2">
                <div class="nav-group-label">Utilisateurs</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link sub" href="#medecinsSection" data-section="medecinsSection"
                            onclick="showSection('medecinsSection', event)">
                            <i class="bi bi-person-badge"></i>
                            <span>Médecins</span>
                            <span class="nav-count-badge" id="navCountMedecins"><?= count($confirmedMedecins) ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sub" href="#patientsSection" data-section="patientsSection"
                            onclick="showSection('patientsSection', event)">
                            <i class="bi bi-people"></i>
                            <span>Patients</span>
                            <span class="nav-count-badge" id="navCountPatients"><?= count($patients) ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link sub" href="#demandesSection" data-section="demandesSection"
                            onclick="showSection('demandesSection', event)">
                            <i class="bi bi-envelope-check"></i>
                            <span>Demandes</span>
                            <span class="nav-count-badge" id="navCountDemandes"><?= count($pendingMedecins) ?></span>
                        </a>
                    </li>
                </ul>
            </div>

            <hr class="sidebar-divider">

            <div class="mb-2">
                <div class="nav-group-label">Configuration</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link sub" href="#specialitesSection" data-section="specialitesSection"
                            onclick="showSection('specialitesSection', event)">
                            <i class="bi bi-patch-plus"></i>
                            <span>Spécialités</span>
                            <span class="nav-count-badge" id="navCountSpecialites"><?= count($specialites) ?></span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mt-auto">
                <hr class="sidebar-divider">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="<?= $baseUrl ?>/controller/logout.php" id="logoutBtn" onclick="logout(event)"
                            class="nav-link sub logout-link">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Se déconnecter</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="dashboard-main" data-section-ready="false">
            <script>
                // Synchronously activate saved section before sections paint to eliminate flash
                (function () {
                    const allowed = ['accueilSection', 'medecinsSection', 'patientsSection', 'demandesSection', 'specialitesSection'];
                    const hash = window.location.hash ? window.location.hash.replace(/^#/, '') : '';
                    const saved =
                        sessionStorage.getItem('medibooking_admin_section') ||
                        localStorage.getItem('medibooking_admin_section');
                    const chosen = allowed.includes(hash) ? hash : (allowed.includes(saved) ? saved : 'accueilSection');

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
                    <button id="openSidebarBtn" class="btn btn-orange btn-sm">
                        <i class="bi bi-list me-1"></i> Menu
                    </button>
                    <span class="fw-bold small text-secondary">Administration</span>
                </div>

                <!-- ===================== DEFAULT SECTION: PROFIL ADMINISTRATEUR ===================== -->
                <div id="accueilSection" class="content-section">
                    <div class="hero-banner">
                        <div class="hero-pill">
                            <i class="bi bi-shield-check"></i> Console d'Administration MediBooking
                        </div>
                        <h2 class="fw-bold mb-2" style="letter-spacing: -0.02em;">
                            Bonjour, <?= htmlspecialchars($adminFullName) ?>
                        </h2>
                        <p class="mb-3 text-white-50" style="max-width: 620px;">
                            Bienvenue dans votre espace administrateur. Consultez vos informations personnelles, validez
                            les nouveaux praticiens et supervisez la plateforme.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="hero-meta-chip">
                                <i class="bi bi-person-check"></i> <span
                                    id="heroCountMedecins"><?= count($confirmedMedecins) ?></span> médecins actifs
                            </span>
                            <span class="hero-meta-chip">
                                <i class="bi bi-hourglass-split"></i> <span
                                    id="heroCountDemandes"><?= count($pendingMedecins) ?></span> demandes en attente
                            </span>
                            <span class="hero-meta-chip">
                                <i class="bi bi-people"></i> <span id="heroCountPatients"><?= count($patients) ?></span>
                                patients
                            </span>
                            <span class="hero-meta-chip">
                                <i class="bi bi-grid"></i> <span
                                    id="heroCountSpecialites"><?= count($specialites) ?></span> spécialités
                            </span>
                        </div>
                    </div>

                    <!-- Admin Personal Information Card -->
                    <div class="surface-card mb-4">
                        <div class="surface-header">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-monogram-inline"><?= htmlspecialchars($adminInitials) ?></div>
                                <div>
                                    <h4 class="mb-0 fw-bold" style="letter-spacing: -0.015em;">
                                        <?= htmlspecialchars($adminFullName) ?>
                                    </h4>
                                    <small class="text-secondary">
                                        <?= htmlspecialchars($adminEmail ?: 'Compte Administrateur') ?>
                                    </small>
                                </div>
                            </div>
                            <span class="specialty-pill">
                                <i class="bi bi-shield-lock-fill"></i> Administrateur
                            </span>
                        </div>
                        <div class="surface-body">
                            <div class="row g-3">
                                <div class="col-sm-6 col-md-4">
                                    <div class="info-tile">
                                        <div class="info-tile-label"><i class="bi bi-person-vcard"></i> Nom</div>
                                        <div class="info-tile-value"><?= htmlspecialchars($adminNom ?: '—') ?></div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="info-tile">
                                        <div class="info-tile-label"><i class="bi bi-person"></i> Prénom</div>
                                        <div class="info-tile-value"><?= htmlspecialchars($adminPrenom ?: '—') ?></div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="info-tile">
                                        <div class="info-tile-label"><i class="bi bi-envelope-at"></i> Email</div>
                                        <div class="info-tile-value"><?= htmlspecialchars($adminEmail ?: '—') ?></div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="info-tile">
                                        <div class="info-tile-label"><i class="bi bi-telephone"></i> Téléphone</div>
                                        <div class="info-tile-value"><?= htmlspecialchars($adminTel ?: '—') ?></div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="info-tile">
                                        <div class="info-tile-label"><i class="bi bi-gender-ambiguous"></i> Sexe</div>
                                        <div class="info-tile-value"><?= htmlspecialchars($adminSexe ?: '—') ?></div>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-4">
                                    <div class="info-tile">
                                        <div class="info-tile-label"><i class="bi bi-calendar-event"></i> Date de
                                            naissance</div>
                                        <div class="info-tile-value"><?= htmlspecialchars($adminDateNaissance ?: '—') ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Section Access Cards -->
                    <div class="row g-3">
                        <div class="col-sm-6 col-lg-3">
                            <div class="stat-shortcut-card" onclick="showSection('medecinsSection')">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="stat-shortcut-icon"><i class="bi bi-person-badge"></i></span>
                                    <i class="bi bi-arrow-up-right text-secondary"></i>
                                </div>
                                <div class="fw-bold fs-3 mb-1" id="cardCountMedecins"><?= count($confirmedMedecins) ?>
                                </div>
                                <div class="fw-semibold">Médecins</div>
                                <small class="text-secondary">Praticiens confirmés</small>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="stat-shortcut-card" onclick="showSection('patientsSection')">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="stat-shortcut-icon"><i class="bi bi-people"></i></span>
                                    <i class="bi bi-arrow-up-right text-secondary"></i>
                                </div>
                                <div class="fw-bold fs-3 mb-1" id="cardCountPatients"><?= count($patients) ?></div>
                                <div class="fw-semibold">Patients</div>
                                <small class="text-secondary">Comptes inscrits</small>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="stat-shortcut-card" onclick="showSection('demandesSection')">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="stat-shortcut-icon"><i class="bi bi-envelope-check"></i></span>
                                    <i class="bi bi-arrow-up-right text-secondary"></i>
                                </div>
                                <div class="fw-bold fs-3 mb-1" id="cardCountDemandes"><?= count($pendingMedecins) ?>
                                </div>
                                <div class="fw-semibold">Demandes</div>
                                <small class="text-secondary">En attente de validation</small>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="stat-shortcut-card" onclick="showSection('specialitesSection')">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="stat-shortcut-icon"><i class="bi bi-patch-plus"></i></span>
                                    <i class="bi bi-arrow-up-right text-secondary"></i>
                                </div>
                                <div class="fw-bold fs-3 mb-1" id="cardCountSpecialites"><?= count($specialites) ?>
                                </div>
                                <div class="fw-semibold">Spécialités</div>
                                <small class="text-secondary">Catalogue médical</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===================== MÉDECINS CONFIRMÉS SECTION ===================== -->
                <div id="medecinsSection" class="content-section">
                    <div class="surface-card">
                        <div class="surface-header">
                            <div>
                                <h4 class="mb-0 fw-bold" style="letter-spacing: -0.015em;">Liste des Médecins</h4>
                                <small class="text-secondary">Praticiens validés et visibles sur la plateforme</small>
                            </div>
                            <span id="badgeCountMedecins" class="badge rounded-pill px-3 py-2"
                                style="background: var(--brand-orange-soft); color: var(--brand-orange-hover); border: 1px solid var(--brand-orange-border); font-weight: 600;">
                                <?= count($confirmedMedecins) ?> confirmés
                            </span>
                        </div>
                        <div class="surface-body">
                            <!-- Search Bar for Confirmed Doctors -->
                            <div class="section-search-wrap">
                                <form id="searchMedecinsForm" class="d-flex flex-column flex-sm-row gap-2">
                                    <div class="search-input-group">
                                        <i class="bi bi-search search-leading-icon"></i>
                                        <input type="text" id="searchMedecinsInput" class="form-control"
                                            placeholder="Rechercher un médecin par nom, spécialité ou email..."
                                            autocomplete="off">
                                        <button type="button" id="clearSearchMedecins" class="search-clear-btn"
                                            aria-label="Effacer la recherche">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <button type="submit" class="btn btn-orange">
                                        <i class="bi bi-search me-1"></i> Rechercher
                                    </button>
                                </form>
                                <div id="medecinsSearchFeedback" class="search-feedback-bar d-none"></div>
                            </div>

                            <div class="row g-3" id="medecinsGrid">
                                <?php foreach ($confirmedMedecins as $medecin):
                                    $initials = strtoupper(mb_substr($medecin->getNom(), 0, 1) . mb_substr($medecin->getPrenom(), 0, 1));
                                    $certWebPath = htmlspecialchars($medecin->getCertificatePath(), ENT_QUOTES, 'UTF-8');
                                    $specNom = $medecin->getSpecialite()->getNom();
                                    $searchBlob = mb_strtolower($medecin->getNom() . ' ' . $medecin->getPrenom() . ' ' . $specNom . ' ' . $medecin->getEmail());
                                    ?>
                                    <div class="col-md-6 col-lg-4 medecin-item"
                                        data-user-id="<?= (int) $medecin->getId() ?>"
                                        data-email="<?= htmlspecialchars(mb_strtolower($medecin->getEmail()), ENT_QUOTES, 'UTF-8') ?>"
                                        data-search="<?= htmlspecialchars($searchBlob, ENT_QUOTES, 'UTF-8') ?>">
                                        <div class="entity-card">
                                            <div>
                                                <div class="avatar-monogram"><?= htmlspecialchars($initials) ?></div>
                                                <h5 class="fw-bold mb-1">
                                                    Dr.
                                                    <?= htmlspecialchars($medecin->getNom() . ' ' . $medecin->getPrenom()) ?>
                                                </h5>
                                                <div class="mb-2">
                                                    <span class="specialty-pill">
                                                        <i class="bi bi-heart-pulse"></i>
                                                        <?= htmlspecialchars($specNom) ?>
                                                    </span>
                                                </div>
                                                <p class="small text-secondary mb-3">
                                                    <i
                                                        class="bi bi-envelope me-1"></i><?= htmlspecialchars($medecin->getEmail()) ?>
                                                </p>
                                            </div>
                                            <div class="d-flex flex-wrap justify-content-center gap-2 pt-2 border-top"
                                                style="border-color: var(--border-hairline) !important;">
                                                <button class="btn btn-sm btn-orange-soft"
                                                    onclick="showCertificat('<?= $certWebPath ?>')">
                                                    <i class="bi bi-file-earmark-image me-1"></i> Certificat
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger rounded-3"
                                                    onclick="confirmDelete(<?= (int) $medecin->getId() ?>)">
                                                    <i class="bi bi-trash me-1"></i> Supprimer
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div id="medecinsEmptyState"
                                class="text-center py-4 <?= empty($confirmedMedecins) ? '' : 'd-none' ?>">
                                <i class="bi bi-person-x fs-2 d-block mb-2 text-secondary"></i>
                                <p class="text-secondary mb-0" id="medecinsEmptyText">Aucun médecin confirmé trouvé.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===================== PATIENTS SECTION ===================== -->
                <div id="patientsSection" class="content-section">
                    <div class="surface-card">
                        <div class="surface-header">
                            <div>
                                <h4 class="mb-0 fw-bold" style="letter-spacing: -0.015em;">Liste des Patients</h4>
                                <small class="text-secondary">Comptes patients inscrits sur MediBooking</small>
                            </div>
                            <span id="badgeCountPatients" class="badge rounded-pill px-3 py-2"
                                style="background: var(--brand-orange-soft); color: var(--brand-orange-hover); border: 1px solid var(--brand-orange-border); font-weight: 600;">
                                <?= count($patients) ?> inscrits
                            </span>
                        </div>
                        <div class="surface-body">
                            <!-- Search Bar for Patients -->
                            <div class="section-search-wrap">
                                <form id="searchPatientsForm" class="d-flex flex-column flex-sm-row gap-2">
                                    <div class="search-input-group">
                                        <i class="bi bi-search search-leading-icon"></i>
                                        <input type="text" id="searchPatientsInput" class="form-control"
                                            placeholder="Rechercher un patient par nom ou email..." autocomplete="off">
                                        <button type="button" id="clearSearchPatients" class="search-clear-btn"
                                            aria-label="Effacer la recherche">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <button type="submit" class="btn btn-orange">
                                        <i class="bi bi-search me-1"></i> Rechercher
                                    </button>
                                </form>
                                <div id="patientsSearchFeedback" class="search-feedback-bar d-none"></div>
                            </div>

                            <div class="row g-3" id="patientsGrid">
                                <?php foreach ($patients as $patient):
                                    $initials = strtoupper(mb_substr($patient->getNom(), 0, 1) . mb_substr($patient->getPrenom(), 0, 1));
                                    $searchBlob = mb_strtolower($patient->getNom() . ' ' . $patient->getPrenom() . ' ' . $patient->getEmail());
                                    ?>
                                    <div class="col-md-6 col-lg-4 patient-item"
                                        data-user-id="<?= (int) $patient->getId() ?>"
                                        data-email="<?= htmlspecialchars(mb_strtolower($patient->getEmail()), ENT_QUOTES, 'UTF-8') ?>"
                                        data-search="<?= htmlspecialchars($searchBlob, ENT_QUOTES, 'UTF-8') ?>">
                                        <div class="entity-card">
                                            <div>
                                                <div class="avatar-monogram"><?= htmlspecialchars($initials) ?></div>
                                                <h5 class="fw-bold mb-1">
                                                    <?= htmlspecialchars($patient->getNom() . ' ' . $patient->getPrenom()) ?>
                                                </h5>
                                                <p class="small text-secondary mb-3">
                                                    <i
                                                        class="bi bi-envelope me-1"></i><?= htmlspecialchars($patient->getEmail()) ?>
                                                </p>
                                            </div>
                                            <div class="pt-2 border-top"
                                                style="border-color: var(--border-hairline) !important;">
                                                <button class="btn btn-sm btn-outline-danger rounded-3"
                                                    onclick="confirmDelete(<?= (int) $patient->getId() ?>)">
                                                    <i class="bi bi-trash me-1"></i> Supprimer
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div id="patientsEmptyState"
                                class="text-center py-4 <?= empty($patients) ? '' : 'd-none' ?>">
                                <i class="bi bi-person-x fs-2 d-block mb-2 text-secondary"></i>
                                <p class="text-secondary mb-0" id="patientsEmptyText">Aucun patient trouvé.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===================== DEMANDES (NON CONFIRMÉS) SECTION ===================== -->
                <div id="demandesSection" class="content-section">
                    <div class="surface-card">
                        <div class="surface-header">
                            <div>
                                <h4 class="mb-0 fw-bold" style="letter-spacing: -0.015em;">Demandes d'inscription</h4>
                                <small class="text-secondary">Vérifiez les certificats et approuvez les nouveaux
                                    praticiens</small>
                            </div>
                            <span id="badgeCountDemandes" class="badge rounded-pill px-3 py-2"
                                style="background: var(--brand-orange-soft); color: var(--brand-orange-hover); border: 1px solid var(--brand-orange-border); font-weight: 600;">
                                <?= count($pendingMedecins) ?> en attente
                            </span>
                        </div>
                        <div class="surface-body">
                            <!-- Search Bar for Pending Doctor Demands -->
                            <div class="section-search-wrap">
                                <form id="searchDemandesForm" class="d-flex flex-column flex-sm-row gap-2">
                                    <div class="search-input-group">
                                        <i class="bi bi-search search-leading-icon"></i>
                                        <input type="text" id="searchDemandesInput" class="form-control"
                                            placeholder="Rechercher une demande par nom, spécialité ou email..."
                                            autocomplete="off">
                                        <button type="button" id="clearSearchDemandes" class="search-clear-btn"
                                            aria-label="Effacer la recherche">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                    <button type="submit" class="btn btn-orange">
                                        <i class="bi bi-search me-1"></i> Rechercher
                                    </button>
                                </form>
                                <div id="demandesSearchFeedback" class="search-feedback-bar d-none"></div>
                            </div>

                            <div class="row g-3" id="demandesGrid">
                                <?php foreach ($pendingMedecins as $medecin):
                                    $initials = strtoupper(mb_substr($medecin->getNom(), 0, 1) . mb_substr($medecin->getPrenom(), 0, 1));
                                    $certWebPath = htmlspecialchars($medecin->getCertificatePath(), ENT_QUOTES, 'UTF-8');
                                    $specNom = $medecin->getSpecialite()->getNom();
                                    $searchBlob = mb_strtolower($medecin->getNom() . ' ' . $medecin->getPrenom() . ' ' . $specNom . ' ' . $medecin->getEmail());
                                    ?>
                                    <div class="col-md-6 col-lg-4 demande-item"
                                        data-user-id="<?= (int) $medecin->getId() ?>"
                                        data-email="<?= htmlspecialchars(mb_strtolower($medecin->getEmail()), ENT_QUOTES, 'UTF-8') ?>"
                                        data-search="<?= htmlspecialchars($searchBlob, ENT_QUOTES, 'UTF-8') ?>">
                                        <div class="entity-card">
                                            <div>
                                                <div class="avatar-monogram"><?= htmlspecialchars($initials) ?></div>
                                                <h5 class="fw-bold mb-1">
                                                    Dr.
                                                    <?= htmlspecialchars($medecin->getNom() . ' ' . $medecin->getPrenom()) ?>
                                                </h5>
                                                <div class="mb-2">
                                                    <span class="specialty-pill">
                                                        <i class="bi bi-heart-pulse"></i>
                                                        <?= htmlspecialchars($specNom) ?>
                                                    </span>
                                                </div>
                                                <p class="small text-secondary mb-3">
                                                    <i
                                                        class="bi bi-envelope me-1"></i><?= htmlspecialchars($medecin->getEmail()) ?>
                                                </p>
                                            </div>
                                            <div class="pt-2 border-top"
                                                style="border-color: var(--border-hairline) !important;">
                                                <div class="mb-2">
                                                    <button class="btn btn-sm btn-orange-soft w-100"
                                                        onclick="showCertificat('<?= $certWebPath ?>')">
                                                        <i class="bi bi-file-earmark-image me-1"></i> Voir le certificat
                                                    </button>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <button class="btn btn-success btn-sm flex-fill rounded-3"
                                                        onclick="confirmApprove(<?= (int) $medecin->getId() ?>)">
                                                        <i class="bi bi-check-lg me-1"></i> Approuver
                                                    </button>
                                                    <button class="btn btn-outline-danger btn-sm flex-fill rounded-3"
                                                        onclick="confirmDelete(<?= (int) $medecin->getId() ?>)">
                                                        <i class="bi bi-trash me-1"></i> Refuser
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div id="demandesEmptyState"
                                class="text-center py-4 <?= empty($pendingMedecins) ? '' : 'd-none' ?>">
                                <i class="bi bi-check2-circle fs-2 d-block mb-2"
                                    style="color: var(--brand-orange);"></i>
                                <p class="text-secondary mb-0" id="demandesEmptyText">Aucune demande en attente de
                                    validation.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===================== SPÉCIALITÉS SECTION ===================== -->
                <div id="specialitesSection" class="content-section">
                    <div class="surface-card">
                        <div class="surface-header">
                            <div>
                                <h4 class="mb-0 fw-bold" style="letter-spacing: -0.015em;">Liste des Spécialités</h4>
                                <small class="text-secondary">Gérez les spécialités disponibles lors de l'inscription
                                    médecin</small>
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span id="badgeCountSpecialites" class="badge rounded-pill px-3 py-2"
                                    style="background: var(--brand-orange-soft); color: var(--brand-orange-hover); border: 1px solid var(--brand-orange-border); font-weight: 600;">
                                    <?= count($specialites) ?> spécialités
                                </span>
                                <button class="btn btn-orange-soft btn-sm px-3 py-2" onclick="insertAllSpecialites()">
                                    <i class="bi bi-cloud-upload me-1"></i> Ajouter toutes les spécialités
                                </button>
                            </div>
                        </div>
                        <div class="surface-body">
                            <!-- Search Bar for Specialties -->
                            <div class="section-search-wrap">
                                <div
                                    class="d-flex flex-column flex-sm-row gap-2 align-items-stretch align-items-sm-center">
                                    <div class="search-input-group">
                                        <i class="bi bi-search search-leading-icon"></i>
                                        <input type="text" id="searchSpecialitesInput" class="form-control"
                                            placeholder="Rechercher une spécialité..." autocomplete="off">
                                        <button type="button" id="clearSearchSpecialites" class="search-clear-btn"
                                            aria-label="Effacer la recherche">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                <div id="specialitesSearchFeedback" class="search-feedback-bar d-none"></div>
                            </div>

                            <!-- Add New Specialty Form -->
                            <form id="addSpecialiteForm" class="row g-2 mb-3">
                                <div class="col-md-8">
                                    <input type="text" name="nom" class="form-control"
                                        placeholder="Nom de la nouvelle spécialité (ex: Cardiologie)" required />
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-orange w-100">
                                        <i class="bi bi-plus-circle me-1"></i> Ajouter Spécialité
                                    </button>
                                </div>
                            </form>

                            <div id="responseMessage" class="mb-3"></div>

                            <!-- <div class="row g-3" id="specialitesList">
                                <?php foreach ($specialites as $specialite): ?>
                                    <div class="col-md-6 col-lg-4 specialite-item"
                                        data-specialite-id="<?= (int) $specialite->getId() ?>"
                                        data-search="<?= htmlspecialchars(mb_strtolower($specialite->getNom()), ENT_QUOTES, 'UTF-8') ?>">
                                        <div class="specialty-tile">
                                            <div class="d-flex align-items-center gap-2 min-w-0">
                                                <span
                                                    class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                                                    style="width: 34px; height: 34px; background: var(--brand-orange-soft); color: var(--brand-orange);">
                                                    <i class="bi bi-bookmark-star"></i>
                                                </span>
                                                <span
                                                    class="fw-semibold text-truncate"><?= htmlspecialchars($specialite->getNom()) ?></span>
                                            </div>
                                            <a href="<?= $baseUrl ?>/delete-specialty?id=<?= (int) $specialite->getId() ?>"
                                                class="btn btn-outline-danger btn-sm rounded-3 flex-shrink-0"
                                                onclick="return confirmDeleteSpecialite(event, <?= (int) $specialite->getId() ?>)">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div> -->

                            <div class="row g-3" id="specialitesList">
                                <?php foreach ($specialites as $specialite): ?>
                                    <div class="col-md-6 col-lg-4 specialite-item"
                                        data-specialite-id="<?= (int) $specialite->getId() ?>"
                                        data-search="<?= htmlspecialchars(mb_strtolower($specialite->getNom()), ENT_QUOTES, 'UTF-8') ?>">
                                        <div class="specialty-tile">
                                            <div class="d-flex align-items-center gap-2 specialty-tile-main">
                                                <span
                                                    class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                                                    style="width: 34px; height: 34px; background: var(--brand-orange-soft); color: var(--brand-orange);">
                                                    <i class="bi bi-bookmark-star"></i>
                                                </span>
                                                <span
                                                    class="fw-semibold specialty-name"><?= htmlspecialchars($specialite->getNom()) ?></span>
                                            </div>
                                            <a href="<?= $baseUrl ?>/delete-specialty?id=<?= (int) $specialite->getId() ?>"
                                                class="btn btn-outline-danger btn-sm rounded-3 flex-shrink-0"
                                                onclick="return confirmDeleteSpecialite(event, <?= (int) $specialite->getId() ?>)">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div id="specialitesEmptyState"
                                class="text-center py-4 <?= empty($specialites) ? '' : 'd-none' ?>">
                                <i class="bi bi-search fs-2 d-block mb-2 text-secondary"></i>
                                <p class="text-secondary mb-0" id="specialitesEmptyText">Aucune spécialité trouvée.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const BASE_URL = <?= json_encode($baseUrl) ?>;
        const ADMIN_SECTION_KEY = 'medibooking_admin_section';
        const ALLOWED_SECTIONS = ['accueilSection', 'medecinsSection', 'patientsSection', 'demandesSection', 'specialitesSection'];
        const BRAND_ORANGE = '#EA580C';

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function resolveSectionId(id) {
            if (id && ALLOWED_SECTIONS.includes(id) && document.getElementById(id)) {
                return id;
            }
            return 'accueilSection';
        }

        function getInitialSection() {
            const hashSection = window.location.hash ? window.location.hash.replace(/^#/, '') : '';
            if (hashSection && ALLOWED_SECTIONS.includes(hashSection)) {
                return hashSection;
            }

            let storedSection = null;
            try {
                storedSection =
                    sessionStorage.getItem(ADMIN_SECTION_KEY) ||
                    localStorage.getItem(ADMIN_SECTION_KEY);
            } catch (e) { }

            return resolveSectionId(storedSection);
        }

        function persistSection(sectionId) {
            const valid = resolveSectionId(sectionId);
            try {
                sessionStorage.setItem(ADMIN_SECTION_KEY, valid);
                localStorage.setItem(ADMIN_SECTION_KEY, valid);
            } catch (e) { }

            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, '', '#' + valid);
            }
            return valid;
        }

        function showSection(sectionId, event = null) {
            if (event) event.preventDefault();

            const targetId = persistSection(sectionId);

            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });

            document.querySelectorAll('.nav-link.sub[data-section]').forEach(link => {
                link.classList.toggle('active', link.getAttribute('data-section') === targetId);
            });

            const target = document.getElementById(targetId);
            if (target) {
                target.classList.add('active');
            }

            if (window.innerWidth < 768 && typeof window.closeMobileSidebar === 'function') {
                window.closeMobileSidebar();
            }

            if (targetId == specialitesSection) {
                fitSpecialtyTitles();
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Activate the initial/saved section immediately on load
            showSection(getInitialSection());

            const sidebarWrapper = document.getElementById('sidebarWrapper');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const openBtn = document.getElementById('openSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');

            function openSidebar() {
                sidebarWrapper?.classList.add('active');
                sidebarOverlay?.classList.add('active');
                if (closeBtn) closeBtn.style.display = 'inline-block';
            }

            function closeSidebar() {
                sidebarWrapper?.classList.remove('active');
                sidebarOverlay?.classList.remove('active');
                if (closeBtn) closeBtn.style.display = 'none';
            }

            window.closeMobileSidebar = closeSidebar;

            openBtn?.addEventListener('click', openSidebar);
            closeBtn?.addEventListener('click', closeSidebar);
            sidebarOverlay?.addEventListener('click', closeSidebar);

            initSectionSearches();
            syncAllCounters();

            fitSpecialtyTitles();
            document.fonts?.ready?.then(fitSpecialtyTitles);
        });

        window.addEventListener('hashchange', () => {
            const hashSection = window.location.hash.replace(/^#/, '');
            if (hashSection && ALLOWED_SECTIONS.includes(hashSection)) {
                showSection(hashSection);
            }
        });

        window.addEventListener('resize', fitSpecialtyTitles())

        function logout(e) {
            if (e) e.preventDefault();
            try {
                localStorage.clear();
                sessionStorage.clear();
            } catch (err) { }
            window.location.href = `${BASE_URL}/logout`;
        }

        // Keep all sidebar badges, hero chips, and overview cards synchronized
        function syncAllCounters() {
            const totalMedecins = document.querySelectorAll('#medecinsGrid .medecin-item').length;
            const totalPatients = document.querySelectorAll('#patientsGrid .patient-item').length;
            const totalDemandes = document.querySelectorAll('#demandesGrid .demande-item').length;
            const totalSpecialites = document.querySelectorAll('#specialitesList .specialite-item').length;

            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val;
            };

            setText('navCountMedecins', totalMedecins);
            setText('heroCountMedecins', totalMedecins);
            setText('cardCountMedecins', totalMedecins);

            setText('navCountPatients', totalPatients);
            setText('heroCountPatients', totalPatients);
            setText('cardCountPatients', totalPatients);

            setText('navCountDemandes', totalDemandes);
            setText('heroCountDemandes', totalDemandes);
            setText('cardCountDemandes', totalDemandes);

            setText('navCountSpecialites', totalSpecialites);
            setText('heroCountSpecialites', totalSpecialites);
            setText('cardCountSpecialites', totalSpecialites);
        }

        // Dynamic card builders when find_user.php returns a user not yet in DOM
        function buildEntityCardCol(user) {
            const col = document.createElement('div');
            const initials = escapeHtml(user.initials || ((user.nom?.[0] || '') + (user.prenom?.[0] || '')).toUpperCase());
            const fullName = escapeHtml(`${user.nom || ''} ${user.prenom || ''}`.trim());
            const email = escapeHtml(user.email || '');
            const specialite = escapeHtml(user.specialite || '');
            const certPath = escapeHtml(user.certificate_path || '');
            const searchBlob = `${user.nom || ''} ${user.prenom || ''} ${user.specialite || ''} ${user.email || ''}`.toLowerCase();

            col.setAttribute('data-user-id', user.id);
            col.setAttribute('data-email', (user.email || '').toLowerCase());
            col.setAttribute('data-search', searchBlob);

            if (user.type === 'medecin') {
                col.className = 'col-md-6 col-lg-4 medecin-item';
                col.innerHTML = `
                    <div class="entity-card">
                        <div>
                            <div class="avatar-monogram">${initials}</div>
                            <h5 class="fw-bold mb-1">Dr. ${fullName}</h5>
                            <div class="mb-2">
                                <span class="specialty-pill"><i class="bi bi-heart-pulse"></i> ${specialite}</span>
                            </div>
                            <p class="small text-secondary mb-3"><i class="bi bi-envelope me-1"></i>${email}</p>
                        </div>
                        <div class="d-flex flex-wrap justify-content-center gap-2 pt-2 border-top" style="border-color: var(--border-hairline) !important;">
                            <button class="btn btn-sm btn-orange-soft" onclick="showCertificat('${certPath}')">
                                <i class="bi bi-file-earmark-image me-1"></i> Certificat
                            </button>
                            <button class="btn btn-sm btn-outline-danger rounded-3" onclick="confirmDelete(${Number(user.id)})">
                                <i class="bi bi-trash me-1"></i> Supprimer
                            </button>
                        </div>
                    </div>
                `;
            } else if (user.type === 'demande') {
                col.className = 'col-md-6 col-lg-4 demande-item';
                col.innerHTML = `
                    <div class="entity-card">
                        <div>
                            <div class="avatar-monogram">${initials}</div>
                            <h5 class="fw-bold mb-1">Dr. ${fullName}</h5>
                            <div class="mb-2">
                                <span class="specialty-pill"><i class="bi bi-heart-pulse"></i> ${specialite}</span>
                            </div>
                            <p class="small text-secondary mb-3"><i class="bi bi-envelope me-1"></i>${email}</p>
                        </div>
                        <div class="pt-2 border-top" style="border-color: var(--border-hairline) !important;">
                            <div class="mb-2">
                                <button class="btn btn-sm btn-orange-soft w-100" onclick="showCertificat('${certPath}')">
                                    <i class="bi bi-file-earmark-image me-1"></i> Voir le certificat
                                </button>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-success btn-sm flex-fill rounded-3" onclick="confirmApprove(${Number(user.id)})">
                                    <i class="bi bi-check-lg me-1"></i> Approuver
                                </button>
                                <button class="btn btn-outline-danger btn-sm flex-fill rounded-3" onclick="confirmDelete(${Number(user.id)})">
                                    <i class="bi bi-trash me-1"></i> Refuser
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                col.className = 'col-md-6 col-lg-4 patient-item';
                col.innerHTML = `
                    <div class="entity-card">
                        <div>
                            <div class="avatar-monogram">${initials}</div>
                            <h5 class="fw-bold mb-1">${fullName}</h5>
                            <p class="small text-secondary mb-3"><i class="bi bi-envelope me-1"></i>${email}</p>
                        </div>
                        <div class="pt-2 border-top" style="border-color: var(--border-hairline) !important;">
                            <button class="btn btn-sm btn-outline-danger rounded-3" onclick="confirmDelete(${Number(user.id)})">
                                <i class="bi bi-trash me-1"></i> Supprimer
                            </button>
                        </div>
                    </div>
                `;
            }

            return col;
        }

        // Per-section live search + backend find_user.php integration
        const sectionControllers = {};

        function initSectionSearches() {
            const configs = [
                {
                    key: 'medecins',
                    expectedType: 'medecin',
                    inputId: 'searchMedecinsInput',
                    clearId: 'clearSearchMedecins',
                    formId: 'searchMedecinsForm',
                    gridId: 'medecinsGrid',
                    itemSelector: '.medecin-item',
                    badgeId: 'badgeCountMedecins',
                    unitLabel: 'confirmés',
                    feedbackId: 'medecinsSearchFeedback',
                    emptyId: 'medecinsEmptyState',
                    emptyTextId: 'medecinsEmptyText',
                    defaultEmptyText: 'Aucun médecin confirmé trouvé.'
                },
                {
                    key: 'patients',
                    expectedType: 'patient',
                    inputId: 'searchPatientsInput',
                    clearId: 'clearSearchPatients',
                    formId: 'searchPatientsForm',
                    gridId: 'patientsGrid',
                    itemSelector: '.patient-item',
                    badgeId: 'badgeCountPatients',
                    unitLabel: 'inscrits',
                    feedbackId: 'patientsSearchFeedback',
                    emptyId: 'patientsEmptyState',
                    emptyTextId: 'patientsEmptyText',
                    defaultEmptyText: 'Aucun patient trouvé.'
                },
                {
                    key: 'demandes',
                    expectedType: 'demande',
                    inputId: 'searchDemandesInput',
                    clearId: 'clearSearchDemandes',
                    formId: 'searchDemandesForm',
                    gridId: 'demandesGrid',
                    itemSelector: '.demande-item',
                    badgeId: 'badgeCountDemandes',
                    unitLabel: 'en attente',
                    feedbackId: 'demandesSearchFeedback',
                    emptyId: 'demandesEmptyState',
                    emptyTextId: 'demandesEmptyText',
                    defaultEmptyText: 'Aucune demande en attente de validation.'
                }
            ];

            configs.forEach(cfg => {
                const input = document.getElementById(cfg.inputId);
                const clearBtn = document.getElementById(cfg.clearId);
                const form = document.getElementById(cfg.formId);
                const grid = document.getElementById(cfg.gridId);
                const badge = document.getElementById(cfg.badgeId);
                const feedback = document.getElementById(cfg.feedbackId);
                const emptyState = document.getElementById(cfg.emptyId);
                const emptyText = document.getElementById(cfg.emptyTextId);

                function clearHighlights() {
                    grid.querySelectorAll('.entity-card.search-match-highlight').forEach(c => {
                        c.classList.remove('search-match-highlight');
                    });
                }

                function filterLocally() {
                    const q = input.value.trim().toLowerCase();
                    clearBtn.classList.toggle('visible', q.length > 0);
                    clearHighlights();

                    const items = Array.from(grid.querySelectorAll(cfg.itemSelector));
                    let visibleCount = 0;

                    items.forEach(item => {
                        const haystack = item.getAttribute('data-search') || '';
                        const match = q === '' || haystack.includes(q);
                        item.classList.toggle('d-none', !match);
                        if (match) visibleCount++;
                    });

                    badge.textContent = q
                        ? `${visibleCount} / ${items.length} ${cfg.unitLabel}`
                        : `${items.length} ${cfg.unitLabel}`;

                    if (visibleCount === 0) {
                        emptyState.classList.remove('d-none');
                        emptyText.textContent = q
                            ? `Aucun résultat pour « ${input.value.trim()} ».`
                            : cfg.defaultEmptyText;
                    } else {
                        emptyState.classList.add('d-none');
                    }

                    if (q === '') {
                        feedback.classList.add('d-none');
                        feedback.innerHTML = '';
                    } else {
                        feedback.classList.remove('d-none');
                        feedback.innerHTML = `<span><i class="bi bi-funnel me-1"></i><strong>${visibleCount}</strong> résultat(s) affiché(s)</span>`;
                    }
                }

                async function searchByEmailBackend(rawQuery) {
                    const email = rawQuery.trim();
                    if (!email || !email.includes('@')) return;

                    feedback.classList.remove('d-none');
                    feedback.innerHTML = `<span style="color: var(--brand-orange);"><i class="bi bi-arrow-repeat me-1"></i>Recherche serveur pour <strong>${escapeHtml(email)}</strong>...</span>`;

                    try {
                        const res = await fetch(`${BASE_URL}/controller/find_user.php`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ email })
                        });
                        const data = await res.json();

                        if (!data.success) {
                            feedback.innerHTML = `<span class="text-danger"><i class="bi bi-exclamation-circle me-1"></i>${escapeHtml(data.message)}</span>`;
                            return;
                        }

                        if (!data.found) {
                            feedback.innerHTML = `<span class="text-secondary"><i class="bi bi-info-circle me-1"></i>${escapeHtml(data.message)}</span>`;
                            return;
                        }

                        const foundUser = data.user;

                        if (data.type === cfg.expectedType) {
                            let existingItem = grid.querySelector(`[data-user-id='${foundUser.id}']`);
                            if (!existingItem) {
                                existingItem = buildEntityCardCol(foundUser);
                                grid.prepend(existingItem);
                                syncAllCounters();
                            }
                            filterLocally();
                            existingItem.classList.remove('d-none');
                            const cardEl = existingItem.querySelector('.entity-card');
                            if (cardEl) cardEl.classList.add('search-match-highlight');
                            emptyState.classList.add('d-none');

                            feedback.innerHTML = `
                                <span class="text-success fw-semibold">
                                    <i class="bi bi-check-circle-fill me-1"></i>Correspondance trouvée : ${escapeHtml(foundUser.nom + ' ' + foundUser.prenom)} (${escapeHtml(foundUser.label)})
                                </span>
                            `;
                        } else {
                            const sectionMap = {
                                medecin: { id: 'medecinsSection', key: 'medecins', title: 'Médecins' },
                                patient: { id: 'patientsSection', key: 'patients', title: 'Patients' },
                                demande: { id: 'demandesSection', key: 'demandes', title: 'Demandes' }
                            };
                            const targetInfo = sectionMap[data.type];
                            feedback.innerHTML = `
                                <span>
                                    <i class="bi bi-info-circle-fill me-1" style="color: var(--brand-orange);"></i>
                                    Cet email correspond à <strong>${escapeHtml(foundUser.nom + ' ' + foundUser.prenom)}</strong> (${escapeHtml(foundUser.label)}).
                                </span>
                                <button type="button" class="btn btn-sm btn-orange-soft py-1 px-2"
                                    onclick="jumpToFoundUser('${targetInfo.id}', '${targetInfo.key}', '${escapeHtml(foundUser.email)}')">
                                    Afficher dans ${targetInfo.title} <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            `;
                        }
                    } catch (err) {
                        feedback.innerHTML = `<span class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Erreur lors de la recherche serveur.</span>`;
                    }
                }

                input.addEventListener('input', filterLocally);

                clearBtn.addEventListener('click', () => {
                    input.value = '';
                    filterLocally();
                    input.focus();
                });

                form.addEventListener('submit', (e) => {
                    e.preventDefault();
                    filterLocally();
                    searchByEmailBackend(input.value);
                });

                sectionControllers[cfg.key] = {
                    filterLocally,
                    setQueryAndSearch: (val) => {
                        input.value = val;
                        filterLocally();
                        searchByEmailBackend(val);
                    }
                };
            });

            // Specialties live search
            const specInput = document.getElementById('searchSpecialitesInput');
            const specClear = document.getElementById('clearSearchSpecialites');
            const specList = document.getElementById('specialitesList');
            const specBadge = document.getElementById('badgeCountSpecialites');
            const specFeedback = document.getElementById('specialitesSearchFeedback');
            const specEmpty = document.getElementById('specialitesEmptyState');
            const specEmptyText = document.getElementById('specialitesEmptyText');

            function filterSpecialitesLocally() {
                const q = specInput.value.trim().toLowerCase();
                specClear.classList.toggle('visible', q.length > 0);

                const items = Array.from(specList.querySelectorAll('.specialite-item'));
                let visibleCount = 0;

                items.forEach(item => {
                    const haystack = item.getAttribute('data-search') || '';
                    const match = q === '' || haystack.includes(q);
                    item.classList.toggle('d-none', !match);
                    if (match) visibleCount++;
                });

                specBadge.textContent = q
                    ? `${visibleCount} / ${items.length} spécialités`
                    : `${items.length} spécialités`;

                if (visibleCount === 0) {
                    specEmpty.classList.remove('d-none');
                    specEmptyText.textContent = q
                        ? `Aucune spécialité ne correspond à « ${specInput.value.trim()} ».`
                        : 'Aucune spécialité trouvée.';
                } else {
                    specEmpty.classList.add('d-none');
                }

                if (q === '') {
                    specFeedback.classList.add('d-none');
                    specFeedback.innerHTML = '';
                } else {
                    specFeedback.classList.remove('d-none');
                    specFeedback.innerHTML = `<span><i class="bi bi-funnel me-1"></i><strong>${visibleCount}</strong> spécialité(s) affichée(s)</span>`;
                }
            }

            specInput.addEventListener('input', filterSpecialitesLocally);
            specClear.addEventListener('click', () => {
                specInput.value = '';
                filterSpecialitesLocally();
                specInput.focus();
            });

            sectionControllers.specialites = { filterLocally: filterSpecialitesLocally };
        }

        function jumpToFoundUser(sectionId, controllerKey, email) {
            showSection(sectionId);
            if (sectionControllers[controllerKey]) {
                sectionControllers[controllerKey].setQueryAndSearch(email);
            }
        }

        // Show certificate
        function showCertificat(path) {
            Swal.fire({
                title: 'Certificat médical',
                imageUrl: `${BASE_URL}/` + path,
                imageAlt: 'Certificat médical',
                width: '80vw',
                showCloseButton: true,
                confirmButtonColor: BRAND_ORANGE,
                customClass: {
                    image: 'swal-cert-img'
                }
            });
        }

        // Remove cards dynamically & refresh section filters/counters
        function removeCardById(id) {
            const card = document.querySelector(`[data-user-id='${id}']`);
            if (card) {
                card.remove();
            }
            syncAllCounters();
            sectionControllers.medecins?.filterLocally();
            sectionControllers.patients?.filterLocally();
            sectionControllers.demandes?.filterLocally();
        }

        function removeSpecialiteCard(id) {
            const card = document.querySelector(`[data-specialite-id='${id}']`);
            if (card) {
                card.remove();
            }
            syncAllCounters();
            sectionControllers.specialites?.filterLocally();
        }

        function confirmApprove(id) {
            Swal.fire({
                title: "Confirmer l'approbation ?",
                text: "Ce médecin sera marqué comme confirmé.",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#64748B",
                confirmButtonText: "Oui, approuver",
                cancelButtonText: "Annuler"
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`${BASE_URL}/approve-doctor`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                        },
                        body: new URLSearchParams({ id })
                    })
                        .then(res => {
                            if (!res.ok) throw new Error(`HTTP ${res.status}`);
                            return res.json();
                        })
                        .then(data => {
                            Swal.fire({
                                icon: data.success ? 'success' : 'error',
                                title: data.success ? 'Succès' : 'Erreur',
                                text: data.message,
                                confirmButtonColor: BRAND_ORANGE
                            }).then(() => {
                                if (data.success) {
                                    persistSection('demandesSection');
                                    window.location.reload();
                                }
                            });
                        })
                        .catch(() => Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Une erreur est survenue.',
                            confirmButtonColor: BRAND_ORANGE
                        }));
                }
            });
        }

        // Delete user (doctor/patient)
        function confirmDelete(id) {
            Swal.fire({
                title: "Êtes-vous sûr ?",
                text: "Cet utilisateur sera supprimé définitivement.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#E11D48",
                cancelButtonColor: "#64748B",
                confirmButtonText: "Oui, supprimer",
                cancelButtonText: "Annuler"
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`${BASE_URL}/controller/deleteUser.php?id=` + id)
                        .then(res => res.json())
                        .then(data => {
                            Swal.fire({
                                icon: data.success ? 'success' : 'error',
                                title: data.success ? 'Supprimé' : 'Erreur',
                                text: data.message,
                                confirmButtonColor: BRAND_ORANGE
                            }).then(() => {
                                if (data.success) removeCardById(id);
                            });
                        }).catch(() => Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Échec de la suppression.',
                            confirmButtonColor: BRAND_ORANGE
                        }));
                }
            });
        }

        // Specialties management
        const specialitesContainer = document.querySelector("#specialitesList");
        const responseDiv = document.getElementById("responseMessage");

        function fitSpecialtyTitles() {
            document.querySelectorAll('#specialitesList .specialty-name').forEach(el => {
                el.classList.remove('is-long');
                el.style.whiteSpace = 'nowrap';
                const overflows = el.scrollWidth > el.clientWidth + 1;
                el.style.whiteSpace = '';

                if (overflows) {
                    el.classList.add('is-long');
                }
            });
        }

        function confirmDeleteSpecialite(e, id) {
            e.preventDefault();
            Swal.fire({
                title: "Supprimer cette spécialité ?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#E11D48",
                cancelButtonColor: "#64748B",
                confirmButtonText: "Oui, supprimer",
                cancelButtonText: "Annuler"
            }).then(result => {
                if (result.isConfirmed) {
                    fetch(`${BASE_URL}/delete-specialty`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                        },
                        body: new URLSearchParams({ id })
                    })
                        .then(res => {
                            if (!res.ok) throw new Error(`HTTP ${res.status}`);
                            return res.json();
                        })
                        .then(data => {
                            Swal.fire({
                                icon: data.success ? 'success' : 'error',
                                title: data.success ? 'Supprimé' : 'Erreur',
                                text: data.message,
                                confirmButtonColor: BRAND_ORANGE
                            }).then(() => {
                                if (data.success) removeSpecialiteCard(id);
                            });
                        })
                        .catch(() => Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Échec de la suppression.',
                            confirmButtonColor: BRAND_ORANGE
                        }));
                }
            });
        }

        document.getElementById("addSpecialiteForm").addEventListener("submit", async function (e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            const nomValue = (formData.get("nom") || "").toString().trim();

            responseDiv.innerHTML = "<div class='small fw-semibold' style='color: var(--brand-orange);'>Ajout en cours...</div>";

            try {
                const res = await fetch(`${BASE_URL}/controller/addSpecialite.php`, {
                    method: "POST",
                    body: formData
                });

                const data = await res.json();
                const alertType = data.success ? "success" : "danger";
                responseDiv.innerHTML = `
                    <div class="alert alert-${alertType} alert-dismissible fade show mb-0" role="alert">
                        ${escapeHtml(data.message)}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;

                if (data.success) {
                    form.reset();

                    const col = document.createElement("div");
                    col.className = "col-md-6 col-lg-4 specialite-item";
                    col.setAttribute("data-specialite-id", data.id);
                    col.setAttribute("data-search", nomValue.toLowerCase());

                    const tile = document.createElement("div");
                    tile.className = "specialty-tile";

                    const left = document.createElement("div");
                    left.className = "d-flex align-items-center gap-2 min-w-0";

                    const iconWrap = document.createElement("span");
                    iconWrap.className = "d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0";
                    iconWrap.style.cssText = "width: 34px; height: 34px; background: var(--brand-orange-soft); color: var(--brand-orange);";
                    iconWrap.innerHTML = '<i class="bi bi-bookmark-star"></i>';

                    const label = document.createElement("span");
                    label.className = "fw-semibold text-truncate";
                    label.textContent = nomValue;

                    left.appendChild(iconWrap);
                    left.appendChild(label);

                    const delBtn = document.createElement("button");
                    delBtn.className = "btn btn-outline-danger btn-sm rounded-3 flex-shrink-0";
                    delBtn.innerHTML = '<i class="bi bi-trash"></i>';
                    delBtn.onclick = (ev) => confirmDeleteSpecialite(ev, data.id);

                    tile.appendChild(left);
                    tile.appendChild(delBtn);
                    col.appendChild(tile);
                    specialitesContainer.appendChild(col);

                    syncAllCounters();
                    sectionControllers.specialites?.filterLocally();
                }
            } catch (err) {
                responseDiv.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
                        Erreur : ${escapeHtml(err.message)}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }

            setTimeout(() => {
                const alert = responseDiv.querySelector(".alert");
                if (alert) alert.remove();
            }, 5000);
        });

        async function insertAllSpecialites() {
            const specialties = [
                "Cardiologie", "Dermatologie", "Endocrinologie", "Gastro-entérologie", "Médecine Générale",
                "Gériatrie", "Hématologie", "Maladies Infectieuses", "Néphrologie", "Neurologie",
                "Gynécologie-Obstétrique", "Oncologie", "Ophtalmologie", "Orthopédie", "Oto-rhino-laryngologie",
                "Pédiatrie", "Psychiatrie", "Pneumologie", "Rhumatologie", "Urologie",
                "Anesthésiologie", "Médecine d’Urgence", "Radiologie", "Anatomopathologie", "Chirurgie Plastique",
                "Médecine Physique et Réadaptation", "Endoscopie", "Médecine du Sommeil",
                "Allergologie", "Médecine de Famille"
            ];

            const confirmed = await Swal.fire({
                title: "Ajouter toutes les spécialités ?",
                text: "Cela va insérer environ " + specialties.length + " spécialités dans la base de données.",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: BRAND_ORANGE,
                cancelButtonColor: "#64748B",
                confirmButtonText: "Oui, ajouter",
                cancelButtonText: "Annuler"
            });

            if (!confirmed.isConfirmed) return;

            let added = 0,
                failed = 0;

            for (const nom of specialties) {
                try {
                    const formData = new FormData();
                    formData.append('nom', nom);
                    const res = await fetch(`${BASE_URL}/controller/addSpecialite.php`, {
                        method: 'POST',
                        body: formData,
                        credentials: 'include'
                    });
                    res.ok ? added++ : failed++;
                } catch {
                    failed++;
                }
            }

            Swal.fire({
                icon: failed === 0 ? "success" : "warning",
                title: failed === 0 ? "Terminé !" : "Partiellement terminé",
                text: `${added} spécialités ajoutées${failed > 0 ? `, ${failed} échouées` : ''}.`,
                confirmButtonColor: BRAND_ORANGE
            }).then(() => {
                persistSection('specialitesSection');
                location.reload();
            });
        }
    </script>
</body>

</html>