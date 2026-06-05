<?php
require_once __DIR__ . '/outils.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_question'], $_POST['choix'])) {
    
    $id_question = $_POST['id_question'];
    $choix_utilisateur = $_POST['choix']; 

    try {
        $pdo = connexionBdd();
        
       
        $stmt = $pdo->prepare("SELECT * FROM question WHERE id = ?");
        $stmt->execute([$id_question]);
        $question = $stmt->fetch();

    } catch (Exception $e) {
        die("Erreur : " . $e->getMessage());
    }
} else {
    
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Resultat du Quiz - Pilates</title>
</head>
<body>
    <h1>Resultat du Quiz</h1>

    <?php if ($question) : ?>
        <p>Question : <?php echo $question['texte_question']; ?></p>
        <p>Votre reponse : <?php echo $choix_utilisateur; ?></p>

        <?php 
        
        if ($choix_utilisateur === $question['reponse']) : 
        ?>
            <p>Felicitation ! Vous avez fourni la bonne reponse</p>
        <?php else : ?>
            <p>Oupsss.. ce n'est pas la bonne reponse</p>
        <?php endif; ?>

    <?php else : ?>
        <p>La question demandee n'existe pas.</p>
    <?php endif; ?>

    <p><a href="hasard.php">Tenter une autre question</a></p>
    <p><a href="index.php">Accueil</a></p>
</body>
</html>