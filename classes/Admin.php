<?php

include_once 'User.php';

class Admin extends User
{

    private $expiresAt;
    public function __construct($nom, $prenom, $email, $telephone, $sexe, $dateNaissance, $password, $isDeleted = 0, $expiresAt = null)
    {
        parent::__construct($nom, $prenom, $email, $telephone, $sexe, $dateNaissance, $password, $isDeleted);
        $this->expiresAt = $expiresAt;
    }

    public function getExpiresAt()
    {
        return $this->expiresAt;
    }

    public function setExpiresAt($expiresAt)
    {
        $this->expiresAt = $expiresAt;
    }

}