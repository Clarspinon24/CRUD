<?php 
require_once 'config.php'; 
require_once 'header.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['csrf_token']) {
        die('Erreur de sécurité : Token invalide.');
    }

    $pseudo = $_POST['pseudo'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $hash = password_hash($password, PASSWORD_DEFAULT);

  
    $check = $pdo->prepare('SELECT * FROM user WHERE email = :email OR pseudo = :pseudo ');
    $check->execute(['email' => $email , 'pseudo' => $pseudo]);
    $userExists = $check->fetch();

    if ($userExists) {
        echo '<p>Ce pseudo ou cet email est déjà utilisé</p>';
    } else {
     
        $insert = $pdo->prepare('INSERT INTO user (pseudo, email, password) VALUES (:pseudo, :email, :pass)');
        $insert->execute([
            'pseudo' => $pseudo,
            'email'  => $email,
            'pass'   => $hash
        ]);
        header('Location: connection.php');
    }
} 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>
<body>
    <h1>Inscription</h1>
        <form action="" method="post"> 
            <input type="hidden" name="token" value="<?= $_SESSION['csrf_token'] ?>">

            <div class="form-group">
                <label for="pseudo">Pseudo :</label>
                <input type="text" name="pseudo" id="pseudo" required>
            </div>

            <div class="form-group">
                <label for="email">Adresse mail :</label>
                <input name="email" type="email" id="email" pattern=".+@gmail\.com" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe :</label>
                <input type="password" name="password" id="password" required>
            </div>

            <div class="actions">
                <button type="submit">Valider</button>
                <a href="connection.php">Connexion</a>
            </div>
        </form>
</body>
</html>