<?php 
session_start();

if(!isset($_SESSION ['token_article_add']) || empty($_SESSION ['token_article_add'])){
    $_SESSION['token_article_add']= bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout d'un article</title>
</head>
<body>
    <h1>Ajout d'un article</h1>
     <form action="traitement.php" method="post">
        <input type="hidden" name="token" value="<?=$_SESSION['token_article_add']; ?>">
        <label for="title">Titre</label>
        <input type="text" name="title" id="title">
        <br>
        <label for="slug">Slug</label>
        <input type="text" name="slug" id="slug">
        <br>
        <label for="content">Contenu</label>
        <textarea name="content" id="content"></textarea>
        <br>
        <button type="submit">Ajouter</button>
    </form>
</body>
</html>

