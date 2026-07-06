<?php
require_once "header.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$titre   = trim($_POST['titre'] ?? '');
// Récupère le titre envoyé par le formulaire
// trim() enlève les espaces inutiles
// ?? '' évite une erreur si le champ n'existe pas

$contenu = trim($_POST['article'] ?? '');
// Récupère le contenu de l'article

if ($titre === '' || $contenu === '') {
    // Vérifie que les champs obligatoires ne sont pas vides
    die("Titre et contenu obligatoires.");
}

$sql = "INSERT INTO article (titre, article, id_utilisateur)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($connex, $sql);

if (!$stmt) {
    die("Erreur interne.");
}

mysqli_stmt_bind_param($stmt, "ssi", $titre, $contenu, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header("Location: index.php");
exit;
