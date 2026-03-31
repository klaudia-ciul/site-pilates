<!DOCTYPE html>
<html lang="fr">

<head>
<meta charset="UTF-8">
<title>Devinette - Mon Pilates</title>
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

<h2>Devinette Pilates</h2>

<p>En quelle année Joseph Pilates a-t-il créé la méthode Pilates ?</p>

<form action="devinette-resultat.php" method="POST">

<label for="reponse">Votre réponse :</label><br>
<input type="number" id="reponse" name="reponse" required>

<br><br>

<button type="submit">Valider</button>

</form>

</section>

</main>

<footer>
<p>© 2026 Mon Pilates</p>
</footer>

</body>
</html>