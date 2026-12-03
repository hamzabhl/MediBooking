<?php

// include_once '../racine.php';
include_once __DIR__ . '/../racine.php';
include_once RACINE . '/services/RdvService.php';

session_start();
header('Content-Type: application/json');

// Check if user is authenticated and authorized
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['medecin', 'patient'])) {
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit;
}

// Validate POST parameters
if (!isset($_POST['rdv_id'], $_POST['action'])) {
    echo json_encode(['success' => false, 'message' => 'Paramètres manquants']);
    exit;
}

$rdvId = intval($_POST['rdv_id']);
$action = $_POST['action'];

// Validate action
$allowedStatuses = ['valide', 'refuse', 'annule'];
if (!in_array($action, $allowedStatuses)) {
    echo json_encode(['success' => false, 'message' => 'Action invalide']);
    exit;
}

try {
    $rdvService = new RdvService();
    $rdvExists = $rdvService->findById($rdvId);

    if (!$rdvExists) {
        echo json_encode(['success' => false, 'message' => 'Rendez-vous introuvable']);
        exit;
    }

    $updated = $rdvService->updateEtat($rdvId, $action);

    if ($updated) {
        echo json_encode(['success' => true, 'message' => 'Statut du rendez-vous mis à jour']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Échec de la mise à jour']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
