<?php
// Éviter les redéfinitions si le fichier est inclus plusieurs fois
if (!defined('DB_HOST')) {
    // Configuration de la base de données
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'memory');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_CHARSET', 'utf8');

    // Configuration générale de l'application
    define('BASE_URL', 'http://localhost/Site/Memory/public/');
    define('APP_NAME', 'MEMORY GAME');
    define('APP_VERSION', '1.0.0');

    // Configuration des chemins
    define('ROOT_PATH', dirname(__DIR__));
    define('APP_PATH', ROOT_PATH . '/app');
    define('CONTROLLER_PATH', APP_PATH . '/Controllers');
    define('MODEL_PATH', APP_PATH . '/Models');
    define('VIEW_PATH', APP_PATH . '/Views');
    define('CORE_PATH', ROOT_PATH . '/core');
    define('PUBLIC_PATH', ROOT_PATH . '/public');
}

// Retourner aussi un tableau pour compatibilité
return [
    'db_host' => DB_HOST,
    'db_port' => 3306,
    'db_name' => DB_NAME,
    'db_user' => DB_USER,
    'db_pass' => DB_PASS,
];
