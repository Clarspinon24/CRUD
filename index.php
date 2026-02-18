<?php 
require_once 'config.php'; 
require_once 'header.php'; 

if (isset($_GET['delete_s'])) {

    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo "Erreur : Vous devez être admin pour supprimer.";
        header('Refresh: 2; url=index.php'); 
        exit();
    } else {   
        $delete = $pdo->prepare('DELETE FROM article WHERE slug = :slug');
        $delete->execute(['slug' => $_GET['delete_s']]);
        echo "<p>L'article a bien été supprimé ! Redirection...</p>";
        header('Refresh: 2; url=index.php'); 
        
    }
}
$read = $pdo->prepare('SELECT * FROM article');
$read->execute();
$articles = $read->fetchAll(PDO::FETCH_ASSOC);

?>


<header>
    <a href="index.php">Accueil</a> | 

    <?php if (isset($_SESSION['pseudo'])): ?>
        <span>Bienvenue, <strong><?= htmlspecialchars($_SESSION['pseudo']) ?></strong> (<?= $_SESSION['role'] ?>)</span> | 
        <a href="logout.php">Déconnexion</a>
    <?php else: ?>
        <a href="inscription.php">Inscris-toi</a> | 
        <a href="connection.php">Connexion</a>
    <?php endif; ?>
</header>
<body>
    <h1>Tous les articles</h1>

    <?php if (empty($articles)): ?>
        <p>Aucun article trouvé.</p>
    <?php else: ?>
        <?php foreach ($articles as $article): ?>
            <div>
                <h2><?= htmlspecialchars($article['title']) ?></h2>
                <p><?= htmlspecialchars($article['content']) ?></p>
                
                <a href="update.php?s=<?= htmlspecialchars($article['slug']) ?>">Modifier</a>
                
                <a href="index.php?delete_s=<?= htmlspecialchars($article['slug']) ?>" 
                   onclick="return confirm('Supprimer ?')">Supprimer</a>
            </div>
            <hr>
        <?php endforeach; ?>
    <?php endif; ?>

    <a href="create.php">Ajouter un article</a>
</body>
</html>