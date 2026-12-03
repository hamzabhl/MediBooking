<?php
session_start();
include_once __DIR__ . '/../services/MedecinService.php';
header('Content-Type: application/json');

$ms = new MedecinService();
$data = json_decode(file_get_contents('php://input'), true);
$query = $data['query'] ?? '';
$city  = $data['city'] ?? '';

$results = $ms->findByNameOrSpecialty($query, $city);

$response = [];

foreach ($results as $medecin) {
    $confirmed = method_exists($medecin, 'getIsConfirmed')
        ? $medecin->getIsConfirmed()
        : (method_exists($medecin, 'isConfirmed') ? $medecin->isConfirmed() : ($medecin->isConfirmed ?? 0));

    if ((int) $confirmed !== 1) {
        continue;
    }

    $response[] = [
        'medecin_id' => $medecin->getId(),
        'nom' => $medecin->getNom(),
        'prenom' => $medecin->getPrenom(),
        'specialite' => $medecin->getSpecialite()->getNom(),
        'ville' => $medecin->getVille()
    ];
}

echo json_encode($response);