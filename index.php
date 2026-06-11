<?php
require_once __DIR__ . '/includes/db.php';

// Récupération du filtre catégorie
$catActive = isset($_GET['categorie']) ? (int) $_GET['categorie'] : 0;

// Requête : tous les articles OU filtrés par catégorie
if ($catActive > 0) {
    $stmt = $pdo->prepare(
        "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         WHERE a.categorie = :cat
         ORDER BY a.dateCreation DESC"
    );
    $stmt->execute(['cat' => $catActive]);

    $libelleStmt = $pdo->prepare("SELECT libelle FROM Categorie WHERE id = :id");
    $libelleStmt->execute(['id' => $catActive]);
    $catLibelle = $libelleStmt->fetchColumn();
    $titrePage = $catLibelle ? "Catégorie : " . htmlspecialchars($catLibelle) : "Catégorie introuvable";
} else {
    $stmt = $pdo->query(
        "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         ORDER BY a.dateCreation DESC"
    );
    $titrePage = "Tous les articles";
}
$articles = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<h1 class="page-title"><?= $titrePage ?></h1>

<?php if (empty($articles)): ?>
    <p class="empty">Aucun article disponible dans cette catégorie.</p>
<?php else: ?>
    <section class="articles-grid">
        <?php foreach ($articles as $article): ?>
            <article class="article-card">
                <span class="badge"><?= htmlspecialchars($article['categorie']) ?></span>
                <h2><?= htmlspecialchars($article['titre']) ?></h2>
                <p class="excerpt">
                    <?= htmlspecialchars(mb_substr($article['contenu'], 0, 160)) ?>&hellip;
                </p>
                <div class="meta">
                    <time><?= date('d/m/Y', strtotime($article['dateCreation'])) ?></time>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
