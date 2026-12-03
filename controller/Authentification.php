<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-error.log');

include_once '../racine.php';
include_once RACINE . '/services/UserService.php';
include_once RACINE . '/services/MedecinService.php';

/**
 * Helper: redirect with alert
 */
function redirectWithAlert($type, $title, $message, $location = '../views/login.php')
{
    $_SESSION['alert'] = [
        'type' => $type,
        'title' => $title,
        'message' => $message
    ];
    header("Location: $location");
    exit;
}

// ✅ Validate input
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithAlert('error', 'Méthode invalide', 'Requête non autorisée.');
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    redirectWithAlert('error', 'Champs manquants', 'Veuillez saisir votre email et mot de passe.');
}

// ✅ Check user existence
$us = new UserService();
$user = $us->findByEmail($email);

if (!$user) {
    redirectWithAlert('error', 'Utilisateur introuvable', 'Email ou mot de passe incorrect.');
}

// ✅ Verify password
if (!password_verify($password, $user->getPassword())) {
    redirectWithAlert('error', 'Échec de connexion', 'Email ou mot de passe incorrect.');
}

// ✅ Determine role
$role = $us->getUserRole($user->getId());
if (!$role) {
    redirectWithAlert('error', 'Erreur interne', 'Aucun rôle associé à cet utilisateur.');
}

// ✅ Handle login by role
switch ($role) {
    case 'admin':
        $_SESSION['user'] = $user;
        $_SESSION['role'] = $role;
        header('Location: ../views/admin/Admin.php');
        exit;

    case 'medecin':
        $ms = new MedecinService();
        $medecin = $ms->findById($user->getId());

        if (!$medecin) {
            redirectWithAlert('error', 'Erreur interne', 'Compte médecin introuvable.');
        }

        // ❌ Block unconfirmed doctors
        if ((int) $medecin->getIsConfirmed() === 0) {
            redirectWithAlert(
                'info',
                'Accès refusé',
                'Votre compte médecin n\'a pas encore été confirmé par l\'administration.'
            );
        }

        // ✅ Confirmed → allow login
        $_SESSION['user'] = $user;
        $_SESSION['role'] = $role;
        header('Location: ../views/Medecin/Medecin.php');
        exit;

    case 'patient':
        $_SESSION['user'] = $user;
        $_SESSION['role'] = $role;
        header('Location: ../views/Patient/Patient.php');
        exit;

    default:
        redirectWithAlert('error', 'Rôle inconnu', 'Rôle utilisateur non reconnu.');
}
