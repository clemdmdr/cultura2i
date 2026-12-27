<?php

/** 
 * Fichier : accueil.php  
 * Projet : Cultura'2i : Groupe 6  
 * Auteur : Clément Demandre  
 * Module : Films & Series  
 * Description : Logique métier et gabarits des catalogues (listes), des fiches détaillées, du stockage des logs de visionnage et du système de likes.
 * Dernière mise à jour : 28/05/2026
 */

if (basename($_SERVER["PHP_SELF"]) != "index.php")
{
	header("Location:../index.php?view=accueil");
	die("");
}

$films = getFilmsPopulaires(); // on récupere les films du moment
$series = getSeriesPopulaires();
$hero = $films[0] ?? null; // Le premier films populaire sera affiché dans une "hero banner" -> grande banniere mise en avant
$fond = "https://image.tmdb.org/t/p/w1280" . ($hero['backdrop_path'] ?? "");
//             URL TMDB             Largeur     Chemin menant a la ressource
//                                    img

?>

<!-- "Hero banner" -->
 <?php if($hero) : ?>
<div class="hero" style="background-image: url('<?= $fond ?>');">
    <div class="overlay-hero"></div>
    <div class="hero-contenu">
      <h1><?= htmlspecialchars($hero['title']) ?></h1>
      <p class="muted">Film</p>
      <p><?= htmlspecialchars($hero['overview']) ?></p>
      <a href="index.php?view=film&tmdb_id=<?= $hero["id"] ?>" class="btn-principal">Voir la fiche</a>
    </div>
 </div>
<?php else : ?>
<p class="muted" style="padding: 120px 40px 20px;">Impossible de joindre TMDB : vérifiez la clé API dans libs/config.php.</p>
<?php endif; ?>


<!-- Films populaires -->
 <h2 style="padding: 20px 40px 10px;">Films du moment</h2>
 <div class="carrousel-container">
  <button class="fleche-gauche" onclick="scrollCarrousel(this, -1)">&#10094;</button> <!-- &#10094; = symbole fleche de gauche -->
    <div class="liste-cards">
      <?php foreach($films as $film) : ?>
        <a href="index.php?view=film&tmdb_id=<?= $film['id'] ?>">
          <div class="card">
            <img src="https://image.tmdb.org/t/p/w500<?= $film['poster_path'] ?>" alt="<?= htmlspecialchars($film['title']) ?>">
            <!-- number_format formate un nombre en chaine de caracteres 
                 Parametre 1 : le nombre a formaté / Parametre 2 : le nombre de chiffres apres la virgule -->
            <span class="note">★ <?= number_format($film['vote_average'], 1) ?></span> 
          </div>
        </a>
        <?php  endforeach; ?>
    </div>
  <button class="fleche-droite" onclick="scrollCarrousel(this, 1)">&#10095;</button> <!-- &#10095; = symbole fleche de droite -->
 </div>

 <!-- Séries Populaires -->
  <h2 style="padding: 20px 40px 10px;">Séries du moment</h2>
<div class="carrousel-container">
    <button class="fleche-gauche" onclick="scrollCarrousel(this, -1)">&#10094;</button>
    <div class="liste-cards">
        <?php foreach($series as $serie) : ?>
            <a href="index.php?view=serie&tmdb_id=<?= $serie['id'] ?>">
                <div class="card">
                    <img src="https://image.tmdb.org/t/p/w500<?= $serie['poster_path'] ?>" alt="<?= htmlspecialchars($serie['name']) ?>">
                    <span class="note">★ <?= number_format($serie['vote_average'], 1) ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
  <button class="fleche-droite" onclick="scrollCarrousel(this, 1)">&#10095;</button>
</div>


