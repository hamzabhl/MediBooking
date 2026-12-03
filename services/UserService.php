<?php

include_once __DIR__ . '/../racine.php';
include_once RACINE . '/classes/User.php';
include_once RACINE . '/connexion/Connexion.php';
include_once RACINE . '/dao/IDao.php';

class UserService implements IDao
{

    private $connexion;

    function __construct()
    {
        $this->connexion = new Connexion();
    }

    public function create($o)
    {
        $query = "INSERT INTO utilisateur (nom, prenom, email, telephone, sexe, dateNaissance, password, is_deleted) 
                  VALUES (:nom, :prenom, :email, :telephone, :sexe, :dateNaissance, :password, :is_deleted)";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([
            ':nom' => $o->getNom(),
            ':prenom' => $o->getPrenom(),
            ':email' => $o->getEmail(),
            ':telephone' => $o->getTelephone(),
            ':sexe' => $o->getSexe(),
            ':dateNaissance' => $o->getDateNaissance(),
            ':password' => $o->getPassword(),
            ':is_deleted' => $o->getIsDeleted()
        ]);
    }

    public function delete($o)
    {
        // Soft delete
        $query = "UPDATE utilisateur SET is_deleted = 1 WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([':id' => $o->getId()]);
    }

    public function findAll()
    {
        $query = "SELECT * FROM utilisateur WHERE is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        $users = [];

        while ($u = $req->fetch(PDO::FETCH_ASSOC)) {
            $user = new User(
                $u['nom'],
                $u['prenom'],
                $u['email'],
                $u['telephone'],
                $u['sexe'],
                $u['dateNaissance'],
                $u['password'],
                $u['is_deleted']
            );
            $reflection = new ReflectionClass($user);
            $property = $reflection->getProperty('id');
            $property->setAccessible(true);
            $property->setValue($user, $u['id']);
            $users[] = $user;
        }

        return $users;
    }

    public function findById($id)
    {
        $query = "SELECT * FROM utilisateur WHERE id = :id AND is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute([':id' => $id]);
        $u = $req->fetch(PDO::FETCH_ASSOC);

        if ($u) {
            $user = new User(
                $u['nom'],
                $u['prenom'],
                $u['email'],
                $u['telephone'],
                $u['sexe'],
                $u['dateNaissance'],
                $u['password'],
                $u['is_deleted']
            );
            $reflection = new ReflectionClass($user);
            $property = $reflection->getProperty('id');
            $property->setAccessible(true);
            $property->setValue($user, $u['id']);
            return $user;
        }

        return null;
    }

    public function findByEmail($email)
    {
        $query = "SELECT * FROM utilisateur WHERE email = :email AND is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute([':email' => $email]);
        $u = $req->fetch(PDO::FETCH_ASSOC);

        if ($u) {
            $user = new User(
                $u['nom'],
                $u['prenom'],
                $u['email'],
                $u['telephone'],
                $u['sexe'],
                $u['dateNaissance'],
                $u['password'],
                $u['is_deleted']
            );
            $reflection = new ReflectionClass($user);
            $property = $reflection->getProperty('id');
            $property->setAccessible(true);
            $property->setValue($user, $u['id']);
            return $user;
        }

        return null;
    }

    public function update($o)
    {
        $query = "UPDATE utilisateur SET nom = :nom, prenom = :prenom, email = :email, 
                  telephone = :telephone, sexe = :sexe, dateNaissance = :dateNaissance, password = :password, is_deleted = :is_deleted 
                  WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([
            ':id' => $o->getId(),
            ':nom' => $o->getNom(),
            ':prenom' => $o->getPrenom(),
            ':email' => $o->getEmail(),
            ':telephone' => $o->getTelephone(),
            ':sexe' => $o->getSexe(),
            ':dateNaissance' => $o->getDateNaissance(),
            ':password' => $o->getPassword(),
            ':is_deleted' => $o->getIsDeleted()
        ]);
    }

    public function getUserRole($userId)
    {
        $pdo = $this->connexion->getConnexion();

        $roles = ['admin', 'medecin', 'patient'];

        foreach ($roles as $role) {
            $stmt = $pdo->prepare("SELECT * FROM $role WHERE user_id = :id");
            $stmt->execute([':id' => $userId]);
            if ($stmt->fetch()) {
                return $role;
            }
        }

        return null;
    }

    public function updatePassword($id, $email, $newPassword)
    {
        $query = "UPDATE utilisateur 
              SET password = :password 
              WHERE id = :id AND email = :email AND is_deleted = 0";

        $stmt = $this->connexion->getConnexion()->prepare($query);
        return $stmt->execute([
            ':password' => $newPassword,
            ':id' => $id,
            ':email' => $email
        ]);
    }

    public function findAllApi()
    {
        $query = "SELECT * FROM utilisateur WHERE is_deleted = 0";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public function reactivateAccount()
    {
        $query = "SELECT * FROM utilisateur WHERE is_deleted = 1";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
}
