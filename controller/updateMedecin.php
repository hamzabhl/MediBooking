<?php
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

// include_once './racine.php';
// require_once __DIR__ . '/../../vendor/autoload.php';
include_once __DIR__ . '/../racine.php';
require_once __DIR__ . '/../vendor/autoload.php';

include_once RACINE . '/services/RdvService.php';
include_once RACINE . '/services/MedecinService.php';
include_once RACINE . '/classes/Medecin.php';
include_once RACINE . '/classes/User.php';

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'medecin') {
    echo json_encode(['success' => false, 'message' => 'Accès refusé.']);
    exit;
}

$service = new MedecinService();
$medecin = $service->findById($_SESSION['user']->getId());

if (!$medecin) {
    echo json_encode(['success' => false, 'message' => 'Médecin introuvable.']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data && !empty($_POST)) {
    $data = $_POST;
}
if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Aucune donnée reçue.']);
    exit;
}

// Validation
$requiredFields = [/*'nom', 'prenom', */ 'email', 'telephone', 'adresse', 'numFix', 'ville', 'tarif'];
foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        echo json_encode(['success' => false, 'message' => "Le champ '$field' est requis."]);
        exit;
    }
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Adresse e-mail invalide.']);
    exit;
}

foreach (['telephone', 'numFix'] as $telField) {
    if (!preg_match('/^\d{10}$/', $data[$telField])) {
        echo json_encode(['success' => false, 'message' => "Le champ $telField est invalide."]);
        exit;
    }
}

if (!is_numeric($data['tarif']) || $data['tarif'] < 0) {
    echo json_encode(['success' => false, 'message' => 'Tarif invalide.']);
    exit;
}

// Mise à jour
try {
    $medecin->setEmail(trim($data['email']));
    $medecin->setTelephone(trim($data['telephone']));
    $medecin->setAdresse(trim($data['adresse']));
    $medecin->setNumFix(trim($data['numFix']));
    $medecin->setVille(trim($data['ville']));
    $medecin->setTarif($data['tarif']);

    $service->update($medecin);
    $_SESSION['user'] = $medecin;

    echo json_encode(['success' => true, 'message' => 'Vos informations ont été mises à jour avec succès.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur serveur : ' . $e->getMessage()]);
}
