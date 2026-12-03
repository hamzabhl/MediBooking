<?php
include_once __DIR__ . '/../config.php';
include_once __DIR__ . '/../racine.php';
include_once RACINE.'/services/SpecialiteService.php';

require_once __DIR__ . '/auth_guard.php';
requireAdminRole();
requirePostRequest();

header('Content-Type: application/json');

$response = ["success" => false, "message" => ""];

try {
    if (!isset($_POST['id'])) {
        $response["message"] = "ID manquant";
        echo json_encode($response);
        exit;
    }

    $id = $_POST['id'];

    $service = new SpecialiteService();
    $specialite = $service->findById($id);

    if (!$specialite) {
        $response["message"] = "Spécialité introuvable";
        $response["id"] = $id;
        echo json_encode($response);
        exit;
    }

    $service->delete($specialite);

    $response["success"] = true;
    $response["message"] = "Supprimé avec succès";

} catch (Exception $e) {
    $response["message"] = "Erreur serveur";
}

echo json_encode($response);
exit;