<?php

// Si la page est appelée directement par son adresse, on redirige en passant pas la page index
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
    header("Location:../index.php?view=login");
    die("");
}
?>



<div class="form-container">

    <div class="page-header">
        <h2>Inscription</h2>
    </div>

 <form role="form" action="controleur.php" method="post">

    <input type="text" class="form-control" id="email" name="email" value="" placeholder="Email :">
    <input type="password" class="form-control" id="pwd" name="passe" value="" placeholder="Mot de passe :">
    <input type="text" class="form-control" id="pseudo" name="pseudo" value="" placeholder="Pseudo :">
    <input type="password" class="form-control" id="cpwd" name="confirmpasse" value="" placeholder="Confirmer Mot de passe :">
  <button type="submit" name="action" value="Inscription" class="btn-submit">Inscription</button>
</form>

</div>