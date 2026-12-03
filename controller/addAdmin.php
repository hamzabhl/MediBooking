<?php
include_once __DIR__ . '/../racine.php';
include_once RACINE.'/services/AdminService.php';
require_once __DIR__ . '/auth_guard.php';

requireAdminRole();

extract($_POST);

$as = new AdminService();
$as->create(new Admin($nom, $prenom, $email, $telephone, $sexe, $dateNaissance, password_hash($_POST['password'], PASSWORD_DEFAULT), 0));

header("location: testDB");