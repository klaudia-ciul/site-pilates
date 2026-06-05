<?php 

require_once __DIR__ . '/outils.php';

try {
   
    $pdo = connexionBdd();
    $stmt = $pdo->query("SELECT * FROM question ORDER BY id ASC");
    $questions = $stmt->fetchAll(); 
    
} catch (Exception $e) {
    
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration - Concours Pilates</title>
</head>
<body>
    <h1>Espace Administration du Concours</h1>
    <p>Cette page va nous permettre de gérer les questions du quiz Pilates.</p>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Question sur le Pilates</th>
                <th>Réponse attendue</th>
                <th>Points</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($questions as $q) : ?>
            <tr>
                <td><?php echo $q['id']; ?></td>
                <td><?php echo $q['texte_question']; ?></td>
                <td><?php echo $q['reponse']; ?></td>
                <td><?php echo $q['points']; ?> pts</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>