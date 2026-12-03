<?php
include_once __DIR__ . '/../racine.php';

if (!isset($baseUrl)) {
    $projectFolder = 'medibooking_production';
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'];
    $baseUrl = $protocol . $host . ($projectFolder ? '/' . trim($projectFolder, '/') : '');
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Bientôt disponible — MediBooking</title>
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
            --border-hairline: #D8E2EE;
            --ink-primary: #0F172A;
            --ink-secondary: #475569;
            --radius-card: 18px;
            --radius-control: 11px;
            --shadow-card: 0 2px 6px rgba(15, 23, 42, 0.04), 0 12px 28px rgba(15, 23, 42, 0.05);
        }

        html,
        body {
            overflow-x: hidden;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--canvas-bg);
            color: var(--ink-primary);
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, .navbar-brand {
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
            font-size: 0.94rem;
            padding: 0.5rem 1rem !important;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: var(--medical-blue) !important;
            background-color: var(--medical-blue-soft);
        }

        .btn-medical {
            background-color: var(--medical-blue);
            border: 1px solid var(--medical-blue);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: var(--radius-control);
            padding: 0.7rem 1.4rem;
            transition: all 0.15s ease;
        }

        .btn-medical:hover,
        .btn-medical:focus {
            background-color: var(--medical-blue-hover);
            border-color: var(--medical-blue-hover);
            color: #FFFFFF;
            box-shadow: 0 6px 16px rgba(15, 98, 254, 0.25);
        }

        /* Section Bientôt disponible */
        .coming-soon-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1rem;
        }

        .surface-card {
            background-color: var(--surface-white);
            border: 1px solid var(--border-hairline);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-card);
            max-width: 560px;
            width: 100%;
            text-align: center;
            padding: 3.25rem 2.25rem;
        }

        .status-icon {
            width: 68px;
            height: 68px;
            border-radius: 16px;
            background: var(--medical-blue-soft);
            color: var(--medical-blue);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.85rem;
            margin-bottom: 1.5rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--medical-blue-soft);
            color: var(--medical-blue);
            border: 1px solid rgba(15, 98, 254, 0.18);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            margin-bottom: 1rem;
        }

        .surface-card h1 {
            font-size: clamp(1.75rem, 3.5vw, 2.25rem);
            font-weight: 800;
            color: var(--navy-950);
            margin-bottom: 0.75rem;
        }

        .surface-card p {
            color: var(--ink-secondary);
            font-size: 1rem;
            line-height: 1.6;
            max-width: 440px;
            margin: 0 auto 2rem;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?= $baseUrl ?>/home">
                <span class="brand-icon-wrap">
                    <img src="<?= $baseUrl ?>/img/stethoscope(1).png" alt="MediBooking">
                </span>
                MediBooking
            </a>
            <div class="d-flex align-items-center gap-2">
                <a class="nav-link" href="<?= $baseUrl ?>/home">
                    <i class="bi bi-arrow-left me-1"></i> Accueil
                </a>
                <a class="btn btn-medical py-2 px-3" style="font-size: 0.88rem;" href="<?= $baseUrl ?>/login">
                    Connexion
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="coming-soon-wrap">
        <div class="surface-card">
            <div class="status-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div>
                <span class="status-badge">
                    <i class="bi bi-hourglass-split"></i> Accès Démo Administrateur
                </span>
            </div>
            <h1>Bientôt disponible</h1>
            <p>Des comptes administrateurs temporaires seront bientôt disponibles pour explorer les fonctionnalités d'administration.</p>
            <a href="<?= $baseUrl ?>/home" class="btn btn-medical">
                <i class="bi bi-arrow-left me-2"></i>Retour à l'accueil
            </a>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>