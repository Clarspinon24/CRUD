<?php 

require_once "config.php";
require_once 'header.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php?error=acces_refuse');
    exit();
}

if (!isset($_GET['s']) || empty($_GET['s'])){
    die ('Erreur : Slug non fourni');
}


$slug_url = $_GET['s']; 

try {
    $pdo = new PDO('mysql:host=localhost;dbname=security;charset=utf8', 'root', '');
       $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die('Erreur : ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $modif = $pdo->prepare('UPDATE article SET title = :title, content = :content WHERE slug = :slug_id');
    
    $modif->execute([
        'title'    => $title,
        'content'  => $content,
        'slug_id'  => $slug_url
    ]);

    echo '<p>article a été mis à jour !</p>';
}

$query = $pdo->prepare('SELECT * FROM article WHERE slug = :slug');
$query->execute(['slug' => $slug_url]);
$article = $query->fetch();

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

    <input type="hidden" name="token" value="<?= $_SESSION['csrf_token']?>" ; ?>

    <div class="form-group">
    <label for="title">Titre</label>
    <input type="text" name="title" id="title" value="<?= $article['title'] ?>">
    </div>

    <div class="form-group">
    <label for="content">Contenu :</label>
    <textarea name="content" id="content"><?= $article['content'] ?></textarea>
    </div>

    <div class="actions">
    <button type="submit">Enregistrer les modifications</button>  
    <a href="index.php">retour</a>
    </div>
</form>

</body>
</html>
