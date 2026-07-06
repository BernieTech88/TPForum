<?php

// Connexion à la base de données MySQL
$connex = mysqli_connect("localhost", "root", "a@d8Mi2B+L\$t", "forum");

// Vérification de la connexion
if (!$connex) {
    die("Erreur de connexion à la base de données : " . mysqli_connect_error());
}

// Encodage UTF-8 recommandé
mysqli_set_charset($connex, "utf8mb4");

?>
