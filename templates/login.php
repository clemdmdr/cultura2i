<?php

// Si la page est appelee directement par son adresse, on redirige en passant pas la page index
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
    header("Location:../index.php?view=login");
    die("");
}

?>

<div class="form-container">
    <h2>Connexion</h2>

    <form role="form" action="controleur.php" method="post">
        <input type="email" class="form-control" id="email" name="email" value="" placeholder="Email :">
        <input class="form-control" id="pwd" name="passe" value="" type="password" placeholder="Mot de passe :">
        <button type="submit" name="action" value="Connexion" class="btn-submit">Se connecter</button>
    </form>
</div>