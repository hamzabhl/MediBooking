<?php
session_start();

require_once '../classes/User.php';
require_once '../classes/Medecin.php';
require_once '../classes/Patient.php';

require_once '../services/MedecinService.php';
require_once '../services/PatientService.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user']) || !isset($_SESSION['role'])) {
    echo json_encode(['error' => 'unauthorized']);
    exit;
}

$user = $_SESSION['user'];
$role = $_SESSION['role'];
$stats = [];

if ($role === 'medecin') {
    require_once '../services/MedecinService.php';
    $ms = new MedecinService();
    $stats = $ms->stats($user->getId());
} elseif ($role === 'patient') {
    require_once '../services/PatientService.php';
    $ps = new PatientService();
    $stats = $ps->stats($user->getId());
} else {
    echo json_encode(['error' => 'invalid_role']);
    exit;
}

echo json_encode($stats);