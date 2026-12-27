<?php

// Si la page est appelée directement par son adresse, on redirige en passant pas la page index
if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
	header("Location:../index.php");
	die("");
}

?>

<footer class="muted" style="padding: 40px; font-size: 12px; text-align: center;">
  Données et images fournies par <a href="https://www.themoviedb.org" style="color: inherit;">TMDB</a>.
  Ce site utilise l'API TMDB mais n'est ni approuvé ni certifié par TMDB.
</footer>

</body>
</html>
