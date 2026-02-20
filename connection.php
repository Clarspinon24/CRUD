<?php 
require_once 'config.php'; 
require_once 'header.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    if (!isset($_POST['token']) || $_POST['token'] !== $_SESSION['csrf_token']) {
        die('Erreur de sécurité : Token invalide.');
    }

        
    $stmt = $pdo->prepare('SELECT * FROM user WHERE pseudo = :pseudo AND email = :email');
    $stmt->execute(['pseudo' => $_POST['pseudo'],'email' => $_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
      

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['pseudo'] = $user['pseudo'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];


        header('Location: index.php');
         exit();

    } else {
        echo "Identifiants incorrects.";
    }

   
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connection</title>
</head>
<body>
    <h1>Connection</h1>
     <form action="" method="post">
        
       <input type="hidden" name="token" value="<?= $_SESSION['csrf_token']?>" ; ?>

        <div class="form-group">
        <label for="pseudo">Pseudo :</label>
        <input type="text" name="pseudo" id="pseudo">
        </div>
        
        <div class="form-group">
        <label for="mail">Adresse mail</label>
        <input  name="email" type="email" id="email" pattern=".+@gmail\.com" size="30" required />
        </div>

        <div class="form-group">
        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password">
        </div>

         <div class="actions">
        <button type="submit">Valider</button>
        </div>
    </form>
</body>