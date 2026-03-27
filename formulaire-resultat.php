<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Résultat</title>
</head>
<body>

<h1>Résultat du formulaire</h1>

<?php

echo "<p>Pseudo : " . $_GET["pseudo"] . "</p>";
echo "<p>Email : " . $_GET["email"] . "</p>";

echo "<p>Catégories :</p><ul>";
foreach($_GET["categories"] as $cat) {
    echo "<li>$cat</li>";
}
echo "</ul>";

echo "<p>Newsletter : " . $_GET["newsletter"] . "</p>";

if($_GET["newsletter"] == "oui") {
    echo "<p>Fréquence : " . $_GET["frequence"] . "</p>";
}

// Liens vers pages
echo "<h2>Liens utiles :</h2>";

foreach($_GET["categories"] as $cat) {
    if($cat == "bienfaits") {
        echo '<a href="bienfaits.html">Voir les bienfaits</a><br>';
    }
    if($cat == "exercices") {
        echo '<a href="exercices.html">Voir les exercices</a><br>';
    }
    if($cat == "nutrition") {
        echo '<a href="nutrition.html">Voir la nutrition</a><br>';
    }
}

?>

</body>
</html>