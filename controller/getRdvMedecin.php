<?php
session_start();
header('Content-Type: application/json');

include_once '../services/RdvService.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'medecin') {
    echo json_encode(['success' => false, 'error' => 'Accès refusé']);
    exit;
}

$medecinId = $_SESSION['user']->getId();

$service = new RdvService();
$data = $service->getRdvByMedecinId($medecinId);

echo json_encode(['success' => true, 'rdvs' => $data]);