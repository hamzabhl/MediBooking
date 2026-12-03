<?php

include_once 'User.php';

class Patient extends User {

    public function __construct($nom, $prenom, $email, $telephone, $sexe, $dateNaissance, $password, $isDeleted = 0) {
        parent::__construct($nom, $prenom, $email, $telephone, $sexe, $dateNaissance, $password, $isDeleted);
    }

}