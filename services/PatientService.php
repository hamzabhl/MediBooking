<?php

include_once __DIR__ . '/../racine.php';
include_once RACINE . '/classes/Patient.php';
include_once RACINE . '/classes/User.php';
include_once RACINE . '/connexion/Connexion.php';
include_once RACINE . '/dao/IDao.php';

class PatientService implements IDao
{

    private $connexion;

    function __construct()
    {
        $this->connexion = new Connexion();
    }

    public function create($patient)
    {
        $pdo = $this->connexion->getConnexion();

        try {
            $check = $pdo->prepare("SELECT id FROM utilisateur WHERE email = :email");
            $check->execute([':email' => $patient->getEmail()]);

            if ($check->fetch()) {
                throw new Exception("duplicate_email");
                exit;
            }
            $pdo->beginTransaction();

            $stmtPatient = $pdo->prepare("
                INSERT INTO utilisateur (nom, prenom, email, telephone, sexe, dateNaissance, password, is_deleted) 
                VALUES (:nom, :prenom, :email, :telephone, :sexe, :dateNaissance, :password, :is_deleted)
            ");
            $stmtPatient->execute([
                ':nom' => $patient->getNom(),
                ':prenom' => $patient->getPrenom(),
                ':email' => $patient->getEmail(),
                ':telephone' => $patient->getTelephone(),
                ':sexe' => $patient->getSexe(),
                ':dateNaissance' => $patient->getDateNaissance(),
                ':password' => $patient->getPassword(),
                ':is_deleted' => $patient->getIsDeleted()
            ]);

            $userId = $pdo->lastInsertId();

            $stmtPatient = $pdo->prepare("INSERT INTO patient (user_id) VALUES (:user_id)");
            $stmtPatient->execute([':user_id' => $userId]);

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw new Exception("Patient creation failed: " . $e->getMessage());
        }
    }

    public function findAll()
    {
        $query = "SELECT * FROM patient p 
                  JOIN utilisateur u ON p.user_id = u.id 
                  WHERE u.is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        $patients = [];

        while ($p = $req->fetch(PDO::FETCH_ASSOC)) {
            $patient = new Patient(
                $p['nom'],
                $p['prenom'],
                $p['email'],
                $p['telephone'],
                $p['sexe'],
                $p['dateNaissance'],
                $p['password'],
                $p['is_deleted']
            );
            $reflection = new ReflectionClass($patient);
            $property = $reflection->getProperty('id');
            $property->setAccessible(true);
            $property->setValue($patient, $p['id']);
            $patients[] = $patient;
        }

        return $patients;
    }

    public function findById($id)
    {
        $query = "SELECT * FROM patient p 
                  JOIN utilisateur u ON p.user_id = u.id 
                  WHERE u.id = :id AND u.is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute([':id' => $id]);
        $p = $req->fetch(PDO::FETCH_ASSOC);

        return $p ? new Patient(
            $p['nom'],
            $p['prenom'],
            $p['email'],
            $p['telephone'],
            $p['sexe'],
            $p['dateNaissance'],
            $p['password'],
            $p['is_deleted']
        ) : null;
    }

    public function update($patient)
    {
        $query = "UPDATE utilisateur SET 
                    nom = :nom, prenom = :prenom, email = :email, 
                    telephone = :telephone, is_deleted = :is_deleted 
                  WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([
            ':nom' => $patient->getNom(),
            ':prenom' => $patient->getPrenom(),
            ':email' => $patient->getEmail(),
            ':telephone' => $patient->getTelephone(),
            ':is_deleted' => $patient->getIsDeleted(),
            ':id' => $patient->getId()
        ]);
    }

    public function delete($o)
    {
        $query = "UPDATE utilisateur SET is_deleted = 1 WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([':id' => $o->getId()]);
    }

    public function findAllApi()
    {
        $query = "SELECT * FROM patient p 
                  JOIN utilisateur u ON p.user_id = u.id 
                  WHERE u.is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public function stats($patientId)
    {
        $pdo = $this->connexion->getConnexion();
        $stmt = $pdo->prepare("
            SELECT DATE(date) AS jour, COUNT(*) AS total, SUM(etat = 'valide') AS confirmes, SUM(etat = 'annule') AS annules
            FROM rdvs
            WHERE patient_id = :patientId
            GROUP BY DATE(date) ORDER BY jour DESC LIMIT 15
        ");
        $stmt->execute([':patientId' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
