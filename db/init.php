<?php
// Génère un fichier .sql du schéma et tente de l'appliquer sur MySQL/MariaDB
$dir = __DIR__ . '/../app/data';
if (!is_dir($dir)) mkdir($dir, 0777, true);
$schemaFile = $dir . '/database.sql';

$schema = <<<'SQL'
-- Schema pour Memory MVC (MySQL)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NULL,
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    pairs INT,
    moves INT,
    score DOUBLE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
SQL;

// écrire le fichier .sql (toujours écrasé/mis à jour)
file_put_contents($schemaFile, $schema);
echo "Wrote schema to $schemaFile\n";

// tenter d'appliquer le schéma sur MySQL si config présente
$configFile = __DIR__ . '/../app/config.php';
if (file_exists($configFile)) {
    $cfg = require $configFile;
    $host = $cfg['db_host'] ?? '127.0.0.1';
    $port = $cfg['db_port'] ?? 3306;
    $dbname = $cfg['db_name'] ?? 'memory';
    $user = $cfg['db_user'] ?? 'root';
    $pass = $cfg['db_pass'] ?? '';

    try {
        // connexion sans DB pour créer la base si nécessaire
        $dsn0 = "mysql:host={$host};port={$port};charset=utf8mb4";
        $pdo0 = new PDO($dsn0, $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
        // créer la base si elle n'existe pas
        $pdo0->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        echo "Database '{$dbname}' ensured on {$host}:{$port}\n";

        // se connecter à la base et exécuter le schéma (séparateur par ';')
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);

        // Split by semicolon and execute statements safely
        $stmts = array_filter(array_map('trim', explode(';', $schema)));
        foreach ($stmts as $s) {
            $pdo->exec($s);
        }
        echo "Schema applied to MySQL database '{$dbname}'.\n";
    } catch (Exception $e) {
        echo "Could not apply schema to MySQL: " . $e->getMessage() . "\n";
        echo "You can apply the SQL manually from: $schemaFile\n";
    }
} else {
    echo "No config.php found; schema saved to $schemaFile. Create app/config.php to apply to MySQL.\n";
}
