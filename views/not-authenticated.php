<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config.php';

http_response_code(401);
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$base = rtrim($base_url ?? '', '/');
$homeUrl = $base !== '' ? $base : '/';
$loginUrl = ($base !== '' ? $base : '') . '/login';
$signupUrl = ($base !== '' ? $base : '') . '/signup';
$requestedPath = $_SESSION['redirect_after_login'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Non authentifié — MediBooking</title>
    <style>
        :root {
            --bg: #f4f8fb;
            --card: #ffffff;
            --text: #0f2942;
            --muted: #52677a;
            --accent: #0284c7;
            --accent-hover: #0369a1;
            --border: #dbe7f0;
            --badge-bg: #e0f2fe;
            --badge-text: #0369a1;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .card {
            width: 100%;
            max-width: 480px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 36px 32px;
            box-shadow: 0 12px 30px rgba(15, 41, 66, 0.06);
            text-align: center;
        }

        .badge {
            display: inline-block;
            background: var(--badge-bg);
            color: var(--badge-text);
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.04em;
            padding: 6px 12px;
            border-radius: 999px;
            margin-bottom: 16px;
        }

        h1 {
            font-size: 1.65rem;
            margin-bottom: 10px;
        }

        p {
            color: var(--muted);
            line-height: 1.55;
            font-size: 0.96rem;
            margin-bottom: 26px;
        }

        .actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 136px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            line-height: 1.2;
            padding: 11px 18px;
            border-radius: 8px;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
        }

        .btn-secondary {
            background: #ffffff;
            color: var(--text);
            border-color: var(--border);
        }

        .btn-secondary:hover {
            background: #f8fafc;
            border-color: #c5d6e4;
        }
    </style>
</head>

<body>
    <main class="card" role="main">
        <span class="badge">NON AUTHENTIFIÉ</span>
        <h1>Vous n'êtes pas connecté</h1>
        <p>
            Veuillez vous connecter à votre compte MediBooking pour accéder à cette page ou effectuer cette action.
        </p>
        <div class="actions">
            <a class="btn btn-primary" href="<?= htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8') ?>">Se connecter</a>
            <a class="btn btn-secondary" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8') ?>">Retour à l'accueil</a>
            <a class="btn btn-secondary" href="<?= htmlspecialchars($signupUrl, ENT_QUOTES, 'UTF-8') ?>">Créer un compte</a>
        </div>
    </main>
</body>

</html>