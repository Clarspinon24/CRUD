<?php 
try {
    $pdo = new PDO('mysql:host=localhost;dbname=security;charset=utf8', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException ) {

    die('Erreur de connexion : ' . $e->getMessage());
}


if (isset($_GET['delete_s'])) {
    $delete = $pdo->prepare('DELETE FROM article WHERE slug = :slug');
    $delete->execute(['slug' => $_GET['delete_s']]);
    header('Location: index.php');
    exit();
}

$read = $pdo->prepare('SELECT * FROM article');
$read->execute();

$articles = $read->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
</head>
<body>
    <h1>Tous les articles</h1>

    <?php if (empty($articles)): ?>
        <p>Aucun article trouvé dans la base de données.</p>
    <?php else: ?>
        
        <?php foreach ($articles as $article): ?>
            <div>
                <h2><?= htmlspecialchars($article['title']) ?></h2>
                <p><?= htmlspecialchars($article['content']) ?></p>
                <a href="update.php?s=<?= $article['slug'] ?>">Modifier</a>
                <a href="index.php?delete_s=<?= $article['slug'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </div>
            <hr>
        <?php endforeach; ?>

    <?php endif; ?>

     <a href="create.php">Ajouter un article </a>
</body>
</html>
