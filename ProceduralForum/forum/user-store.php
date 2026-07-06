<?php
require_once "db/connex.php";

$nom             = trim($_POST['nom'] ?? '');
$nom_utilisateur = trim($_POST['nom_utilisateur'] ?? '');
$mot_de_passe    = $_POST['mot_de_passe'] ?? '';
$date_naissance  = $_POST['date_naissance'] ?? '';

if ($nom === '' || $nom_utilisateur === '' || $mot_de_passe === '' || $date_naissance === '') {
    die("Tous les champs sont obligatoires.");
}

$hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

$sql = "INSERT INTO utilisateur (nom, nom_utilisateur, mot_de_passe, date_naissance)
        VALUES (?, ?, ?, ?)";

$stmt = mysqli_prepare($connex, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $nom, $nom_utilisateur, $hash, $date_naissance);

if (mysqli_stmt_execute($stmt)) {
    header("Location: login.php");
    exit;
} else {
    echo "Erreur : nom utilisateur déjà utilisé.";
}
