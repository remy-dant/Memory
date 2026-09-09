<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

echo "<!DOCTYPE html><html><head><title>Memory Debug</title></head><body>";
echo "<h1>Memory - Test de diagnostic</h1>";

echo "<h2>1. Chemins</h2>";
echo "<ul>";
echo "<li>Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</li>";
echo "<li>Script Filename: " . $_SERVER['SCRIPT_FILENAME'] . "</li>";
echo "<li>Script Name: " . $_SERVER['SCRIPT_NAME'] . "</li>";
echo "<li>Request URI: " . $_SERVER['REQUEST_URI'] . "</li>";
echo "<li>Current Directory: " . __DIR__ . "</li>";
echo "</ul>";

echo "<h2>2. Configuration</h2>";
try {
    require_once __DIR__ . '/../app/config.php';
    echo "<ul>";
    echo "<li>✅ Config chargé</li>";
    echo "<li>DB_HOST: " . DB_HOST . "</li>";
    echo "<li>DB_NAME: " . DB_NAME . "</li>";
    echo "<li>ROOT_PATH: " . ROOT_PATH . "</li>";
    echo "<li>CORE_PATH: " . CORE_PATH . "</li>";
    echo "<li>CONTROLLER_PATH: " . CONTROLLER_PATH . "</li>";
    echo "</ul>";
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Erreur config: " . $e->getMessage() . "</p>";
}

echo "<h2>3. Fichiers Core</h2>";
echo "<ul>";
$coreFiles = ['Router.php', 'Controller.php', 'Model.php'];
foreach ($coreFiles as $file) {
    $path = CORE_PATH . '/' . $file;
    if (file_exists($path)) {
        echo "<li>✅ $file existe</li>";
        try {
            require_once $path;
            echo "<li>✅ $file chargé</li>";
        } catch (Exception $e) {
            echo "<li style='color:red'>❌ Erreur $file: " . $e->getMessage() . "</li>";
        }
    } else {
        echo "<li style='color:red'>❌ $file introuvable à $path</li>";
    }
}
echo "</ul>";

echo "<h2>4. Test de connexion DB</h2>";
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "<p style='color:green'>✅ Connexion DB réussie</p>";
    
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>Tables: " . implode(', ', $tables) . "</p>";
} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Erreur DB: " . $e->getMessage() . "</p>";
}

echo "<h2>5. Test Router</h2>";
try {
    function autoload($class) {
        $paths = [CONTROLLER_PATH . '/', MODEL_PATH . '/'];
        foreach ($paths as $p) {
            $file = $p . $class . '.php';
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    }
    spl_autoload_register('autoload');
    
    $router = new Router();
    echo "<p>✅ Router créé</p>";
    echo "<p><a href='?r=game/index'>Test: game/index</a></p>";
    echo "<p><a href='?r=auth/login'>Test: auth/login</a></p>";
    
    if (isset($_GET['r'])) {
        echo "<hr><h3>Test de dispatch: " . htmlspecialchars($_GET['r']) . "</h3>";
        ob_start();
        $router->dispatch($_GET['r']);
        $output = ob_get_clean();
        echo "<pre>" . htmlspecialchars($output) . "</pre>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Erreur Router: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "</body></html>";
?>