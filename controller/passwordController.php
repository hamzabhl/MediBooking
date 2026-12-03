<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../racine.php';
require_once RACINE . '/services/UserService.php';
require_once RACINE . '/services/MailService.php';
require_once RACINE . '/connexion/Connexion.php';
// require_once RACINE . '/auth_guard.php';
require_once __DIR__ . '/auth_guard.php';

$pdo = new Connexion();
$us = new UserService();
$action = isset($_POST['action']) ? $_POST['action'] : null;

/**
 * Validates password strength and returns an array of French error messages.
 * An empty array means the password passed all checks.
 *
 * @return string[]
 */
function validatePasswordStrength(string $password): array
{
    $errors = [];

    if (mb_strlen($password, 'UTF-8') < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères, une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial (ex. !@#$%).';
    } else if (mb_strlen($password, 'UTF-8') > 20) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères, une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial (ex. !@#$%).';
    } else if (!preg_match('/[A-Z]/u', $password)) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères, une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial (ex. !@#$%).';
    } else if (!preg_match('/[a-z]/u', $password)) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères, une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial (ex. !@#$%).';
    } else if (!preg_match('/\d/u', $password)) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères, une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial (ex. !@#$%).';
    } else if (!preg_match('/[^A-Za-z0-9]/u', $password)) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères, une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial (ex. !@#$%).';
    }

    return $errors;
}

if ($action === 'send_code') {
    $email = isset($_POST['email']) ? $_POST['email'] : null;

    if ($email && ($user = $us->findByEmail($email))) {
        $resetCode = rand(100000, 999999);

        $_SESSION['reset_code'] = $resetCode;
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_user_id'] = $user->getId();
        $_SESSION['reset_expires'] = time() + 300;

        if (sendVerificationEmail($email, $resetCode)) {
            $_SESSION['alert'] = [
                'type' => 'success',
                'title' => 'Code envoyé',
                'message' => "Si cet email exist, un code de vérification a été envoyé!"
            ];
            header("Location: " . $baseUrl . "/verify-code");
            exit;
        } else {
            $_SESSION['alert'] = [
                'type' => 'error',
                'title' => "Échec d'envoi",
                'message' => "Impossible d'envoyer le code de vérification à $email"
            ];
            header("Location: " . $baseUrl . "/password-forgotten");
            exit;
        }
    } else {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Code envoyé',
            'message' => "Si cet email exist, un code de vérification a été envoyé!"
        ];
        header("Location: " . $baseUrl . "/verify-code");
        exit;
    }

} elseif ($action === 'verify_code') {
    $inputCode = isset($_POST['code']) ? $_POST['code'] : null;
    $storedCode = isset($_SESSION['reset_code']) ? $_SESSION['reset_code'] : null;
    $expiresAt = isset($_SESSION['reset_expires']) ? $_SESSION['reset_expires'] : 0;

    if (!isset($inputCode) || trim($inputCode) === '') {
        $_SESSION['alert'] = [
            'type' => 'warning',
            'title' => 'Code requis',
            'message' => "Veuillez saisir le code de vérification."
        ];
        header("Location: " . $baseUrl . "/verify-code");
        exit;
    }

    if (time() > $expiresAt) {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Code expiré',
            'message' => "Le code de vérification a expiré. Veuillez recommencer."
        ];
        header("Location: " . $baseUrl . "/password-forgotten");
        exit;
    }

    if (trim($inputCode) !== trim($storedCode)) {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Code incorrect',
            'message' => "Le code saisi est invalide. Vérifiez et réessayez."
        ];
        header("Location: " . $baseUrl . "/verify-code");
        exit;
    }

    // Code is valid
    $_SESSION['code'] = 'valid';
    header("Location: " . $baseUrl . "/reset-password");
    exit;

} elseif ($action === 'reset_password') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $email = $_SESSION['reset_email'] ?? null;
    $id = $_SESSION['reset_user_id'] ?? null;

    if ($password === '' || $confirm_password === '') {
        $_SESSION['password'] = $password;
        $_SESSION['confirm_password'] = $confirm_password;
        $_SESSION['alert'] = [
            'type' => 'warning',
            'title' => 'Champs manquants',
            'message' => "Veuillez remplir tous les champs requis."
        ];
        header("Location: " . $baseUrl . "/reset-password");
        exit;
    }

    if ($password !== $confirm_password) {
        $_SESSION['password'] = $password;
        $_SESSION['confirm_password'] = $confirm_password;
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Erreur de confirmation',
            'message' => "Les mots de passe ne correspondent pas."
        ];
        header("Location: " . $baseUrl . "/reset-password");
        exit;
    }

    $passwordErrors = validatePasswordStrength($password);
    if (!empty($passwordErrors)) {
        $_SESSION['password'] = $password;
        $_SESSION['confirm_password'] = $confirm_password;
        $_SESSION['alert'] = [
            'type' => 'warning',
            'title' => 'Mot de passe trop faible',
            'message' => implode(' ', $passwordErrors)
        ];
        header("Location: " . $baseUrl . "/reset-password");
        exit;
    }

    if (isset($email, $id)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $us->updatePassword($id, $email, $hashedPassword);

        unset($_SESSION['reset_code'], $_SESSION['reset_email'], $_SESSION['reset_user_id'], $_SESSION['reset_expires'], $_SESSION['code'], $_SESSION['password'], $_SESSION['confirm_password']);

        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Mot de passe modifié',
            'message' => "Votre mot de passe a été mis à jour avec succès."
        ];
        header("Location: " . $baseUrl . "/login");
        exit;
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Erreur',
            'message' => "Impossible de récupérer les informations nécessaires à la mise à jour."
        ];
        header("Location: " . $baseUrl . "/password-forgotten");
        exit;
    }
} else {
    $_SESSION['alert'] = [
        'type' => 'error',
        'title' => 'Action invalide',
        'message' => "Aucune action valide n'a été détectée."
    ];
    header("Location: " . $baseUrl . "/login");
    exit;
}