<?php

session_start();


if(!isset($_POST['token']) || ($_POST['token']!== $_SESSION['token_article_add'])){
    die('Erreur : Token Invalide') ;
}

unset($_SESSION['token_article_add']);


if(isset($_POST['title']) && !empty($_POST['title'])){
    $title = htmlspecialchars($_POST['title']);
} else{
    echo '<p>Le titre est obligatroire</p>';
}

if(isset($_POST['slug']) && !empty($_POST['slug'])){
    $slug = htmlspecialchars($_POST['slug']);
}else{
    echo '<p>Le slug est obligatroire</p>';

}

if(isset($_POST['content']) && !empty($_POST['content'])){
    $content = htmlspecialchars($_POST['content']);
}else{
    echo '<p>Le contenu est obligatroire</p>';
 
}


if(isset($title) && isset($slug)&& isset($content)){
    try{
        $pdo = new PDO('mysql:host=localhost;dbname=security', 'root', '');
    } catch (PDOEXception $e){
        die ('Erreur : '.$e->getMessage() );
    }

    $verif_slug = $pdo->prepare('SELECT * FROM article WHERE slug = :slug');
    $verif_slug->execute(['slug'=> $slug]);

    if($verif_slug->rowCount()>0){
        echo '<p>Le slug est déjà utilisé </p>';
     
    } else{
        $insert = $pdo->prepare('INSERT INTO article (title,slug, content) VALUES (:title, :slug, :content)');

        $insert->execute([
            'title' => $title,
            'slug' => $slug,
            'content' =>$content
        ]);
        echo '<p>Article ajouté avec succès ! Redirection en cours...</p>';
        header('Refresh: 3; url=index.php'); 
        exit();
    }

}



?>