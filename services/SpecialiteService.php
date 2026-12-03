<?php

include_once __DIR__ . '/../racine.php';
include_once RACINE . '/classes/Specialite.php';
include_once RACINE . '/connexion/Connexion.php';
include_once RACINE . '/dao/IDao.php';

class SpecialiteService implements IDao
{

    private $connexion;

    function __construct()
    {
        $this->connexion = new Connexion();
    }

    public function create($o)
    {
        $query = "INSERT INTO specialite (nom) VALUES (:nom)";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([
            ':nom' => $o->getNom()
        ]);
    }

    public function delete($o)
    {
        $query = "DELETE FROM specialite WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([':id' => $o->getId()]);
    }

    public function findAll()
    {
        $query = "SELECT * FROM specialite";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        $specialites = [];

        while ($s = $req->fetch(PDO::FETCH_ASSOC)) {
            $specialites[] = new Specialite($s['id'], $s['nom']);
        }

        return $specialites;
    }

    public function findById($id)
    {
        $query = "SELECT * FROM specialite WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute([':id' => $id]);
        $s = $req->fetch(PDO::FETCH_ASSOC);

        return $s ? new Specialite($s['id'], $s['nom']) : null;
    }

    public function findByNom($nom)
    {
        $query = "SELECT * FROM specialite WHERE nom = :nom";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute([':nom' => $nom]);
        $s = $req->fetch(PDO::FETCH_ASSOC);

        return $s ? new Specialite($s['id'], $s['nom']) : null;
    }

    public function update($o)
    {
        $query = "UPDATE specialite SET nom = :nom WHERE id = :id";
        $req = $this->connexion->getConnexion()->prepare($query);
        return $req->execute([
            ':id' => $o->getId(),
            ':nom' => $o->getNom()
        ]);
    }

    public function findAllApi()
    {
        $query = "SELECT * FROM specialite";
        $req = $this->connexion->getConnexion()->prepare($query);
        $req->execute();
        return $req->fetch(PDO::FETCH_ASSOC);
    }
}
