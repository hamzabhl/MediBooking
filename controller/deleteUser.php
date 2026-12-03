<?php
header('Content-Type: application/json');

include_once '../racine.php';
include_once RACINE.'/classes/User.php';
include_once RACINE.'/services/UserService.php';

$response = [];

if (isset($_GET['id'])) {
    $us = new UserService();
    $user = $us->findById($_GET['id']);

    if ($user) {
        $us->delete($user);
        $response = [
            'success' => true,
            'message' => 'Utilisateur supprimé avec succès.'
        ];
    } else {
        $response = [
            'success' => false,
            'message' => 'Utilisateur introuvable.'
        ];
    }
} else {
    $response = [
        'success' => false,
        'message' => 'ID non spécifié.'
    ];
}

echo json_encode($response);
exit;