<?php

require_once __DIR__ . '/ValidationException.php';

/**
 * Validates a Patient instance and throws ValidationException on invalid input.
 *
 * @throws ValidationException
 */
function validatePatient(User $patient): void
{
    $email = trim((string) $patient->getEmail());
    if ($email === '') {
        throw new ValidationException("L'adresse e-mail est obligatoire.");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[A-Za-z0-9+_.-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/', $email)) {
        throw new ValidationException("Format d'adresse e-mail invalide !");
    }

    // Adjust getter names below if your Patient class uses getNom()/getPrenom() instead of getfName()/getlName()
    $prenom = trim((string) $patient->getPrenom());
    if ($prenom === '') {
        throw new ValidationException("Le prénom est obligatoire !");
    }

    $nom = trim((string) $patient->getNom());
    if ($nom === '') {
        throw new ValidationException("Le nom est obligatoire !");
    }

    $phone = trim((string) $patient->getTelephone());
    if ($phone === '') {
        throw new ValidationException("Le numéro de téléphone est obligatoire !");
    }
    if (!preg_match('/^(?:\+212|0)(?:6|7)[0-9]{8}$/', $phone)) {
        throw new ValidationException("Format de numéro de téléphone invalide !");
    }

    $password = (string) $patient->getPassword();
    if (trim($password) === '') {
        throw new ValidationException("Le mot de passe est obligatoire !");
    }
    if (mb_strlen($password, 'UTF-8') < 8) {
        throw new ValidationException("Le mot de passe doit contenir au moins 8 caractères !");
    }
    if (!preg_match('/[A-Z]/u', $password)) {
        throw new ValidationException("Le mot de passe doit contenir au moins une lettre majuscule !");
    }
    if (!preg_match('/[a-z]/u', $password)) {
        throw new ValidationException("Le mot de passe doit contenir au moins une lettre minuscule !");
    }
    if (!preg_match('/\d/u', $password)) {
        throw new ValidationException("Le mot de passe doit contenir au moins un chiffre !");
    }
}

/**
 * Validates a Medecin instance and throws ValidationException on invalid input.
 *
 * @throws ValidationException
 */
function validateMedecin(Medecin $medecin): void
{
    validatePatient($medecin);

    $adresse = trim((string) $medecin->getAdresse());
    if ($adresse === '') {
        throw new ValidationException("L'adresse du cabinet est obligatoire.");
    }

    $ville = trim((string) $medecin->getVille());
    if ($ville === '') {
        throw new ValidationException("La ville est obligatoire.");
    }

    $tarif = $medecin->getTarif();
    if (!is_numeric($tarif) || (float) $tarif <= 0) {
        throw new ValidationException("Le tarif de consultation doit être un montant valide supérieur à 0.");
    }

    $numFix = trim((string) $medecin->getNumFix());
    if ($numFix !== '' && !preg_match('/^(?:\+212|0)[1-9][0-9]{8}$/', $numFix)) {
        throw new ValidationException("Format du numéro fixe invalide.");
    }

    if ($medecin->getSpecialite() === null) {
        throw new ValidationException("Spécialité invalide.");
    }
}