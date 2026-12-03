<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Résultats de recherche - MediBooking</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="img/stethoscope(1).png">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #f8fafc;
                color: #1e293b;
            }
            .navbar {
                background-color: white;
                border-bottom: 1px solid #e2e8f0;
            }
            .navbar-brand {
                font-weight: 700;
                color: #2563eb !important;
            }
            .card {
                border-radius: 12px;
                box-shadow: 0 4px 16px rgba(0,0,0,0.05);
            }
            .doctor-img {
                width: 100%;
                height: 200px;
                object-fit: cover;
                border-top-left-radius: 12px;
                border-top-right-radius: 12px;
            }
        </style>
    </head>
    <body>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="../img/stethoscope(1).png" alt="stethoscope" style="width: 30px; height: 30px"> MediBooking
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link" href="login.php">Connexion</a></li>
                        <li class="nav-item"><a class="nav-link" href="signup.php">Créer un compte</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <section class="py-5">
            <div class="container">
                <h2 class="mb-4 text-center">Résultats de recherche</h2>
                <div class="row g-4">
                    <!-- Example doctor result card -->
                    <div class="col-md-4">
                        <div class="card"></div>
                    </div>
                    <!-- Repeat similar blocks dynamically -->
                </div>
            </div>
        </section>
    </body>
</html>