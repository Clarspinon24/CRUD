<?php 

if (!isset($_GET['s']) || empty($_GET['s'])){
    die ('Erreur : Slug non fourni');
}

$slug = htmlspecialchars($_GET['s']);

try{
    $pdo=  new PDO('mysql:host=localhost;dbname=security', 'root', '');
} catch(PDOEXception $e) {
    die('Erreur : ' . $e->getMessage());
}


   
    $update = $pdo->prepare('SELECT * FROM article WHERE slug = :slug');
    $update->execute();

    $article = $update->fetch();

    if(!$article){
      die('Erreur : Aucun article trouvé');
    } 

  

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un article</title>
</head>
<body>
    <h1><?= $article['title'] ?></h1>

<form action="" method="post">

    <label for="title">Titre</label>
    <input type="text" name="title" id="title" placolder="<? $article['title'] ?>">
    <br>

    <label for="slug">Slug</label>
    <input type="text" name="slug" id="slug" value="<?$article['slug'] ?>">
    <br>

    <label for="content">Contenu</label>
    <textarea name="content" id="content"><? $article['content'] ?></textarea>
    <br>

    <button type="submit">Enregistrer les modifications</button>
</form>

</body>
</html>
