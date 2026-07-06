<?php
require_once 'header.php';

// Si l'utilisateur n'est pas connecté, on le redirige vers l'accueil
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
// Récupère l'ID de l'article dans l'URL
// Convertit en entier pour éviter les injections
// Si aucun ID n'est fourni, la valeur sera 0
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$sql = "DELETE FROM article
        WHERE id = ? AND id_utilisateur = ?";
// Requête SQL : supprime l'article seulement si
// l'ID correspond et que l'article appartient à l'utilisateur connecté
$stmt = mysqli_prepare($connex, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'ii', $id, $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: index.php");
exit;
