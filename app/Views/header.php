<?php
// Générer l'URL de base dynamiquement
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$baseUrl = rtrim($scriptName, '/');
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Memory MVC</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= $baseUrl ?>/?r=game/index">Memory</a>
    <nav>
        <a href="<?= $baseUrl ?>/?r=leaderboard/index">Classement</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="<?= $baseUrl ?>/?r=profile/index">Mon profil</a>
            <a href="<?= $baseUrl ?>/?r=auth/logout">Déconnexion</a>
        <?php else: ?>
            <a href="<?= $baseUrl ?>/?r=auth/login">Connexion</a>
            <a href="<?= $baseUrl ?>/?r=auth/register">Inscription</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
