<?php 


try{
    $pdo=  new PDO('mysql:host=localhost;dbname=security', 'root', '');
} catch(PDOEXception $e) {
    die('Erreur : ' . $e->getMessage());
}

    $read = $pdo->prepare('SELECT * FROM article');
    $read->execute();

    $articles = $read->fetchAll(PDO::FETCH_ASSOC);

    if(!$articles){
      die('Erreur : Aucun article trouvé' . $e->getMessage());
    } 

  

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Tous les articles</h1>

    <?php foreach ($articles as $article): ?>
    
    <div>
    <h2><?= $article['title'] ?></h2>
    <p><?= $article['content'] ?></p>
    <a href="update.php?s=<?= $article['slug']?>">Modifier</a>
    <a href="delete.php">Supprimer</a>

    <div>
<?php endforeach; ?>
</body>
</html>

