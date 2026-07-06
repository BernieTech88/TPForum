<?php
session_start();
require_once "db/connex.php";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Forum du Collège Maisonneuve</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Forum du Collège Maisonneuve</h1>

    <nav>
        <a href="index.php">Accueil</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="article-create.php">Créer un article</a>
            <a href="logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="login.php">Connexion</a>
            <a href="register.php">Créer un compte</a>
        <?php endif; ?>
    </nav>

    <?php if (isset($_SESSION['user_id'])): ?>
        <p class="connected-user">
            Connecté en tant que :
            <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>
        </p>
    <?php endif; ?>
</header>

<main>
