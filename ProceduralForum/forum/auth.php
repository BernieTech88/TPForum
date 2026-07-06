<?php
session_start();
require_once('db/connex.php');

$nom_utilisateur = trim($_POST['nom_utilisateur'] ?? '');
//Récupère le nom d'utilisateur envoyé par le formulaire
// trim() enlève les espaces inutiles

$mot_de_passe    = $_POST['mot_de_passe'] ?? '';
// Récupère le mot de passe envoyé par le formulaire

$sql = "SELECT id, nom, nom_utilisateur, mot_de_passe
        FROM utilisateur
        WHERE nom_utilisateur = ?";
// Requête SQL pour récupérer l'utilisateur correspondant au nom d'utilisateur

$stmt = mysqli_prepare($connex, $sql);
mysqli_stmt_bind_param($stmt, "s", $nom_utilisateur);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
// Récupère le résultat de la requête

if(mysqli_num_rows($result) === 1){
// Vérifie qu'un seul utilisateur correspond
    $user = mysqli_fetch_assoc($result);

    if(password_verify($mot_de_passe, $user['mot_de_passe'])){

        session_regenerate_id();
// Regénère l'ID de session pour éviter les attaques de fixation de session

        $_SESSION['user_id']  = $user['id'];
        // Stocke l'ID de l'utilisateur dans la session
        $_SESSION['username'] = $user['nom_utilisateur'];
         // Stocke le nom d'utilisateur dans la session
        $_SESSION['name']     = $user['nom'];
        // Stocke le nom réel de l'utilisateur dans la session
        header('Location:index.php');
        exit;

    } else {
        header('Location:login.php?msg=2');
        exit;
    }

} else {
    header('Location:login.php?msg=1');
    exit;
}
