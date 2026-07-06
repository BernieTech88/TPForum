<?php
require_once "header.php"; // session_start() + connexion DB

// Récupération de tous les articles
$sql = "SELECT a.id, a.titre, a.article, a.id_utilisateur, u.nom_utilisateur
        FROM article a
        JOIN utilisateur u ON a.id_utilisateur = u.id
        ORDER BY a.id DESC";

$result = mysqli_query($connex, $sql);
$articles = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<h2>Liste des articles</h2>

<?php foreach ($articles as $article): ?>
    <div class="article">

        <h3><?= htmlspecialchars($article['titre']); ?></h3>

        <p><?= nl2br(htmlspecialchars($article['article'])); ?></p>

        <p class="auteur">
            Par : <?= htmlspecialchars($article['nom_utilisateur']); ?>
        </p>

        <?php
        // Afficher les boutons uniquement si l'utilisateur connecté est l'auteur
        if (isset($_SESSION['user_id']) && $article['id_utilisateur'] == $_SESSION['user_id']):
        ?>
            <a href="article-edit.php?id=<?= $article['id']; ?>" class="btn btn-blue">
                Modifier
            </a>

            <a href="article-delete.php?id=<?= $article['id']; ?>" class="btn btn-red"
               onclick="return confirm('Supprimer cet article ?');">
                Supprimer
            </a>
        <?php endif; ?>

    </div>
<?php endforeach; ?>

<?php require_once "footer.php"; ?>
