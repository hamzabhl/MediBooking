<?php

session_start();

header('Content-Type: application/json; charset=UTF-8');
ob_clean();


include_once __DIR__ . '/../config.php';
include_once RACINE . '/services/UserService.php';
include_once RACINE . '/services/PatientService.php';
include_once RACINE . '/services/MedecinService.php';
include_once RACINE . '/services/SpecialiteService.php';
include_once RACINE . '/exceptions/ValidateInput.php';

function sendResponse($success, $message)
{
    echo json_encode([
        "success" => $success,
        "message" => $message
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, "Méthode non autorisée");
}

$role = $_POST['role'] ?? null;
$nom = ucwords(strtolower(trim($_POST['nom'] ?? "")));
$prenom = ucwords(strtolower(trim($_POST['prenom'] ?? "")));
$email = trim($_POST['email'] ?? "");
$telephone = trim($_POST['telephone'] ?? "");
$sexe = trim($_POST['sexe'] ?? "");
$dateNaissance = trim($_POST['dateNaissance'] ?? "");
$passwordRaw = $_POST['password'] ?? "";
$password = password_hash($passwordRaw, PASSWORD_DEFAULT);

if (!$role || !$nom || !$prenom || !$email || !$telephone || !$dateNaissance) {
    sendResponse(false, "Veuillez remplir tous les champs obligatoires.");
}

if (!preg_match('/^\d{10}$/', $telephone)) {
    sendResponse(false, "Le numéro doit contenir exactement 10 chiffres.");
}

$us = new UserService();
$old = $us->findByEmail($email);
if ($old) {
    sendResponse(false, "Cet email existe déjà.");
}

if ($role === "patient") {

    $ps = new PatientService();

    $patient = new Patient(
        $nom,
        $prenom,
        $email,
        $telephone,
        $sexe,
        $dateNaissance,
        $password,
        0
    );

    try {
        validatePatient($patient);
        $ps->create($patient);
        sendResponse(true, "Inscription patient réussie.");
    } catch (ValidationException $e) {
        sendResponse(false, $e->getMessage());
    } catch (Exception $e) {
        if ($e->getMessage() === "duplicate_email") {
            sendResponse(false, "Cet email existe déjà.");
        } else {
            sendResponse(false, "Erreur serveur, veuillez réessayer.");
        }
    }
}

// if ($role === "medecin") {

//     $adresse = trim($_POST['adresse'] ?? "");
//     $ville = trim($_POST['ville'] ?? "");
//     $numFix = trim($_POST['numFix'] ?? "");
//     $tarif = $_POST['tarif'] ?? 0;
//     $specialite_id = $_POST['specialite_id'] ?? null;

//     if (!$specialite_id) {
//         sendResponse(false, "Spécialité invalide.");
//     }

//     if ($adresse === "" || $ville === "" || $tarif === "") {
//         sendResponse(false, "Veuillez remplir tous les champs obligatoires du médecin.");
//     }

//     if (!isset($_FILES["certificate"]) || $_FILES["certificate"]["error"] !== UPLOAD_ERR_OK) {
//         sendResponse(false, "Certificat obligatoire.");
//     }

//     $allowed = ['pdf', 'jpg', 'jpeg', 'png'];

//     $ext = strtolower(pathinfo($_FILES["certificate"]["name"], PATHINFO_EXTENSION));

//     if (!in_array($ext, $allowed)) {
//         sendResponse(false, "Type de fichier non autorisé.");
//     }

//     $uploadDir = "../uploads/";
//     if (!is_dir($uploadDir)) {
//         mkdir($uploadDir, 0777, true);
//     }

//     $filename = time() . "_" . preg_replace("/[^a-zA-Z0-9._]/", "_", $_FILES["certificate"]["name"]);
//     $destination = $uploadDir . $filename;

//     if (!move_uploaded_file($_FILES["certificate"]["tmp_name"], $destination)) {
//         sendResponse(false, "Erreur lors du téléchargement du certificat.");
//     }

//     $ss = new SpecialiteService();
//     $specialite = $ss->findById($specialite_id);

//     if (!$specialite) {
//         sendResponse(false, "Spécialité introuvable.");
//     }

//     $medecin = new Medecin(
//         $nom,
//         $prenom,
//         $email,
//         $telephone,
//         $sexe,
//         $dateNaissance,
//         $password,
//         $adresse,
//         $ville,
//         $tarif,
//         $numFix,
//         $specialite,
//         0, // isConfirmed
//         "uploads/" . $filename,
//         0  // isDeleted
//     );

//     $ms = new MedecinService();
//     try {
//         validateMedecin($medecin);
//         $ms->create($medecin);
//         sendResponse(true, "Inscription médecin réussie. En attente de validation.");
//     } catch (Exception $e) {
//         if ($e->getMessage() === "duplicate_email") {
//             sendResponse(false, "Cet email existe déjà.");
//         } else {
//             sendResponse(false, "Erreur serveur, veuillez réessayer.");
//         }
//     }
// }


if ($role === "medecin") {

    $adresse       = trim($_POST['adresse'] ?? "");
    $ville         = trim($_POST['ville'] ?? "");
    $numFix        = trim($_POST['numFix'] ?? "");
    $tarif         = trim((string) ($_POST['tarif'] ?? ""));
    $specialite_id = $_POST['specialite_id'] ?? null;

    if (empty($specialite_id)) {
        sendResponse(false, "Spécialité invalide.");
    }

    if ($adresse === "" || $ville === "" || $tarif === "") {
        sendResponse(false, "Veuillez remplir tous les champs obligatoires du médecin.");
    }

    if (!isset($_FILES["certificate"]) || $_FILES["certificate"]["error"] !== UPLOAD_ERR_OK) {
        sendResponse(false, "Certificat obligatoire.");
    }

    // Check real MIME type in addition to file extension
    $allowedExts  = ['pdf', 'jpg', 'jpeg', 'png'];
    $allowedMimes = [
        'application/pdf',
        'image/jpeg',
        'image/png',
    ];

    $ext = strtolower(pathinfo($_FILES["certificate"]["name"], PATHINFO_EXTENSION));
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($_FILES["certificate"]["tmp_name"]);

    if (!in_array($ext, $allowedExts, true) || !in_array($mimeType, $allowedMimes, true)) {
        sendResponse(false, "Type de fichier non autorisé.");
    }

    $ss = new SpecialiteService();
    $specialite = $ss->findById($specialite_id);

    if (!$specialite) {
        sendResponse(false, "Spécialité introuvable.");
    }

    $uploadDir = __DIR__ . "/../uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $safeBaseName = preg_replace("/[^a-zA-Z0-9._-]/", "_", basename($_FILES["certificate"]["name"]));
    $filename     = time() . "_" . bin2hex(random_bytes(4)) . "_" . $safeBaseName;
    $destination  = $uploadDir . $filename;

    $medecin = new Medecin(
        $nom,
        $prenom,
        $email,
        $telephone,
        $sexe,
        $dateNaissance,
        $password,
        $adresse,
        $ville,
        (float) $tarif,
        $numFix,
        $specialite,
        0, // isConfirmed
        "uploads/" . $filename,
        0  // isDeleted
    );

    $ms = new MedecinService();

    try {
        validateMedecin($medecin);

        if (!move_uploaded_file($_FILES["certificate"]["tmp_name"], $destination)) {
            sendResponse(false, "Erreur lors du téléchargement du certificat.");
        }

        $ms->create($medecin);
        sendResponse(true, "Inscription médecin réussie. En attente de validation.");
    } catch (ValidationException $e) {
        sendResponse(false, $e->getMessage());
    } catch (Exception $e) {
        if (is_file($destination)) {
            @unlink($destination);
        }

        if ($e->getMessage() === "duplicate_email") {
            sendResponse(false, "Cet email existe déjà.");
        } else {
            sendResponse(false, "Erreur serveur, veuillez réessayer.");
        }
    }
}

sendResponse(false, "Rôle invalide.");
