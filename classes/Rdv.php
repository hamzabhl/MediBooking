<?php

include_once __DIR__ . '/Medecin.php';
include_once __DIR__ . '/Patient.php';


class Rdv {
    private $id;
    private $date;
    private $etat;
    private $heureRdv;
    private $medecin;
    private $patient;

    public function __construct(string $date, string $etat, string $heureRdv, Medecin $medecin, Patient $patient) {
        $this->date = $date;
        $this->etat = $etat;
        $this->heureRdv = $heureRdv;
        $this->medecin = $medecin;
        $this->patient = $patient;
    }

    public function getId() { return $this->id; }
    public function getDate() { return $this->date; }
    public function getEtat() { return $this->etat; }
    public function getHeureRdv() { return $this->heureRdv; }
    public function getMedecin() { return $this->medecin; }
    public function getPatient() { return $this->patient; }

    public function setId($id) { $this->id = $id; }
    public function setDate($date) { $this->date = $date; }
    public function setEtat($etat) { $this->etat = $etat; }
    public function setHeureRdv($heureRdv) { $this->heureRdv = $heureRdv; }
    public function setMedecin($medecin) { $this->medecin = $medecin; }
    public function setPatient($patient) { $this->patient = $patient; }
}