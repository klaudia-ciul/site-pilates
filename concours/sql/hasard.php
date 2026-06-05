<?php 
require_once __DIR__ . '/outils.php';

try {
    $pdo = connexionBdd();
    
    $stmt = $pdo->query("SELECT *, RAND() AS hasard FROM question ORDER BY hasard ASC LIMIT 1");
    $question = $stmt->fetch(); 
    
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
    <h1>Zone Quiz - Question Aleatoire</h1>
    
    <?php if ($question) : ?>
        <p><?php echo $question['texte_question']; ?></p>

        <form action="hasard-resultat.php" method="post">
            
            <input type="hidden" name="id_question" value="<?php echo $question['id']; ?>">

            <button type="submit" name="choix" value="Oui">Oui</button>
            <button type="submit" name="choix" value="Non">Non</button>

        </form>

    <?php else : ?>
        <p>Aucune question n'a ete trouvee dans la base de donnees.</p>
    <?php endif; ?>

    <p><a href="index.php">Accueil</a></p>
</body>
</html>