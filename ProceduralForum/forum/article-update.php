<?php
require_once "header.php";

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    // Redirection vers la page de connexion
    exit;
}

$id      = (int)($_GET['id'] ?? 0);
// Récupère l'ID de l'article dans l'URL
// Convertit en entier pour éviter les injections

$titre   = trim($_POST['titre'] ?? '');
// Récupère le titre envoyé par le formulaire
// trim() enlève les espaces inutiles

$contenu = trim($_POST['article'] ?? '');
// Récupère le contenu de l'article

if ($id <= 0) {
    die("ID invalide.");
}

if ($titre === '' || $contenu === '') {
    die("Titre et contenu obligatoires.");
}

$sql = "UPDATE article
        SET titre = ?, article = ?
        WHERE id = ? AND id_utilisateur = ?";

$stmt = mysqli_prepare($connex, $sql);

if (!$stmt) {
    die("Erreur interne.");
}

mysqli_stmt_bind_param($stmt, "ssii", $titre, $contenu, $id, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: index.php");
exit;
