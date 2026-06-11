# MGLSI News — Version 1 (sans MVC)

Application web de consultation d'articles par catégorie.
Projet du cours **Architecture Logicielle** — Master GLSi (ESP / UCAD).

## Fonctionnalités

- Page d'accueil affichant **tous les articles**.
- **Menu de navigation** présent sur toutes les pages.
- Filtrage des articles par **catégorie** (clic sur Sport, Éducation, etc.).
- Menu des catégories **généré dynamiquement** depuis la base de données : toute nouvelle catégorie ajoutée en base apparaît automatiquement, sans toucher au code.

## Technologies

HTML5 · CSS3 · PHP (PDO) · MySQL

## Stack / Architecture

Version 1 : **sans MVC**, code structuré simplement.
Les pages PHP incluent une connexion PDO (`includes/db.php`) et des partials communs (`header.php`, `footer.php`).

## Installation (XAMPP)

1. Cloner le dépôt dans le dossier `htdocs` de XAMPP :
   ```
   cd C:\xampp\htdocs
   git clone https://github.com/b-moussa-D/mglsi-news-v1.git
   ```
2. Démarrer **Apache** et **MySQL** depuis le panneau XAMPP.
3. Importer la base de données :
   - Ouvrir phpMyAdmin → http://localhost/phpmyadmin
   - Onglet **Importer** → choisir `mglsi_news.sql` → Exécuter.
   - (La base `mglsi_news` et les tables sont créées automatiquement.)
4. Vérifier les identifiants dans `includes/db.php`
   (par défaut XAMPP : utilisateur `root`, mot de passe vide).
5. Ouvrir l'application : http://localhost/mglsi-news-v1/

> Note : le script SQL crée aussi un utilisateur `mglsi_user`. Pour XAMPP en local,
> la connexion par défaut utilise `root`. Adapte `includes/db.php` si tu préfères
> utiliser `mglsi_user` / `passer`.

## Structure du projet

```
mglsi-news-v1/
├── index.php            # Page principale (liste + filtre catégorie)
├── mglsi_news.sql       # Script de création de la base
├── assets/
│   └── style.css        # Styles
└── includes/
    ├── db.php           # Connexion PDO
    ├── header.php       # En-tête + menu dynamique
    └── footer.php       # Pied de page
```

## Version 2 (à venir)

Reprise du projet avec l'architecture **MVC** en conservant les mêmes fonctionnalités.
