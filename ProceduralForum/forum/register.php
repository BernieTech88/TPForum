<?php
require_once "check-session.php";
require_once "header.php";

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom             = trim($_POST['nom'] ?? '');
    $nom_utilisateur = trim($_POST['nom_utilisateur'] ?? '');
    $mot_de_passe    = $_POST['mot_de_passe'] ?? '';
    $date_naissance  = $_POST['date_naissance'] ?? '';

    if ($nom === '' || $nom_utilisateur === '' || $mot_de_passe === '' || $date_naissance === '') {
        $errors[] = 'Tous les champs sont obligatoires.';
    }

    if (empty($errors)) {

        $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        $sql = "INSERT INTO utilisateur (nom, nom_utilisateur, mot_de_passe, date_naissance)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($connex, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, 'ssss', $nom, $nom_utilisateur, $hash, $date_naissance);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?msg=created");
                exit;
            } else {
                $errors[] = 'Erreur lors de la création (nom utilisateur déjà utilisé ?).';
            }

            mysqli_stmt_close($stmt);

        } else {
            $errors[] = 'Erreur interne.';
        }
    }
}
?>

<h2>Créer un utilisateur</h2>

<?php foreach ($errors as $e): ?>
    <p class="error"><?= htmlspecialchars($e); ?></p>
<?php endforeach; ?>

<form method="post" action="register.php">
    <label>Nom complet :</label>
    <input type="text" name="nom" required>

    <label>Nom utilisateur :</label>
    <input type="text" name="nom_utilisateur" required>

    <label>Mot de passe :</label>
    <input type="password" name="mot_de_passe" required>

    <label>Date de naissance :</label>
    <input type="date" name="date_naissance" required>

    <button type="submit" class="btn btn-green">Créer</button>
</form>

<?php require_once "footer.php"; ?>
