<?php 
require_once __DIR__ . '/outils.php';

try {
    $pdo = connexionBdd();
    
    
    $stmt = $pdo->query("SELECT *, RAND() AS hasard FROM question ORDER BY hasard ASC LIMIT 1");
    
    
    
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Question au hasard - Pilates</title>
</head>
<body>
    <h1>Zone Quiz - Question Aléatoire</h1>
    
    <p><?php echo $question['texte_question']; ?></p>

    <p><a href="index.php">Accueil</a></p>
</body>
</html>