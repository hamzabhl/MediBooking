<?php

include_once __DIR__ . '/../racine.php';
session_start();

if (isset($_SESSION['user']) && isset($_SESSION['role'])) {
    echo "<script>localStorage.removeItem('activeSection');</script>";
    if ($_SESSION['role'] == 'medecin')
        header('Location: medecin');
    else if ($_SESSION['role'] == 'patient')
        header('Location: patient');
    else
        header('Location: admin');
    exit();
}

$oldEmail = $_SESSION['old_email'] ?? '';
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1); ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion - MediBooking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon & Fonts -->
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
            padding: 1.5rem;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 2rem 0px;
                background-color: #e6f0fa;
            }

            .body {
                height: 100%;
                margin: 0;
                font-family: 'Inter', sans-serif;
                background-color: #e6f0fa;
            }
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

        .text-primary a {
            color: #2563eb !important;
            font-weight: 500;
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

        <!-- Main Form -->
        <div class="main-content">
            <div class="col-md-6 col-lg-5">
                <div class="card p-4 bg-white">
                    <h3 class="text-center text-primary mb-4">Connexion</h3>
                    <form action="<?= $baseUrl ?>/login-controller" method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse e-mail</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="exemple@domaine.com"
                                value="<?= htmlspecialchars($oldEmail, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="mb-1">
                            <label for="password" class="form-label">Mot de passe</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Mot de passe" required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-2 text-end" style="text-align: center;">
                            <a href="password-forgotten" class="text-decoration-none text-primary small">Mot de passe
                                oublié ?</a>
                        </div>

                        <div class="d-grid mb-2">
                            <button type="submit" class="btn btn-primary">Se connecter</button>
                        </div>
                    </form>

                    <p class="text-center mt-3 text-primary">
                        Pas encore de compte ? <a href="signup" class="text-decoration-none">S'inscrire</a>
                    </p>
                    <div class="text-center">
                        <a href="<?= $baseUrl ?>/" class="text-decoration-none text-primary">Retour à l'accueil</a>
                    </div>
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
        <?php unset($_SESSION['alert']);
    endif; ?>

    <script>
        document.getElementById("togglePassword").addEventListener("click", function () {
            const passwordInput = document.getElementById("password");
            const icon = this.querySelector("i");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                passwordInput.type = "password";
                icon.classList.replace("bi-eye-slash", "bi-eye");
            }
        });
    </script>


</body>

</html>