<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../controller/auth_guard.php'; // adjust path to match where auth_guard.php sits

if ($_SESSION['code'] !== 'valid') {
    header('Location: ' . $base_url.'403');
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Nouveau mot de passe - MediBooking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon and CSS -->
    <link rel="icon" type="image/png" href="<?= $baseUrl ?>/img/stethoscope(1).png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #e6f0fa;
        }

        .page-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .form-label {
            color: #004080;
        }

        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background-color: #1e40af;
        }

        footer {
            background-color: #0f172a;
            color: white;
            font-size: 0.9rem;
        }

        .input-group-text {
            background-color: #f0f0f0;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="page-wrapper">

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg shadow-sm" style="background-color: #ffffffcc;">
            <div class="container">
                <a class="navbar-brand text-primary fw-bold" href="<?= $baseUrl ?>/">
                    <img src="<?= $baseUrl ?>/img/stethoscope(1).png" alt="logo"
                        style="width: 28px; height: 28px; margin-right: 8px;">
                    MediBooking
                </a>
            </div>
        </nav>

        <!-- Form Section -->
        <div class="main-content">
            <div class="col-md-6 col-lg-5">
                <div class="card p-4 bg-white">
                    <h3 class="text-center text-primary mb-4">Nouveau mot de passe</h3>
                    <form method="post" action="<?= $baseUrl ?>/password-controller">
                        <input type="hidden" name="action" value="reset_password">

                        <div class="mb-3">
                            <label for="password" class="form-label">Nouveau mot de passe</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" required>
                                <span class="input-group-text" onclick="togglePassword('password', this)">
                                    <i class="bi bi-eye-fill"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_password"
                                    name="confirm_password" required>
                                <span class="input-group-text" onclick="togglePassword('confirm_password', this)">
                                    <i class="bi bi-eye-fill"></i>
                                </span>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary">Réinitialiser le mot de passe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="text-center py-3">
            <p class="mb-0 text-light">&copy; <?= date('Y') ?> MediBooking. Tous droits réservés.</p>
        </footer>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Toggle Password Visibility -->
    <script>
        function togglePassword(id, el) {
            const input = document.getElementById(id);
            const icon = el.querySelector('i');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("bi-eye-fill");
                icon.classList.add("bi-eye-slash-fill");
            } else {
                input.type = "password";
                icon.classList.remove("bi-eye-slash-fill");
                icon.classList.add("bi-eye-fill");
            }
        }
    </script>

    <!-- Alert Handler -->
    <?php if (isset($_SESSION['alert'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                Swal.fire({
                    icon: <?= json_encode($_SESSION['alert']['type']) ?>,
                    title: <?= json_encode($_SESSION['alert']['title']) ?>,
                    text: <?= json_encode($_SESSION['alert']['message']) ?>,
                    confirmButtonColor: '#198754'
                });
            });
        </script>
        <?php unset($_SESSION['alert']); endif; ?>

</body>

</html>