<?php
/**
 * Point d'entrée principal de l'application Memory MVC
 */

// Démarrer la session
session_start();

// Charger la configuration
require_once __DIR__ . '/../app/config.php';

// Charger les fichiers core
require_once CORE_PATH . '/Router.php';
require_once CORE_PATH . '/Controller.php';
require_once CORE_PATH . '/Model.php';

// Autoload controllers and models
function autoload($class) {
    $paths = [CONTROLLER_PATH . '/', MODEL_PATH . '/'];
    foreach ($paths as $p) {
        $file = $p . $class . '.php';
        if (file_exists($file)) require_once $file;
    }
}
spl_autoload_register('autoload');

// Activer l'affichage des erreurs en développement
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Lancer le routeur
$router = new Router();
$route = $_GET['r'] ?? 'game/index';
$router->dispatch($route);
