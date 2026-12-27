<?php

// Si la page est appelée directement par son adresse, on redirige en passant pas la page index
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
	header("Location:../index.php");
	die("");
}

?>
<!DOCTYPE html>
<html lang="fr">

<!-- **** H E A D **** -->
<head>	
	<meta charset="utf-8">
	<title>Cultura'2i</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/cards.css">
    <link rel="stylesheet" type="text/css" href="css/navbar.css">


    <script src="js/ui.js"></script>
</head>

<body>

<nav>
    <div class="nav-gauche">
        <a href="index.php"><img src="ressources/Cultura2i_logo.png" alt="Cultura'2i"></a>
        <a href="index.php?view=films">Films</a>
        <a href="index.php?view=series">Séries</a>
    </div>
    <div class="nav-droite">
		<form action="index.php" method="GET" style="display: flex; align-items: center;">
			<input type="hidden" name="view" value="recherche">
			<input type="text" name="q" placeholder="Rechercher..." class="input-recherche" value="<?= htmlspecialchars(stripslashes(valider('q'))) ?>">
			<button type="submit" class="btn-recherche">🔍</button>
		</form>
    <?php if (!empty($_SESSION["connecte"])) : ?>
        <a href="index.php?view=profil">Bonjour <?php echo htmlspecialchars($_SESSION["pseudo"]); ?></a>
        <a href="controleur.php?action=Logout" class="btn-inscription">Se déconnecter</a>
    <?php else : ?>
        <a href="index.php?view=login">Connexion</a>
        <a href="index.php?view=inscription" class="btn-inscription">Inscription</a>
    <?php endif; ?>
</div>
</nav>

<?php
	$msg = valider("msg");
	if ($msg) echo "<div class='alert'>" . htmlspecialchars(stripslashes($msg)) . "</div>";
?>

