<?php

include_once RACINE . '/classes/Admin.php';
include_once RACINE . '/connexion/Connexion.php';
include_once RACINE . '/dao/IDao.php';

class AdminService implements IDao
{

    private $connexion;

    function __construct()
    {
        $this->connexion = new Connexion();
    }

    public function create($admin)
    {
        $pdo = $this->connexion->getConnexion();

        try {
            $pdo->beginTransaction();

            $stmtUser = $pdo->prepare("
                INSERT INTO utilisateur (nom, prenom, email, telephone, sexe, dateNaissance, password, is_deleted) 
                VALUES (:nom, :prenom, :email, :telephone, :sexe, :dateNaissance, :password, :is_deleted)
            ");
            $stmtUser->execute([
                ':nom' => $admin->getNom(),
                ':prenom' => $admin->getPrenom(),
                ':email' => $admin->getEmail(),
                ':telephone' => $admin->getTelephone(),
                ':sexe' => $admin->getSexe(),
                ':dateNaissance' => $admin->getDateNaissance(),
                ':password' => $admin->getPassword(),
                ':is_deleted' => $admin->getIsDeleted()
            ]);

            $userId = $pdo->lastInsertId();

            $stmtAdmin = $pdo->prepare("INSERT INTO admin (user_id) VALUES (:user_id)");
            $stmtAdmin->execute([':user_id' => $userId]);

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw new Exception("Admin creation failed: " . $e->getMessage());
        }
    }

    public function createTemp($admin)
    {
        $pdo = $this->connexion->getConnexion();

        try {
            $pdo->beginTransaction();

            $stmtUser = $pdo->prepare("
                INSERT INTO utilisateur (nom, prenom, email, telephone, sexe, dateNaissance, password, is_deleted, expires_at) 
                VALUES (:nom, :prenom, :email, :telephone, :sexe, :dateNaissance, :password, :is_deleted, :expires_at)
            ");
            $stmtUser->execute([
                ':nom' => $admin->getNom(),
                ':prenom' => $admin->getPrenom(),
                ':email' => $admin->getEmail(),
                ':telephone' => $admin->getTelephone(),
                ':sexe' => $admin->getSexe(),
                ':dateNaissance' => $admin->getDateNaissance(),
                ':password' => $admin->getPassword(),
                ':is_deleted' => $admin->getIsDeleted(),
                ':expires_at' => $admin->getExpiresAt()
            ]);

            $userId = $pdo->lastInsertId();

            $stmtAdmin = $pdo->prepare("INSERT INTO admin (user_id) VALUES (:user_id)");
            $stmtAdmin->execute([':user_id' => $userId]);

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw new Exception("Admin creation failed: " . $e->getMessage());
        }
    }

    public function findAll()
    {
        $query = "SELECT * FROM admin a 
                  JOIN utilisateur u ON a.user_id = u.id 
                  WHERE u.is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        $admins = [];

        while ($a = $req->fetch(PDO::FETCH_ASSOC)) {
            $admin = new Admin(
                $a['nom'],
                $a['prenom'],
                $a['email'],
                $a['telephone'],
                $a['sexe'],
                $a['dateNaissance'],
                $a['password'],
                $a['is_deleted'],
                $a['expires_at']
            );
            $reflection = new ReflectionClass($admin);
            $property = $reflection->getProperty('id');
            $property->setAccessible(true);
            $property->setValue($admin, $a['id']);
            $admins[] = $admin;
        }

        return $admins;
    }

    public function findById($id)
    {
        $query = "SELECT * FROM admin a 
                  JOIN utilisateur u ON a.user_id = u.id 
                  WHERE u.id = :id AND u.is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute([':id' => $id]);
        $a = $req->fetch(PDO::FETCH_ASSOC);

        if ($a) {
            $admin = new Admin(
                $a['nom'],
                $a['prenom'],
                $a['email'],
                $a['telephone'],
                $a['sexe'],
                $a['dateNaissance'],
                $a['password'],
                $a['is_deleted'],
                $a['is_deleted']
            );
            $reflection = new ReflectionClass($admin);
            $property = $reflection->getProperty('id');
            $property->setAccessible(true);
            $property->setValue($admin, $a['id']);
            return $admin;
        }

        return null;
    }

    public function update($admin)
    {
        $query = "UPDATE utilisateur SET 
                    nom = :nom, prenom = :prenom, email = :email, 
                    telephone = :telephone, is_deleted = :is_deleted 
                  WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([
            ':nom' => $admin->getNom(),
            ':prenom' => $admin->getPrenom(),
            ':email' => $admin->getEmail(),
            ':telephone' => $admin->getTelephone(),
            ':is_deleted' => $admin->getIsDeleted(),
            ':expires_at' => $admin->getExpiresAt(),
            ':id' => $admin->getId()
        ]);
    }

    public function findAllApi()
    {
        $query = "SELECT * FROM admin a 
                  JOIN utilisateur u ON a.user_id = u.id 
                  WHERE u.is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($o)
    {
        $query = "UPDATE utilisateur SET is_deleted = 1 WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([':id' => $o->getId()]);
    }

}
