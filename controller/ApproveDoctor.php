<?php
require_once __DIR__ . '/auth_guard.php';

// Not logged in -> not_authenticated (401)
// Logged in, not admin -> (403)
requireAdminRole();

// Block direct GET / non-POST requests -> redirects to /405
requirePostRequest();

header('Content-Type: application/json');

include_once __DIR__ . '/../racine.php';
include_once RACINE . '/services/UserService.php';
include_once RACINE . '/services/MedecinService.php';

$response = [];

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $ms = new MedecinService();
    $us = new UserService();
    $medecin = $ms->findById($id);

    if ($medecin) {
        $medecin->setIsConfirmed(1);
        $ms->approve($medecin);
        $response = [
            'success' => true,
            'message' => 'Médecin approuvé avec succès.'
        ];
    } else {
        $response = [
            'success' => false,
            'message' => 'Médecin introuvable.'
        ];
    }
} else {
    $response = [
        'success' => false,
        'message' => 'ID manquant.'
    ];
}

echo json_encode($response);
exit;