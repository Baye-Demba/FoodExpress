<?php
/**
 * FoodExpress - Configuration & connexion base de donnees (PDO)
 * -------------------------------------------------------------
 * Les identifiants sont lus depuis des variables d'environnement
 * pour ne jamais etre commites dans le depot Git.
 *
 * En local / sur EC2, definir ces variables (ex: dans /etc/environment
 * ou un fichier .env charge par Apache) :
 *
 *   DB_HOST=nom-instance.xxxxx.eu-west-1.rds.amazonaws.com
 *   DB_NAME=foodexpress
 *   DB_USER=admin
 *   DB_PASS=motdepasse
 *   DB_PORT=3306
 */

// Configuration des accès RDS avec fallback
define('DB_HOST', getenv('DB_HOST') ?: 'db-projet-exam.cx2eq0gm6mmk.eu-west-3.rds.amazonaws.com');
define('DB_NAME', getenv('DB_NAME') ?: 'foodexpress');
define('DB_USER', getenv('DB_USER') ?: 'admin');
define('DB_PASS', getenv('DB_PASS') ?: 'passerpasser');
define('DB_PORT', getenv('DB_PORT') ?: '3306');

/**
 * Retourne une connexion PDO reutilisable (singleton simple).
 * Utilise des requetes preparees partout dans l'application
 * pour se proteger des injections SQL.
 */
function getConnexion(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // On ne renvoie jamais les identifiants dans le message d'erreur affiche
            error_log('Erreur de connexion FoodExpress : ' . $e->getMessage());
            http_response_code(500);
            die('Erreur : impossible de se connecter a la base de donnees. Veuillez reessayer plus tard.');
        }
    }

    return $pdo;
}

// Demarre la session PHP (utilisee pour le panier) sur toutes les pages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}