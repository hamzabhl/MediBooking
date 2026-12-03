<?php
include_once __DIR__ . '/../racine.php';
error_reporting(E_ALL);
ini_set('display_errors', 1); ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Inscription - MediBooking</title>
    <link rel="icon" type="image/png" href="<?= $baseUrl ?>/img/stethoscope(1).png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #d8dee9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: white;
            border-bottom: 1px solid #e2e8f0;
            padding-left: 50px;
        }

        .navbar-brand {
            font-weight: 700;
            color: #2563eb !important;
        }

        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 2rem;
            padding: 2rem;
        }

        .container-box {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            max-width: 350px;
            width: 100%;
        }

        .form-box {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            max-width: 700px;
            width: 100%;

            display: flex;
            flex-direction: column;
            justify-content: center;
            /* centers content vertically */
        }

        .form-label {
            margin: 0rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #003366;
            text-align: center;
        }

        .subtitle {
            color: #6c757d;
            text-align: center;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        .role-card {
            border: 2px solid transparent;
            border-radius: 20px;
            background-color: #f8fbff;
            padding: 0.75rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
        }

        .role-card:hover,
        .role-card.active {
            border-color: #007bff;
            background-color: #e6f3ff;
        }

        .role-card img {
            width: 50px;
            height: 50px;
            margin-right: 1rem;
            border-radius: 50%;
        }

        .role-card h5 {
            margin: 0;
            font-size: 1rem;
            color: #0056b3;
        }

        .role-card p {
            margin: 0;
            font-size: 0.7rem;
            color: #6c757d;
        }

        .form-section {
            display: none;
        }

        .form-section.active {
            display: block;
        }

        .footer-link {
            text-align: center;
            font-size: 0.8rem;
            margin-top: 1.5rem;
        }

        .footer-link a {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }

        footer {
            background-color: #1e293b;
            color: white;
        }

        .btn-primary {
            padding: 0.6rem;
            font-weight: 600;
            font-size: 1rem;
        }

        select.form-control,
        input.form-control {
            font-size: 0.9rem;
        }

        .row.mb-2>div {
            margin-bottom: 0.5rem;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand text-white fw-bold" href="<?= $baseUrl ?>/">
                <img src="<?= $baseUrl ?>/img/stethoscope(1).png" alt="stethoscope" style="width: 30px; height: 30px"> MediBooking
            </a>
        </div>
    </nav>

    <div class="main-container align-items-stretch">
        <div class="container-box">
            <div>
                <div class="title">Inscrivez-vous</div>
                <div class="subtitle">Veuillez choisir votre rôle<br>Rejoignez notre communauté</div>

                <div class="role-card d-flex align-items-center active" onclick="showForm('patient')">
                    <img src="<?= $baseUrl ?>/img/patient.png" alt="Patient" />
                    <div>
                        <h5><i class="bi bi-person-fill"></i> Patient</h5>
                        <p>Accéder facilement à vos rendez-vous et bénéficier d’un suivi médical personnalisé</p>
                    </div>
                </div>

                <div class="role-card d-flex align-items-center" onclick="showForm('medecin')">
                    <img src="<?= $baseUrl ?>/img/doctor.png" alt="Soignant" />
                    <div>
                        <h5><i class="bi bi-stethoscope"></i> Soignant</h5>
                        <p>Offrir des soins de qualité et faciliter la gestion de vos rendez-vous avec vos patients</p>
                    </div>
                </div>

                <div class="footer-link">
                    Vous avez un compte ? <a href="login">s'authentifier</a><br />
                    <a href="/">Acceuil</a>
                </div>
            </div>
        </div>

        <div class="form-box py-auto">
            <form id="formPatient" class="form-section active" enctype="multipart/form-data">
                <!-- <form id="formMedecin" class="form-section" enctype="multipart/form-data"> -->
                <input type="hidden" name="role" value="patient">
                <div class="row mb-2">
                    <div class="col-md-4">
                        <label class="form-label">Nom</label>
                        <input type="text" class="form-control" name="nom" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Prénom</label>
                        <input type="text" class="form-control" name="prenom" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Téléphone</label>
                        <input type="text" class="form-control" name="telephone" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sexe</label>
                        <select class="form-control" name="sexe" required>
                            <option value="">Sélectionnez</option>
                            <option value="Homme">Homme</option>
                            <option value="Femme">Femme</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date de naissance</label>
                        <input type="date" class="form-control" name="dateNaissance" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mot de passe</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password" placeholder="********" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirmation de mot de passe</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="********" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary">S'inscrire</button>
                </div>
            </form>

            <?php
            include_once './services/SpecialiteService.php';
            $ss = new SpecialiteService();
            $specialites = $ss->findAll();
            ?>
            <form id="formMedecin" class="form-section" enctype="multipart/form-data">
                <input type="hidden" name="role" value="medecin">
                <div class="row mb-2">
                    <div class="col-md-4"><label class="form-label">Nom</label><input type="text" class="form-control" name="nom" required></div>
                    <div class="col-md-4"><label class="form-label">Prénom</label><input type="text" class="form-control" name="prenom" required></div>
                    <div class="col-md-4"><label class="form-label">Sexe</label>
                        <select class="form-control" name="sexe" required>
                            <option value="">Sélectionnez</option>
                            <option value="Homme">Homme</option>
                            <option value="Femme">Femme</option>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label">Date de naissance</label><input type="date" class="form-control" name="dateNaissance" required></div>
                    <div class="col-md-4"><label class="form-label">Téléphone</label><input type="text" class="form-control" name="telephone" required></div>
                    <div class="col-md-4">
                        <label class="form-label">Tarif</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="tarif" required>
                            <span class="input-group-text">MAD</span>
                        </div>
                    </div>
                    <div class="col-md-4"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div>
                    <div class="col-md-4"><label class="form-label">Adresse</label><input type="text" class="form-control" name="adresse" required></div>
                    <div class="col-md-4"><label class="form-label">Ville</label><input type="text" class="form-control" name="ville" required></div>
                    <div class="col-md-4"><label class="form-label">Numéro Fixe</label><input type="text" class="form-control" name="numFix" required></div>
                    <div class="col-md-4"><label class="form-label">Spécialité</label>
                        <select name="specialite_id" class="form-control" required>
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($specialites as $s) { ?>
                                <option value="<?= $s->getId() ?>"><?= htmlspecialchars($s->getNom()) ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label">Certificat</label><input type="file" class="form-control" name="certificate" accept=".pdf,.jpg,.jpeg,.png" required></div>
                    <div class="col-md-6">
                        <label class="form-label">Mot de passe</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="passwordMedecin" name="password" placeholder="********" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePasswordMedecin">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirmation de mot de passe</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirmPasswordMedecin" name="confirmPassword" placeholder="********" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPasswordMedecin">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">S'inscrire</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Footer -->
    <footer class="text-center p-3">
        <p class="mb-0">&copy; 2025 MediBooking. Tous droits réservés.</p>
    </footer>

    <!-- <script>
        function showForm(type) {
            document.getElementById("formPatient").classList.remove("active");
            document.getElementById("formMedecin").classList.remove("active");
            document.querySelectorAll(".role-card").forEach(card => {
                card.classList.remove("active");
            });
            if (type === 'medecin') {
                document.getElementById("formMedecin").classList.add("active");
                document.querySelectorAll(".role-card")[1].classList.add("active");
            } else {
                document.getElementById("formPatient").classList.add("active");
                document.querySelectorAll(".role-card")[0].classList.add("active");
            }
        }

        // Ensure correct role is visually active on page load
        window.addEventListener('DOMContentLoaded', () => {
            if (document.getElementById("formPatient").classList.contains("active")) {
                document.querySelectorAll(".role-card")[0].classList.add("active");
            } else {
                document.querySelectorAll(".role-card")[1].classList.add("active");
            }
        });

        document.querySelector('input[name="tarif"]').addEventListener('input', function(e) {
            // Remove non-digit characters
            this.value = this.value.replace(/[^\d]/g, '');
        });

        // Send JSON for patient
        document.getElementById("formPatient").addEventListener("submit", async (e) => {
            e.preventDefault();
            const form = e.target;
            const data = Object.fromEntries(new FormData(form));
            const response = await fetch("../controller/SignupController.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(data)
            });
            handleResponse(await response.json());
        });

        // Send FormData for doctor (file upload)
        document.getElementById("formMedecin").addEventListener("submit", async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const response = await fetch("../controller/SignupController.php", {
                method: "POST",
                body: formData
            });
            handleResponse(await response.json());
        });

        function handleResponse(data) {
            if (data.success) {
                Swal.fire({
                        icon: "success",
                        title: "Succès",
                        text: data.message
                    })
                    .then(() => window.location.href = "../views/login.php");
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Erreur",
                    text: data.message
                });
            }
        }
    </script> -->

    <script>
        function showForm(type) {
            document.getElementById("formPatient").classList.remove("active");
            document.getElementById("formMedecin").classList.remove("active");
            document.querySelectorAll(".role-card").forEach(c => c.classList.remove("active"));

            if (type === 'medecin') {
                document.getElementById("formMedecin").classList.add("active");
                document.querySelectorAll(".role-card")[1].classList.add("active");
            } else {
                document.getElementById("formPatient").classList.add("active");
                document.querySelectorAll(".role-card")[0].classList.add("active");
            }
        }

        document.getElementById("formPatient").addEventListener("submit", async (e) => {
            e.preventDefault();

            const formData = new FormData(e.target);
            const response = await fetch("<?= $baseUrl ?>/signup-controller", {
                method: "POST",
                body: formData
            });

            const result = await response.json();
            handleResponse(result);
        });

        document.getElementById("formMedecin").addEventListener("submit", async (e) => {
            e.preventDefault();

            const formData = new FormData(e.target);
            const response = await fetch("<?= $baseUrl ?>/signup-controller", {
                method: "POST",
                body: formData
            });

            const result = await response.json();
            handleResponse(result);
        });

        function handleResponse(data) {
            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "Succès",
                    text: data.message
                }).then(() => {
                    window.location.href = "login";
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Erreur",
                    text: data.message
                });
            }
        }
    </script>

    <script>
        function togglePasswordVisibility(toggleId, inputId) {
            const toggleButton = document.getElementById(toggleId);
            const passwordInput = document.getElementById(inputId);

            toggleButton.addEventListener("click", function() {
                const icon = this.querySelector("i");
                if (passwordInput.type === "password") {
                    passwordInput.type = "text";
                    icon.classList.replace("bi-eye", "bi-eye-slash");
                } else {
                    passwordInput.type = "password";
                    icon.classList.replace("bi-eye-slash", "bi-eye");
                }
            });
        }

        togglePasswordVisibility("togglePassword", "password");
        togglePasswordVisibility("toggleConfirmPassword", "confirmPassword");
        togglePasswordVisibility("togglePasswordMedecin", "passwordMedecin");
        togglePasswordVisibility("toggleConfirmPasswordMedecin", "confirmPasswordMedecin");
    </script>


</body>

</html>