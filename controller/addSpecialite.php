<?php

header('Content-Type: application/json');
include_once '../racine.php';
include_once RACINE . '/services/SpecialiteService.php';

require_once __DIR__ . '/auth_guard.php';
requireAdminRole();
requirePostRequest();

if (empty($_POST['nom'])) {
    echo json_encode(['success' => false, 'message' => 'Le nom de la spécialité est requis.']);
    exit;
}

$nom = trim($_POST['nom']);
$ss = new SpecialiteService();

try {
    if ($ss->findByNom($nom) != null) {
        echo json_encode(['success' => false, 'message' => 'Cette spécialité existe déjà.']);
        exit;
    }

    $ss->create(new Specialite(0, $nom));
echo json_encode(['success' => true, 'message' => 'Spécialité ajoutée avec succès.', 'id' => $ss->findByNom($nom)->getId()]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}

