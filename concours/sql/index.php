<?php 
require_once __DIR__ . '/outils.php';
$pdo = connexionBdd();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil - Concours Pilates</title>
</head>
<body>
    <h1>Le Grand Quiz du Pilates</h1>
    <p>Bienvenue ! Venez tester vos connaissances sur le Pilates et tentez d'obtenir le meilleur score !</p>

    <p><a href="hasard.php">Une question au hasard.</a></p>
</body>
</html>