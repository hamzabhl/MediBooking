<?php

require_once __DIR__ . '/racine.php';
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$url = isset($_GET['url']) ? $_GET['url'] : 'home';

switch ($url) {

    case 'home':
        include 'views/home.php';
        break;

    case 'signup':
        include 'views/signup.php';
        break;

    case 'login':
        include 'views/login.php';
        break;

    case 'login-controller':
        include 'controller/loginController.php';
        break;

    case 'admin':
        include 'views/admin/Admin.php';
        break;

    case 'patient':
        include 'views/Patient/Patient.php';
        break;

    case 'medecin':
        include 'views/Medecin/Medecin.php';
        break;
    case 'password-forgotten':
        include 'views/password/passwordforgotten.php';
        break;
    case 'verify-code':
        include 'views/password/verifycode.php';
        break;
    case 'reset-password':
        include 'views/password/newpassword.php';
        break;
    case 'add-admin':
        include 'controller/addAdmin.php';
    case 'delete-user':
        include 'controller/deleteUser.php';
        break;
    case 'testDB':
        include 'views/testDB.php';
        break;
    case 'download-rdv':
        include 'controller/downloadPdf.php';
        break;
    case 'add-rdv':
        include 'controller/addRdv.php';
        break;
    case 'update-rdv':
        include 'controller/updateRdv.php';
        break;
    case 'get-rdv-medecin':
        include 'controller/getRdvMedecin.php';
        break;
    case 'search-medecin':
        include 'controller/searchMedecins.php';
        break;
    case 'search-suggestions':
        include 'controller/searchSuggestions.php';
        break;
    case 'check-disponibilities':
        include 'controller/check_disponibilities.php';
        break;
    case 'update-patient':
        include 'controller/updatePatient.php';
        break;
    case 'update-medecin':
        include 'controller/updateMedecin.php';
        break;
    case 'approve-doctor':
        include 'controller/ApproveDoctor.php';
        break;
    case 'add-specialty':
        include 'controller/addSpecialty.php';
        break;
    case 'delete-specialty':
        include 'controller/deleteSpecialty.php';
        break;
    case 'update-password':
        include 'controller/updatePassword.php';
        break;
    case 'password-controller':
        include 'controller/passwordController.php';
        break;
    case 'logout':
        include 'controller/logout.php';
        break;
    case 'signup-controller':
        include 'controller/SignupController.php';
        break;
    case 'stats-controller':
        include 'controller/statsController.php';
        break;
    case 'request-credentials':
        include 'views/request_credentials.php';
        break;
    case 'auth-guard':
        include 'controller/auth_guard.php';
        break;
    case '401':
        include 'views/401.php';
        break;
    case '403':
        include 'views/403.php';
        break;
    case '405':
        include 'views/405.php';
        break;
    case 'not-authenticated':
        include 'views/not-authenticated.php';
        break;


    default:
        include 'views/404.php';
        break;
}