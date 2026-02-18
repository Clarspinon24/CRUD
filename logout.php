<?php
session_start();
session_destroy(); // On supprime toutes les données de session
header('Location: index.php'); // On redirige vers l'accueil
exit();