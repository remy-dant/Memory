# Memory MVC (PHP) - Mini projet

Petit projet Memory en PHP orienté objet suivant la méthode MVC.

Prérequis:
- PHP 7.4+ (avec extension PDO SQLite)
- Laragon (ou serveur Apache + PHP)

Installation rapide:

1. Placer le dossier `Memory` dans le répertoire web (ex: `c:\\laragon\\www\\`).
2. Initialiser la base SQLite en exécutant dans PowerShell:

```powershell
php db/init.php
```

3. Ouvrir `http://localhost/Memory/public/` dans votre navigateur.

Composants:
- `public/` : point d'entrée (index.php), assets (css/js)
- `core/` : classes de base MVC
- `app/Controllers` : contrôleurs
- `app/Models` : modèles (incluant `Card.php`)
- `app/Views` : vues
- `db/init.php` : script d'initialisation de la base

Fonctionnalités:
- Inscription / connexion
- Page jeu : choisir nombre de paires (3-12)
- Classement top 10 (meilleur score = plus petit score)
- Profil utilisateur avec historique
