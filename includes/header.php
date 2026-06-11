<?php
// On récupère les catégories dynamiquement pour le menu
require_once __DIR__ . '/db.php';
$categories = $pdo->query("SELECT id, libelle FROM Categorie ORDER BY libelle")->fetchAll();

// Catégorie active (si présente dans l'URL)
$catActive = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MGLSI News</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="index.php" class="logo">MGLSI<span>News</span></a>
            <nav class="main-nav">
                <ul>
                    <li>
                        <a href="index.php" class="<?= $catActive === 0 ? 'active' : '' ?>">
                            Tous les articles
                        </a>
                    </li>
                    <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="index.php?categorie=<?= $cat['id'] ?>"
                               class="<?= $catActive === (int)$cat['id'] ? 'active' : '' ?>">
                                <?= htmlspecialchars($cat['libelle']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
