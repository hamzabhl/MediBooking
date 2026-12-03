<?php
include_once RACINE . '/classes/User.php';
include_once RACINE. '/classes/Patient.php';
include_once RACINE. '/services/UserService.php';
session_start();

include_once __DIR__ . '/../controller/auth_guard.php';
requirePatientRole();

// Vérification de session
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'patient') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé.']);
    exit;
}

header('Content-Type: application/json');

try {
    $patient = $_SESSION['user'];

    // Vérification des champs requis
    if (
        empty($_POST['nom']) || empty($_POST['prenom']) ||
        empty($_POST['email']) || empty($_POST['telephone'])
    ) {
        throw new Exception('Tous les champs sont requis.');
    }

    // Validation basique
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $telephone = preg_replace('/\D/', '', $_POST['telephone']);
    if (!$email) {
        throw new Exception("L'adresse email n'est pas valide.");
    }
    if (strlen($telephone) < 8) {
        throw new Exception("Le numéro de téléphone est invalide.");
    }

    // Mise à jour de l'objet
    $patient->setNom(ucwords(strtolower(trim($_POST['nom']))));
    $patient->setPrenom(ucwords(strtolower(trim($_POST['prenom']))));
    $patient->setEmail($email);
    $patient->setTelephone($telephone);

    // Mise à jour en base
    $us = new UserService();
    $us->update($patient);

    // Rafraîchir la session
    $_SESSION['user'] = $patient;

    echo json_encode([
        'success' => true,
        'message' => 'Vos informations ont été modifiées avec succès.'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}