<?php

include_once __DIR__ . '/../racine.php';
include_once RACINE . '/classes/Medecin.php';
include_once RACINE . '/classes/Specialite.php';
include_once RACINE . '/connexion/Connexion.php';
include_once RACINE . '/dao/IDao.php';

class MedecinService implements IDao
{

    private $connexion;

    function __construct()
    {
        $this->connexion = new Connexion();
    }

    public function create($o)
    {
        $pdo = $this->connexion->getConnexion();

        try {
            $check = $pdo->prepare("SELECT id FROM utilisateur WHERE email = :email");
            $check->execute([':email' => $o->getEmail()]);

            if ($check->fetch()) {
                throw new Exception("duplicate_email");
                exit;
            }
            $pdo->beginTransaction();

            $stmtUser = $pdo->prepare("
                INSERT INTO utilisateur (nom, prenom, email, telephone, sexe, dateNaissance, password, is_deleted) 
                VALUES (:nom, :prenom, :email, :telephone, :sexe, :dateNaissance, :password, :is_deleted)
            ");
            $stmtUser->execute([
                ':nom' => $o->getNom(),
                ':prenom' => $o->getPrenom(),
                ':email' => $o->getEmail(),
                ':telephone' => $o->getTelephone(),
                ':sexe' => $o->getSexe(),
                ':dateNaissance' => $o->getDateNaissance(),
                ':password' => $o->getPassword(),
                ':is_deleted' => $o->getIsDeleted()
            ]);

            $userId = $pdo->lastInsertId();

            $stmtMedecin = $pdo->prepare("
                INSERT INTO medecin (user_id, adresse, numFix, specialite_id, ville, tarif, is_confirmed, certificate_path) 
                VALUES (:user_id, :adresse, :numFix, :specialite_id, :ville, :tarif, :is_confirmed, :certificate_path)
            ");

            $stmtMedecin->execute([
                ':user_id' => $userId,
                ':adresse' => $o->getAdresse(),
                ':numFix' => $o->getNumFix(),
                ':specialite_id' => $o->getSpecialite()->getId(),
                ':ville' => $o->getVille(),
                ':tarif' => $o->getTarif(),
                ':is_confirmed' => $o->getIsConfirmed(),
                ':certificate_path' => $o->getCertificatePath()
            ]);

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw new Exception("Medecin creation failed: " . $e->getMessage());
        }
    }

    public function findAll()
    {
        $query = "SELECT 
            u.id AS medecin_id, u.nom, u.prenom, u.email, u.telephone, u.sexe, u.dateNaissance, u.password, u.is_deleted,
            m.adresse, m.numFix, m.specialite_id, m.ville, m.tarif, m.is_confirmed, m.certificate_path,
            s.nom AS specialite_nom
            FROM medecin m
            JOIN utilisateur u ON m.user_id = u.id
            JOIN specialite s ON m.specialite_id = s.id
            WHERE u.is_deleted = 0";

        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        $medecins = [];

        while ($m = $req->fetch(PDO::FETCH_ASSOC)) {
            $specialite = new Specialite($m['specialite_id'], $m['specialite_nom']);

            $medecin = new Medecin(
                $m['nom'],
                $m['prenom'],
                $m['email'],
                $m['telephone'],
                $m['sexe'],
                $m['dateNaissance'],
                $m['password'],
                $m['adresse'],
                $m['ville'],
                $m['tarif'],
                $m['numFix'],
                $specialite,
                $m['is_confirmed'],
                $m['certificate_path'],
                $m['is_deleted']
            );

            $reflection = new ReflectionClass($medecin);
            $property = $reflection->getProperty('id');
            $property->setAccessible(true);
            $property->setValue($medecin, $m['medecin_id']);

            $medecins[] = $medecin;
        }

        return $medecins;
    }

    public function findById($id)
    {
        $query = "SELECT 
            u.id AS medecin_id, u.nom, u.prenom, u.email, u.telephone, u.sexe, u.dateNaissance, u.password, u.is_deleted,
            m.adresse, m.numFix, m.specialite_id, m.ville, m.tarif, m.is_confirmed, m.certificate_path,
            s.nom AS specialite_nom
          FROM medecin m
          JOIN utilisateur u ON m.user_id = u.id
          JOIN specialite s ON m.specialite_id = s.id
          WHERE m.user_id = :id AND u.is_deleted = 0";

        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute([':id' => $id]);
        $m = $req->fetch(PDO::FETCH_ASSOC);

        if (!$m)
            return null;

        $specialite = new Specialite($m['specialite_id'], $m['specialite_nom']);

        $medecin = new Medecin(
            $m['nom'],
            $m['prenom'],
            $m['email'],
            $m['telephone'],
            $m['sexe'],
            $m['dateNaissance'],
            $m['password'],
            $m['adresse'],
            $m['ville'],
            $m['tarif'],
            $m['numFix'],
            $specialite,
            $m['is_confirmed'],
            $m['certificate_path'],
            $m['is_deleted']
        );

        $reflection = new ReflectionClass($medecin);
        $property = $reflection->getProperty('id');
        $property->setValue($medecin, $m['medecin_id']);

        return $medecin;
    }

    public function update($o)
    {
        $pdo = $this->connexion->getConnexion();

        try {
            $pdo->beginTransaction();

            $queryUser = "UPDATE utilisateur SET 
                email = :email, telephone = :telephone
                WHERE id = :id";
            $stmtUser = $pdo->prepare($queryUser);
            $stmtUser->execute([
                ':email' => $o->getEmail(),
                ':telephone' => $o->getTelephone(),
                ':id' => $o->getId()
            ]);

            $queryMedecin = "UPDATE medecin 
                SET adresse = :adresse, numFix = :numFix, ville = :ville, tarif = :tarif
                WHERE user_id = :id";
            $stmtMedecin = $pdo->prepare($queryMedecin);
            $stmtMedecin->execute([
                ':adresse' => $o->getAdresse(),
                ':numFix' => $o->getNumFix(),
                ':ville' => $o->getVille(),
                ':tarif' => $o->getTarif(),
                ':id' => $o->getId()
            ]);

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw new Exception("Erreur lors de la mise à jour du médecin : " . $e->getMessage());
        }
    }

    public function delete($o)
    {
        $query = "UPDATE utilisateur SET is_deleted = 1 WHERE id = :id";
        $stmt = $this->connexion->getConnexion()->prepare($query);
        return $stmt->execute([':id' => $o->getId()]);
    }

    public function approve($medecin)
    {
        $query = "UPDATE medecin SET is_confirmed = :is_confirmed WHERE user_id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([
            ':is_confirmed' => $medecin->getIsConfirmed(),
            ':id' => $medecin->getId()
        ]);
    }

    public function findAllApi()
    {
        $query = "SELECT m.id AS medecin_id, u.nom, u.prenom, s.nom AS specialite 
                  FROM medecin m 
                  JOIN utilisateur u ON m.user_id = u.id 
                  JOIN specialite s ON m.specialite_id = s.id
                  WHERE u.is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByNameOrSpecialty($query, $ville = '')
    {
        $pdo = $this->connexion->getConnexion();

        // Base SQL: search by name or specialty
        $sql = "
        SELECT 
            m.adresse, m.numFix, m.ville, m.tarif, m.is_confirmed, m.certificate_path, m.specialite_id,
            u.id, u.nom, u.prenom, u.email, u.password, u.telephone, u.sexe, u.dateNaissance, u.is_deleted,
            s.nom AS specialite_nom
        FROM medecin m
        JOIN utilisateur u ON m.user_id = u.id
        LEFT JOIN specialite s ON m.specialite_id = s.id
        WHERE u.is_deleted = 0
          AND (
                LOWER(u.nom) LIKE :query
             OR LOWER(u.prenom) LIKE :query
             OR LOWER(s.nom) LIKE :query
             OR CONCAT(LOWER(u.nom), ' ', LOWER(u.prenom)) LIKE :query
             OR CONCAT(LOWER(u.prenom), ' ', LOWER(u.nom)) LIKE :query
          )
    ";

        $params = [':query' => '%' . strtolower($query) . '%'];

        // Apply city filter if city is provided
        if (!empty($ville)) {
            $sql .= " AND LOWER(m.ville) LIKE :ville";
            $params[':ville'] = '%' . strtolower($ville) . '%';
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $medecins = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $specialite = new Specialite($row['specialite_id'], $row['specialite_nom']);
            $medecin = new Medecin(
                $row['nom'],
                $row['prenom'],
                $row['email'],
                $row['telephone'],
                $row['sexe'],
                $row['dateNaissance'],
                $row['password'],
                $row['adresse'],
                $row['ville'],
                (int)$row['tarif'],
                $row['numFix'],
                $specialite,
                $row['is_confirmed'],
                $row['certificate_path'],
                $row['is_deleted']
            );
            $medecin->setId($row['id']);
            $medecins[] = $medecin;
        }

        return $medecins;
    }

    public function findSuggestions($query)
    {
        $pdo = $this->connexion->getConnexion();
        $stmt = $pdo->prepare("
            SELECT u.nom, u.prenom, s.nom AS specialite
            FROM medecin m
            JOIN utilisateur u ON m.user_id = u.id
            JOIN specialite s ON m.specialite_id = s.id
            WHERE u.is_deleted = 0 AND (
                LOWER(u.nom) LIKE :query
                OR LOWER(u.prenom) LIKE :query
                OR LOWER(s.nom) LIKE :query
                OR CONCAT(u.nom, ' ', u.prenom) LIKE :query
                OR m.ville LIKE :query
                OR (CONCAT(u.nom, ' ', u.prenom) LIKE :query and m.ville LIKE :query)
            )
            LIMIT 10
        ");
        $stmt->execute([':query' => "%$query%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function stats($medecinId)
    {
        $pdo = $this->connexion->getConnexion();
        $stmt = $pdo->prepare("SELECT DATE(date) AS jour, COUNT(*) AS total, SUM(etat = 'valide') AS confirmes, SUM(etat = 'annule') AS annules
            FROM rdvs
            WHERE medecin_id = :medecin_id
            GROUP BY DATE(date) ORDER BY jour DESC LIMIT 15
        ");
        $stmt->execute([':medecin_id' => $medecinId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findCities()
    {
        $query = "SELECT DISTINCT ville 
        FROM medecin m
        INNER JOIN utilisateur u ON u.id = m.user_id
        WHERE m.is_confirmed = 1 AND u.is_deleted = 0;
        ";

        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        $cities = [];

        while ($row = $req->fetch(PDO::FETCH_ASSOC)) {
            $cities[] = $row['ville'];
        }

        return $cities;
    }

    public function findSpecialties()
    {
        $query = "SELECT DISTINCT s.nom AS specialite
        FROM specialite s
        INNER JOIN medecin m ON s.id = m.specialite_id
        INNER JOIN utilisateur u ON u.id = m.user_id
        WHERE m.is_confirmed = 1 AND u.is_deleted = 0;
        ";

        $stmt = $this->connexion->getConnexion()->prepare($query);
        $stmt->execute();

        // Fetch all specialties directly as a simple array
        $specialties = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

        return $specialties ?: [];
    }
}