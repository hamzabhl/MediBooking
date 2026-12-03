<?php
session_start();
require_once __DIR__ . '/auth_guard.php';
requireAdminRole();

header('Content-Type: application/json; charset=utf-8');

include_once __DIR__ . '/../racine.php';
include_once RACINE . '/services/UserService.php';
include_once RACINE . '/services/MedecinService.php';

// 2. Enforce POST method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ]);
    exit;
}

// 3. Read and validate email from JSON payload or form-data
$rawInput = file_get_contents('php://input');
$jsonData = json_decode($rawInput, true);
$email = trim((string) ($jsonData['email'] ?? $_POST['email'] ?? ''));

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Veuillez saisir une adresse email valide.'
    ]);
    exit;
}

try {
    $us = new UserService();
    $user = $us->findByEmail($email);

    if (!$user) {
        echo json_encode([
            'success' => true,
            'found' => false,
            'message' => 'Aucun compte actif trouvé avec cet email.'
        ]);
        exit;
    }

    $userId = (int) $user->getId();
    $role = $us->getUserRole($userId);

    // Ignore admin accounts or users without a patient/medecin profile
    if ($role !== 'medecin' && $role !== 'patient') {
        echo json_encode([
            'success' => true,
            'found' => false,
            'message' => 'Aucun patient, médecin ou demande trouvé avec cet email.'
        ]);
        exit;
    }

    $initials = strtoupper(
        mb_substr(trim((string) $user->getNom()), 0, 1) .
        mb_substr(trim((string) $user->getPrenom()), 0, 1)
    );

    if ($role === 'medecin') {
        $ms = new MedecinService();
        $medecin = $ms->findById($userId);

        if (!$medecin) {
            echo json_encode([
                'success' => true,
                'found' => false,
                'message' => 'Profil médecin introuvable.'
            ]);
            exit;
        }

        $isConfirmed = (int) $medecin->getIsConfirmed() === 1;
        $type = $isConfirmed ? 'medecin' : 'demande';
        $label = $isConfirmed ? 'Médecin confirmé' : 'Demande médecin (en attente)';

        $specialiteRaw = $medecin->getSpecialite();
        $specialiteNom = is_object($specialiteRaw) ? $specialiteRaw->getNom() : (string) $specialiteRaw;

        $userPayload = [
            'id' => $userId,
            'type' => $type,
            'label' => $label,
            'initials' => $initials,
            'nom' => $medecin->getNom(),
            'prenom' => $medecin->getPrenom(),
            'email' => $medecin->getEmail(),
            'telephone' => $medecin->getTelephone(),
            'sexe' => $medecin->getSexe(),
            'dateNaissance' => $medecin->getDateNaissance(),
            'specialite' => $specialiteNom,
            'ville' => $medecin->getVille(),
            'adresse' => $medecin->getAdresse(),
            'numFix' => $medecin->getNumFix(),
            'tarif' => (int) $medecin->getTarif(),
            'is_confirmed' => (int) $medecin->getIsConfirmed(),
            'certificate_path' => $medecin->getCertificatePath()
        ];
    } else {
        $type = 'patient';
        $userPayload = [
            'id' => $userId,
            'type' => $type,
            'label' => 'Patient',
            'initials' => $initials,
            'nom' => $user->getNom(),
            'prenom' => $user->getPrenom(),
            'email' => $user->getEmail(),
            'telephone' => $user->getTelephone(),
            'sexe' => $user->getSexe(),
            'dateNaissance' => $user->getDateNaissance()
        ];
    }

    echo json_encode([
        'success' => true,
        'found' => true,
        'type' => $type,
        'user' => $userPayload
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erreur serveur lors de la recherche.'
    ]);
}