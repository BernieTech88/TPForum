<?php
require_once "check-session.php";
require_once "header.php";

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom_utilisateur = trim($_POST['nom_utilisateur'] ?? '');
    $mot_de_passe    = $_POST['mot_de_passe'] ?? '';

    if ($nom_utilisateur === '' || $mot_de_passe === '') {
        $errors[] = 'Nom utilisateur et mot de passe obligatoires.';
    } else {

        $sql = "SELECT id, nom_utilisateur, mot_de_passe
                FROM utilisateur
                WHERE nom_utilisateur = ?";

        $stmt = mysqli_prepare($connex, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 's', $nom_utilisateur);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($user = mysqli_fetch_assoc($result)) {

                if (password_verify($mot_de_passe, $user['mot_de_passe'])) {

                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['username']  = $user['nom_utilisateur'];

                    header('Location: index.php');
                    exit;

                } else {
                    $errors[] = 'Mot de passe incorrect.';
                }

            } else {
                $errors[] = 'Utilisateur introuvable.';
            }

            mysqli_stmt_close($stmt);

        } else {
            $errors[] = 'Erreur interne.';
        }
    }
}
?>

<h2>Connexion</h2>

<?php foreach ($errors as $e): ?>
    <p class="error"><?= htmlspecialchars($e); ?></p>
<?php endforeach; ?>

<form method="post" action="login.php">
    <label>Nom utilisateur :</label>
    <input type="text" name="nom_utilisateur" required>

    <label>Mot de passe :</label>
    <input type="password" name="mot_de_passe" required>

    <button type="submit" class="btn btn-green">Connexion</button>
</form>

<?php require_once "footer.php"; ?>
