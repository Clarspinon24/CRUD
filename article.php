<?php 

if (!isset($_GET['s']) || empty($_GET['s'])){
    die ('Erreur : Slug non fourni');
}

$slug = htmlspecialchars($_GET['s']);

try{
    $pdo=  new PDO('mysql:host=localhost;dbname=security', 'root', '');
} catch(PDOEXception) {
    die('Erreur : ' . $e->getMessage());
}

    $verif_slug = $pdo->prepare('SELECT * FROM article WHERE slug = :slug');
    $verif_slug->execute(['slug'=> $slug]);

    if($verif_slug->rowCount() != 0){
      die('Erreur : Aucun article trouvé' . $e->getMessage());
    } 

    $article = $verif_slug->fetch();

?>

<h1><?= $article['title'] ?></h1>
<p><?= $article['content'] ?></p>