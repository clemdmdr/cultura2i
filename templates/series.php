<?php

/** 
 * Fichier : series.php  
 * Projet : Cultura'2i : Groupe 6  
 * Auteur : Clément Demandre  
 * Module : Films & Series  
 * Description : Logique métier et gabarits des catalogues (listes), des fiches détaillées, du stockage des logs de visionnage et du système de likes.
 * Dernière mise à jour : 30/05/2026
 */

if (basename($_SERVER['PHP_SELF']) == "series.php") {
    header("Location:../index.php?view=series");
    die();
}

$heroSerie = $seriesPopulaires[0] ?? null; // on recupere le premier element des series populaires
$URLHero = "https://image.tmdb.org/t/p/w1280" . ($heroSerie["backdrop_path"] ?? ""); // On créé l'URL vers l'img de la serie qu'on va afficher en banniere

$plateformes = [
    ["id" => 8, "nom" => "Netflix", "couleur" => "#E50914"],
    ["id" => 119, "nom" => "Prime Vidéo", "couleur" => "#00A8E0"],
    ["id" => 337, "nom" => "Disney+", "couleur" => "#113CCF"],
    ["id" => 190, "nom" => "Canal+", "couleur" => "#000000"],
    ["id" => 350, "nom" => "Apple TV+", "couleur" => "#555555"]
]; 

?>

<!-- Hero banner -->
<?php if($heroSerie) : ?>
<div class="hero" style="background-image: url('<?= $URLHero ?>');">
    <div class="overlay-hero"></div>
    <div class="hero-contenu">
        <h1><?= htmlspecialchars($heroSerie["name"]) ?></h1>
        <p class="muted">Série</p>
        <!-- htmlspecialchars converti les caracteres speciaux en code html -->
        <!-- substr "coupe" une chaine de caratere -> ici on s'en sert pour limiter la taille du synopsis --> 
        <p><?= htmlspecialchars(mb_substr($heroSerie["overview"], 0, 200)) ?>...</p>
        <a href="index.php?view=serie&tmdb_id=<?= $heroSerie["id"] ?>" class="btn-principal">
            Voir la fiche
        </a>
    </div>
</div>
<?php else : ?>
<p class="muted" style="padding: 120px 40px 20px;">Impossible de joindre TMDB : vérifiez la clé API dans libs/config.php.</p>
<?php endif; ?>

<!-- Filtres Plateformes -->
<div class="films-plateformes">
    <?php foreach($plateformes as $p) : ?>
        <a href="index.php?view=plateforme&type=serie&id=<?= $p["id"] ?>" class="badge-plateforme">
            <?= $p["nom"] ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Séries du moment -->
<h2 style="padding: 20px 40px 10px;">Séries du moment</h2>
<div class="carrousel-container">
    <button class="fleche-gauche" onclick="scrollCarrousel(this, -1)">&#10094;</button>
    <div class="liste-cards">
        <?php foreach($seriesPopulaires as $serie) : ?>
            <a href="index.php?view=serie&tmdb_id=<?= $serie["id"] ?>">
                <div class="card">
                    <img src="https://image.tmdb.org/t/p/w500<?= $serie["poster_path"] ?>" alt="<?= htmlspecialchars($serie["name"]) ?>">
                    <span class="note">★ <?= number_format($serie["vote_average"], 1) ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    <button class="fleche-droite" onclick="scrollCarrousel(this, 1)">&#10095;</button>
</div>

