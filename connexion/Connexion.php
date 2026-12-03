<?php

// class Connexion
// {

//     private $connexion;

//     public function __construct()
//     {

//         // $host = $_ENV['DB_HOST'];
//         // $dbname = $_ENV['DB_NAME'];
//         // $login = $_ENV['DB_USER'];
//         // $password = $_ENV['DB_PASSWORD'];

//         $host = $_SERVER['DB_HOST'] ?? getenv('DB_HOST');
//         $dbname = $_SERVER['DB_NAME'] ?? getenv('DB_NAME');
//         $login = $_SERVER['DB_USER'] ?? getenv('DB_USER');
//         $password = $_SERVER['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?? '';

//         try {
//             $this->connexion = new PDO("mysql:host=$host;dbname=$dbname", $login, $password);
//             $this->connexion->query("SET NAMES UTF8");
//         } catch (Exception $e) {
//             die('Erreur : ' . $e->getMessage());
//         }
//     }

//     function getConnexion()
//     {
//         return $this->connexion;
//     }

// }


require_once dirname(__DIR__) . '/vendor/autoload.php';

// Point to the parent directory where .env actually lives
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad(); // safeLoad() prevents crashes if already loaded or missing

class Connexion {
    private $connexion;

    public function __construct() {
        $host     = $_SERVER['DB_HOST']     ?? getenv('DB_HOST');
        $dbname   = $_SERVER['DB_NAME']     ?? getenv('DB_NAME');
        $login    = $_SERVER['DB_USER']     ?? getenv('DB_USER');
        $password = $_SERVER['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?? '';

        try {
            $this->connexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $login, $password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Erreur de connexion : ' . $e->getMessage());
        }
    }

    public function getConnexion() {
        return $this->connexion;
    }
}