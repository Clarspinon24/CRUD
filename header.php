<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/formulaire.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/home.css">
</head>
<body>
    
<header >
    <div class="menu">
          <a href="index.php">Accueil</a> | 

    <?php if (isset($_SESSION['pseudo'])): ?>
        <span>Bienvenue, <strong><?= htmlspecialchars($_SESSION['pseudo']) ?></strong> (<?= $_SESSION['role'] ?>)</span> | 
        <a href="logout.php">Déconnexion</a>
    <?php else: ?>
        <a href="inscription.php">Inscris-toi</a> | 
        <a href="connection.php">Connexion</a>
    <?php endif; ?>
    </div>
  
</header>
    
