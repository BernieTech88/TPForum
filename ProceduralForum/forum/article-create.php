<?php
require_once "header.php";
// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    echo "<p>Vous devez être connecté pour créer un article.</p>";
    require_once "footer.php";
    exit;
}
?>

<h2>Créer un article</h2>

<form action="article-store.php" method="post">
    <label>Titre :</label>
    <input type="text" name="titre" required>

    <label>Article :</label>
    <textarea name="article" rows="6" required></textarea>

    <button type="submit" class="btn btn-green">Publier</button>
</form>

<?php require_once "footer.php"; ?>
