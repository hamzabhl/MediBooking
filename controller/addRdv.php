<?php
// Inclure les classes avant session_start()
include_once __DIR__ . '/../racine.php';
include_once RACINE . '/classes/User.php';
include_once RACINE . '/classes/Patient.php';
include_once RACINE . '/classes/Medecin.php';
include_once RACINE . '/classes/Rdv.php';
include_once RACINE . '/services/RdvService.php';

session_start();
if (isset($_SESSION['user']) && $_SESSION['role'] === 'patient') {
    $patientId = $_SESSION['user']->getId();
}

header('Content-Type: application/json');

require_once __DIR__ . '/auth_guard.php';

$user = $_SESSION['user'];

// Vérifier les données POST
if (!isset($_POST['medecin_id'], $_POST['date'], $_POST['heure'])) {
    echo json_encode(['success' => false, 'error' => 'Données manquantes']);
    exit;
}

$medecinId = $_POST['medecin_id'];
$date = $_POST['date'];
$heure = $_POST['heure'];

$medecin = unserialize(sprintf('O:%d:"Medecin":0:{}', strlen('Medecin')));
$medecin->setId($medecinId);

$patient = unserialize(sprintf('O:%d:"Patient":0:{}', strlen('Patient')));
$patient->setId($patientId);


// Créer le RDV
$rdv = new Rdv($date, 'valide', $heure, $medecin, $patient);

// Enregistrer le RDV
try {
    $service = new RdvService();
    if ($service->create($rdv)) {
        echo json_encode(['success' => true, 'message' => 'Rendez-vous enregistré avec succès.']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Échec d\'enregistrement']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Exception: ' . $e->getMessage()]);
}


