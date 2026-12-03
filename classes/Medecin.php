<?php

require_once 'User.php';
require_once 'Specialite.php';

class Medecin extends User {

    private $adresse;
    private $ville;
    private $tarif;
    private $numFix;
    private $specialite;
    private $isConfirmed;
    private $certificatePath;

    public function __construct(
    $nom, $prenom, $email, $telephone, $sexe, $dateNaissance, $password, $adresse, $ville, $tarif, $numFix, Specialite $specialite, $isConfirmed, $certificatePath, $isDeleted = 0 // NEW
    ) {
        parent::__construct($nom, $prenom, $email, $telephone, $sexe, $dateNaissance, $password, $isDeleted);
        $this->adresse = $adresse;
        $this->ville = $ville;
        $this->tarif = $tarif;
        $this->numFix = $numFix;
        $this->specialite = $specialite;
        $this->isConfirmed = $isConfirmed;
        $this->certificatePath = $certificatePath;
    }

    public function getAdresse() {
        return $this->adresse;
    }

    public function getVille() {
        return $this->ville;
    }

    public function getTarif() {
        return $this->tarif;
    }

    public function getNumFix() {
        return $this->numFix;
    }

    public function getSpecialite() {
        return $this->specialite;
    }

    public function getIsConfirmed() {
        return $this->isConfirmed;
    }

    public function getCertificatePath() {
        return $this->certificatePath;
    }

    public function setAdresse($adresse) {
        $this->adresse = $adresse;
    }

    public function setVille($ville) {
        $this->ville = $ville;
    }

    public function setTarif($tarif) {
        $this->tarif = $tarif;
    }

    public function setNumFix($numFix) {
        $this->numFix = $numFix;
    }

    public function setSpecialite($specialite) {
        $this->specialite = $specialite;
    }

    public function setIsConfirmed($isConfirmed) {
        $this->isConfirmed = $isConfirmed;
    }

    public function setCertificatePath($certificatePath) {
        $this->certificatePath = $certificatePath;
    }

}