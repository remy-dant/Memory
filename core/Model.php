<?php
// Model: se connecte à une base MySQL via PDO en lisant `app/config.php`.
class Model {
    protected static function getPDO() {
        $cfgFile = __DIR__ . '/../app/config.php';
        if (!file_exists($cfgFile)) {
            throw new Exception("Fichier de configuration introuvable: $cfgFile");
        }
        $config = require $cfgFile;
        $host = $config['db_host'] ?? '127.0.0.1';
        $port = $config['db_port'] ?? 3306;
        $dbname = $config['db_name'] ?? 'memory';
        $user = $config['db_user'] ?? 'root';
        $pass = $config['db_pass'] ?? '';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            throw new Exception('Impossible de se connecter à la base MySQL: ' . $e->getMessage());
        }
    }
}
