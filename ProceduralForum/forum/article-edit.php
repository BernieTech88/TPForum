<?php
require_once 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo '<p>Vous devez être connecté.</p>';
    require_once 'footer.php';
    exit;
}

$id = (int)($_GET['id'] ?? 0);
// Récupère l'ID passé dans l'URL
// Convertit en entier pour éviter les injections
// Si aucun ID n'est fourni, la valeur sera 0

if ($id <= 0) {
    // Vérifie que l'ID est valide
    echo '<p>ID invalide.</p>';
    require_once 'footer.php';
    exit;
}

$sql = "SELECT id, titre, article, id_utilisateur
        FROM article
        WHERE id = ?";
// Requête SQL pour récupérer l'article à modifier


$stmt = mysqli_prepare($connex, $sql);
// Préparation de la requête
mysqli_stmt_bind_param($stmt, 'i', $id);
// Lie l'ID de l'article
mysqli_stmt_execute($stmt);
// Exécute la requête
$result = mysqli_stmt_get_result($stmt);
// Récupère le résultat
$article = mysqli_fetch_assoc($result);
// Transforme le résultat en tableau associatif
mysqli_stmt_close($stmt);
// Ferme la requête préparée


// Vérification de propriété : seul l'auteur peut modifier
if (!$article || $article['id_utilisateur'] !== $_SESSION['user_id']) {
    echo '<p>Article introuvable ou vous n\'êtes pas propriétaire.</p>';
    require_once 'footer.php';
    exit;
}
?>

<h2>Modifier l'article</h2>

<form method="post" action="article-update.php?id=<?= $id ?>">
    <label>Titre :</label>
    <input type="text" name="titre" value="<?= htmlspecialchars($article['titre']); ?>" required>

    <label>Article :</label>
    <textarea name="article" rows="6" required><?= htmlspecialchars($article['article']); ?></textarea>

    <button class="btn btn-yellow" type="submit">Mettre à jour</button>
</form>

<?php require_once 'footer.php'; ?>
