<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

include_once __DIR__ . '/../racine.php';
include_once RACINE . '/services/UserService.php';
include_once RACINE . '/services/MedecinService.php';

/**
 * Helper: redirect with alert
 */
function redirectWithAlert($type, $title, $message, $location = null, $oldEmail = null)
{
    global $baseUrl; // import from racine.php

    if ($location === null || $location === '') {
        $location = $baseUrl . '/login';
    }

    if (!empty($oldEmail)) {
        $_SESSION['old_email'] = $oldEmail;
    }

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
    redirectWithAlert('error', 'Champs manquants', 'Veuillez saisir votre email et mot de passe.', null, $email);
}

$us = new UserService();
$user = $us->findByEmail($email);

if (!$user) {
    redirectWithAlert('error', 'Utilisateur introuvable', 'Email ou mot de passe incorrect.', null, $email);
}

if (!password_verify($password, $user->getPassword())) {
    redirectWithAlert('error', 'Échec de connexion', 'Email ou mot de passe incorrect.', null, $email);
}

$role = $us->getUserRole($user->getId());
if (!$role) {
    redirectWithAlert('error', 'Erreur interne', 'Aucun rôle associé à cet utilisateur.', null, $email);
}

// ✅ Handle login by role
switch ($role) {
    case 'admin':
        $_SESSION['user'] = $user;
        $_SESSION['role'] = $role;
        header('Location: ' . $baseUrl . '/admin');
        exit;

    case 'medecin':
        $ms = new MedecinService();
        $medecin = $ms->findById($user->getId());

        if (!$medecin) {
            redirectWithAlert('error', 'Erreur interne', 'Compte médecin introuvable.', null, $email);
        }

        // ❌ Block unconfirmed doctors
        if ((int) $medecin->getIsConfirmed() === 0) {
            redirectWithAlert(
                'info',
                'Accès refusé',
                'Votre compte médecin n\'a pas encore été confirmé par l\'administration.',
                null,
                $email
            );
        }

        // ✅ Confirmed → allow login
        $_SESSION['user'] = $user;
        $_SESSION['role'] = $role;
        header('Location: ' . $baseUrl . '/medecin');
        exit;

    case 'patient':
        $_SESSION['user'] = $user;
        $_SESSION['role'] = $role;
        header('Location: ' . $baseUrl . '/patient');
        exit;

    default:
        redirectWithAlert('error', 'Rôle inconnu', 'Rôle utilisateur non reconnu.', null, $email);
}