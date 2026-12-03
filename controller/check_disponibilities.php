<?php
include_once __DIR__ . '/../racine.php';
include_once __DIR__ . '/../services/RdvService.php';
require_once __DIR__ . '/../config.php';

// Validate input
if (!isset($_GET['medecin_id']) || !is_numeric($_GET['medecin_id'])) {
    echo json_encode([]);
    exit;
}

$medecinId = intval($_GET['medecin_id']);
$rdvService = new RdvService();

// Get all valid RDVs for this doctor (only 'valide')
$rdvs = $rdvService->getRdvByMedecinId($medecinId);

// Initialize availability array
$disponibilites = [];

// Generate time slots (20-min intervals, skipping 12:00–12:40)
$creneaux = [];
for ($h = 8; $h < 17; $h++) {
    if ($h === 12) continue;
    foreach (['00', '20', '40'] as $m) {
        $creneaux[] = sprintf('%02d:%s', $h, $m);
    }
}

// Prepare the next 7 days of slots
for ($i = 0; $i < 30; $i++) {
    $date = (new DateTime("+$i days"))->format('Y-m-d');
    foreach ($creneaux as $heure) {
        $disponibilites[$date][] = [
            'heure' => $heure,
            'status' => 'free'
        ];
    }
}

// Mark 'valide' RDV slots as occupied
foreach ($rdvs as $rdv) {
    if ($rdv['etat'] !== 'valide') continue;

    $date = $rdv['date'];
    $heure = (new DateTime($rdv['heureRdv']))->format('H:i');

    if (isset($disponibilites[$date])) {
        foreach ($disponibilites[$date] as $i => $slot) {
            if ($slot['heure'] === $heure) {
                $disponibilites[$date][$i]['status'] = 'occupied';
            }
        }
    }
}

// Output the availability data as JSON
echo json_encode($disponibilites);