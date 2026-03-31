<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Résultat - Devinette</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
<h1>Mon Pilates</h1>
</header>

<nav>
<a href="index.html">Accueil</a>
<a href="bienfaits.html">Bienfaits</a>
<a href="exercices.html">Exercices</a>
<a href="contact.html">Contact</a>
<a href="formulaire.html">Inscription</a>
<a href="questions.html">Jeu Questions</a>
<a href="devinette.php">Jeu Devinette</a>
</nav>

<main>

<section style="text-align:center; padding:40px;">

<?php

$bonneReponse = 1920;
$reponse = $_POST["reponse"];

if ($reponse == $bonneReponse) {

    echo "<h2>Bravo, vous avez gagné !</h2>";
    echo '<p><a href="index.html">Retour à l\'accueil</a></p>';

} elseif ($reponse > $bonneReponse) {

    echo "<h2>Trop grand</h2>";
    echo '<p><a href="devinette.php">Réessayer</a></p>';
    echo '<p><a href="index.html">Retour à l\'accueil</a></p>';

} else {

    echo "<h2>Trop petit</h2>";
    echo '<p><a href="devinette.php">Réessayer</a></p>';
    echo '<p><a href="index.html">Retour à l\'accueil</a></p>';

}

?>

</section>

</main>

<footer>
<p>© 2026 Mon Pilates</p>
</footer>

</body>
</html>