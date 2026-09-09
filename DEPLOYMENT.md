# Memory MVC (PHP) - Mini projet

Petit projet Memory en PHP orienté objet suivant la méthode MVC.

## Prérequis
- PHP 7.4+ (avec extensions PDO MySQL)
- MySQL/MariaDB
- Serveur Apache avec mod_rewrite activé

---

## Installation locale (Laragon)

1. Placer le dossier `Memory` dans le répertoire web (ex: `c:\laragon\www\Site\`).

2. Initialiser la base MySQL en exécutant dans PowerShell:

```powershell
php db/init.php
```

3. Ouvrir `http://localhost/Site/Memory/public/` dans votre navigateur.

---

## Déploiement sur Plesk

### 1. Configuration de la base de données

1. Dans Plesk, créez une base de données MySQL nommée `memory`
2. Créez un utilisateur MySQL avec tous les privilèges sur cette base
3. Importez le fichier `database/memory.sql` via phpMyAdmin ou l'interface Plesk

### 2. Configuration de l'application

1. Modifiez `app/config.php` avec vos identifiants de base de données:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'votre_nom_base');
define('DB_USER', 'votre_utilisateur');
define('DB_PASS', 'votre_mot_de_passe');
define('BASE_URL', 'https://votre-domaine.com/');
```

### 3. Configuration du serveur

**Option A: Racine DocumentRoot = dossier `public/`** (Recommandé)
- Dans Plesk, définissez le DocumentRoot vers le dossier `public/`
- Les `.htaccess` gèreront automatiquement le routing

**Option B: Racine DocumentRoot = dossier principal `Memory/`**
- Le fichier `index.php` à la racine redirigera automatiquement vers `public/`
- Les `.htaccess` à la racine et dans `public/` gèreront le routing

### 4. Vérifications

- ✅ Mod_rewrite activé (généralement activé par défaut sur Plesk)
- ✅ PHP 7.4+ avec extension PDO MySQL
- ✅ Permissions en écriture sur `app/data/` (si besoin de logs)

---

## Structure du projet

```
Memory/
├── index.php              # Redirecteur vers public/ (si racine = Memory/)
├── .htaccess             # Redirection racine vers public/
├── app/
│   ├── config.php        # Configuration (DB, chemins)
│   ├── Controllers/      # Contrôleurs MVC
│   ├── Models/           # Modèles MVC
│   └── Views/            # Vues (templates)
├── core/                 # Classes de base (Router, Controller, Model)
├── database/             # Fichier SQL d'installation
├── db/
│   └── init.php          # Script d'initialisation auto MySQL
└── public/               # Point d'entrée web (DocumentRoot recommandé)
    ├── index.php         # Bootstrap de l'application
    ├── .htaccess         # Routing
    ├── css/
    └── js/
```

---

## Fonctionnalités

- ✨ Inscription / Connexion utilisateur
- 🎮 Jeu Memory avec choix de paires (3-12)
- 🏆 Classement top 10 (meilleur score = plus petit score)
- 👤 Profil utilisateur avec historique des parties
- 📱 Design responsive

---

## Différences avec Livre-D'OR

Ce projet utilise la même architecture que **Livre-D'OR** (qui fonctionne parfaitement sur Plesk et Laragon):

✅ **Chemins relatifs dynamiques** (pas de chemins hardcodés)
✅ **Configuration centralisée** avec constantes de chemins
✅ **MySQL/MariaDB** (compatible serveurs partagés)
✅ **.htaccess flexible** pour différentes configurations serveur
✅ **Routing avec paramètre `?r=`** pour compatibilité maximale

---

## Support

Pour toute question, consultez la documentation de Livre-D'OR qui utilise la même architecture.
