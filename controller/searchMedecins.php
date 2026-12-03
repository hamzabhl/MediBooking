<?php

header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once __DIR__ . '/../services/MedecinService.php';

try {
    // Decode JSON input (from fetch)
    $data = json_decode(file_get_contents("php://input"), true);
    $query = trim($data['query'] ?? '');
    $city  = trim($data['city'] ?? '');

    // ✅ Handle empty search input (no query & no city)
    if ($query === '' && $city === '') {
        echo json_encode([
            'message' => 'Veuillez saisir un nom, une spécialité ou une ville avant de rechercher!'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $ms = new MedecinService();
    $medecins = $ms->findByNameOrSpecialty($query, $city);

    $results = [];
    foreach ($medecins as $medecin) {
        if ((int)$medecin->getIsConfirmed() === 1) {
            $results[] = [
                'nom'        => htmlspecialchars($medecin->getNom()),
                'prenom'     => htmlspecialchars($medecin->getPrenom()),
                'email'      => htmlspecialchars($medecin->getEmail()),
                'specialite' => htmlspecialchars($medecin->getSpecialite() ? $medecin->getSpecialite()->getNom() : ''),
                'ville'      => htmlspecialchars($medecin->getVille()),
                'tarif'      => htmlspecialchars($medecin->getTarif()),
                'medecin_id' => $medecin->getId(),
            ];
        }
    }

    // ✅ If no results found, return message
    if (empty($results)) {
        echo json_encode([
            'message' => 'Aucun médecin trouvé!'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode($results, JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
