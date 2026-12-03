<?php

include_once __DIR__ . '/../racine.php';
include_once RACINE . '/classes/Rdv.php';
include_once RACINE . '/connexion/Connexion.php';
include_once RACINE . '/dao/IDao.php';

class RdvService implements IDao {

    private $connexion;

    function __construct() {
        $this->connexion = new Connexion();
    }

    public function create($o) {
        $query = "INSERT INTO rdvs (date, etat, heureRdv, medecin_id, patient_id) VALUES (:date, :etat, :heureRdv, :medecin_id, :patient_id)";
        $req = $this->connexion->getConnexion()->prepare($query);

        return $req->execute([
                    ':date' => $o->getDate(),
                    ':etat' => $o->getEtat(),
                    ':heureRdv' => $o->getHeureRdv(),
                    ':medecin_id' => $o->getMedecin()->getId(),
                    ':patient_id' => $o->getPatient()->getId()
        ]);
    }

    public function delete($o) {
        $query = "DELETE FROM rdvs WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([':id' => $o->getId()]);
    }

    public function findAll() {
        $query = "SELECT * FROM rdvs";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM rdvs WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute([':id' => $id]);
        return $req->fetch(PDO::FETCH_ASSOC);
    }

    public function update($o) {
        $query = "UPDATE rdvs SET date = :date, etat = :etat, heure_rdv = :heure_rdv, heure_prise_rdv = :heure_prise_rdv WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([
                    ':id' => $o->getId(),
                    ':date' => $o->getDate(),
                    ':etat' => $o->getEtat(),
                    ':heure_rdv' => $o->getHeureRdv(),
                    ':heure_prise_rdv' => $o->getHeurePriseRdv()
        ]);
    }

    public function getDisponibilitesSimples($medecin_id, $dateDebut, $dateFin) {
        $pdo = $this->connexion->getConnexion();
        $stmt = $pdo->prepare("
        SELECT d.date, d.heureRdv AS heure
        FROM rdv d
        WHERE d.medecin_id = :medecin_id
          AND d.patient_id IS NULL
          AND d.date BETWEEN :start AND :end
        ORDER BY d.date, d.heureRdv
    ");
        $stmt->execute([
            ':medecin_id' => $medecin_id,
            ':start' => $dateDebut,
            ':end' => $dateFin
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRdvByMedecinId($medecinId) {
        $query = "SELECT r.*, u.nom AS patient_nom, u.prenom AS patient_prenom
              FROM rdvs r
              JOIN patient p ON r.patient_id = p.user_id
              JOIN utilisateur u ON p.user_id = u.id
              WHERE r.medecin_id = :id";

        $stmt = $this->connexion->getConnexion()->prepare($query);
        $stmt->execute([':id' => $medecinId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRdvById($id) {
        $query = "
        SELECT r.*, 
               u_patient.nom AS patient_nom, u_patient.prenom AS patient_prenom, u_patient.telephone AS patient_telephone,
               u_medecin.nom AS medecin_nom, u_medecin.prenom AS medecin_prenom, u_medecin.telephone AS medecin_telephone,
               m.adresse, m.numFix,
               s.nom AS specialite
        FROM rdvs r
        JOIN patient p ON r.patient_id = p.user_id
        JOIN utilisateur u_patient ON p.user_id = u_patient.id
        JOIN medecin m ON r.medecin_id = m.user_id
        JOIN utilisateur u_medecin ON m.user_id = u_medecin.id
        JOIN specialite s ON m.specialite_id = s.id
        WHERE r.id = :id
        ";

        $stmt = $this->connexion->getConnexion()->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
        }

    public function getRdvByPatientId($patientId) {
        $stmt = $this->connexion->getConnexion()->prepare("
        SELECT r.*, u.nom AS medecin_nom, u.prenom AS medecin_prenom
        FROM rdvs r
        JOIN medecin m ON r.medecin_id = m.user_id
        JOIN utilisateur u ON m.user_id = u.id
        WHERE r.patient_id = :id
        ORDER BY r.date, r.heureRdv
    ");
        $stmt->execute([':id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function isSlotTaken($medecinId, $date, $heure) {
        $stmt = $this->connexion->getConnexion()->prepare("
        SELECT COUNT(*) as count 
        FROM rdvs 
        WHERE medecin_id = :medecin_id AND date = :date AND heureRdv = :heure
    ");
        $stmt->execute([
            ':medecin_id' => $medecinId,
            ':date' => $date,
            ':heure' => $heure
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'] > 0;
    }

    public function getRdvByMedecinAndDateRange($medecinId, $dateStart, $dateEnd) {
        $query = "SELECT date, heureRdv FROM rdvs 
              WHERE medecin_id = :medecin_id 
              AND date BETWEEN :start AND :end";

        $stmt = $this->connexion->getConnexion()->prepare($query);
        $stmt->execute([
            ':medecin_id' => $medecinId,
            ':start' => $dateStart,
            ':end' => $dateEnd
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateEtat($rdvId, $etat) {
        $allowedEtats = ['valide', 'refuse', 'annule'];

        if (!in_array($etat, $allowedEtats)) {
            throw new InvalidArgumentException("État invalide.");
        }

        $query = "UPDATE rdvs SET etat = :etat WHERE id = :id";
        $stmt = $this->connexion->getConnexion()->prepare($query);
        return $stmt->execute([
                    ':etat' => $etat,
                    ':id' => $rdvId
        ]);
    }

    public function getValidRdvByMedecinId($medecinId) {
        $query = "SELECT * FROM rdv WHERE medecin_id = ? AND etat = 'valide'";
        $stmt = $this->connexion->getConnexion()->prepare($query);
        $stmt->execute([$medecinId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function exists($patientId, $medecinId, $date, $heure) {
        $query = "SELECT COUNT(*) FROM rdv 
              WHERE patient_id = ? AND medecin_id = ? AND date = ? AND heureRdv = ? AND etat != 'annule'";
        $stmt = $this->connexion->getConnexion()->prepare($query);
        $stmt->execute([$patientId, $medecinId, $date, $heure]);
        return $stmt->fetchColumn() > 0;
    }

}
