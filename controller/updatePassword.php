<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once __DIR__ . '/../racine.php';
include_once RACINE . '/classes/User.php';
include_once RACINE . '/classes/Medecin.php';   // required for unserialize
include_once RACINE . '/classes/Patient.php';   // optional if patients can log in
include_once RACINE . '/services/UserService.php';


session_start();
// require_once __DIR__ . '/auth_guard.php';
// requirePatientOrDoctorRole();

// Vérifie l'authentification
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['patient', 'medecin'])) {
    sendResponse(false, 'Accès refusé. Vous devez être connecté!');
    // echo json_encode(['success' => false, 'message' => 'Accès refusé. Vous devez être connecté!']);
    // exit;
}



$user = $_SESSION['user'];
$role = $_SESSION['role'];

// Vérifie les données POST
if (!isset($_POST['currentPassword'], $_POST['newPassword'], $_POST['confirmNewPassword'])) {
    sendResponse(false, 'Tous les champs sont requis!');
    // echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis!']);
    // exit;
}

$currentPassword = $_POST['currentPassword'];
$newPassword = $_POST['newPassword'];
$confirmNewPassword = $_POST['confirmNewPassword'];

// Vérifie le mot de passe actuel
if (!password_verify($currentPassword, $user->getPassword())) {
    sendResponse(false, 'Le mot de passe actuel est incorrect!');
    // echo json_encode(['success' => false, 'message' => 'Le mot de passe actuel est incorrect!']);
    // exit;
}

// Vérifie la confirmation
if ($newPassword !== $confirmNewPassword) {
    sendResponse(false, 'Les nouveaux mots de passe ne correspondent pas!');
    // echo json_encode(['success' => false, 'message' => 'Les nouveaux mots de passe ne correspondent pas!']);
    // exit;
}

// Force minimale : 8 caractères, une lettre et un chiffre
if (strlen($newPassword) < 8 || !preg_match('/[A-Za-z]/', $newPassword) || !preg_match('/[0-9]/', $newPassword)) {
    sendResponse(false, 'Le mot de passe doit contenir au moins 8 caractères, une lettre et un chiffre!');
    // echo json_encode(['success' => false, 'message' => 'Le mot de passe doit contenir au moins 8 caractères, une lettre et un chiffre!']);
    // exit;
}

// Mise à jour
$userService = new UserService();
$hashed = password_hash($newPassword, PASSWORD_DEFAULT);

if ($userService->updatePassword($user->getId(), $user->getEmail(), $hashed)) {
    $user->setPassword($hashed);
    $_SESSION['user'] = $user;

    sendResponse(true, 'Mot de passe mis à jour avec succès');
    // echo json_encode(['success' => true, 'message' => 'Mot de passe mis à jour avec succès']);
    // exit;
} else {
    sendResponse(false, 'Erreur lors de la mise à jour du mot de passe!');
    // echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour du mot de passe!']);
    // exit;
}

// function sendResponse($success, $message) {
//     echo json_encode([
//         'success' => $success,
//         $success ? 'message' : 'message' => $message,
//         'section' => $section
//     ]);
//     exit;
// }
function sendResponse($success, $message) {
    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);
    exit;
}