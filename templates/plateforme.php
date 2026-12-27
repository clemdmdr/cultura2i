<?php

/** 
 * Fichier : plateforme.php  
 * Projet : Cultura'2i : Groupe 6  
 * Auteur : Clément Demandre  
 * Module : Films & Series  
 * Description : Logique métier et gabarits des catalogues (listes), des fiches détaillées, du stockage des logs de visionnage et du système de likes.
 * Dernière mise à jour : 31/05/2026
 */

if (basename($_SERVER['PHP_SELF']) == "plateforme.php") {
    header("Location:../index.php?view=plateforme");
    die();
}

$genres = [
    ["id" => 28, "nom" => "Action"],
    ["id" => 35, "nom" => "Comédie"],
    ["id" => 27, "nom" => "Horreur"],
    ["id" => 878, "nom" => "Sci-fi"],
    ["id" => 18, "nom" => "Drame"],
    ["id" => 16, "nom" => "Animation"]
];
// TMDB n'utilise pas les mêmes ids de genres pour les séries (et n'a pas de genre horreur)
if($typePlateforme == "serie"){
    $genres = [
        ["id" => 10759, "nom" => "Action"],
        ["id" => 35, "nom" => "Comédie"],
        ["id" => 10765, "nom" => "Sci-fi"],
        ["id" => 18, "nom" => "Drame"],
        ["id" => 16, "nom" => "Animation"]
    ];
}

// Les chemins des logos proviennent de l'API TMDB -> URL = https://api.themoviedb.org/3/watch/providers/movie?api_key=TA_CLE&language=fr-FR&watch_region=FR
$plateformeInfo = [
    8 => ["nom" => "Netflix", "couleur" => "#E50914", "logo" => "/pbpMk2JmcoNnQwx5JGpXngfoWtp.jpg"], 
    119 => ["nom" => "Prime Vidéo", "couleur" => "#00A8E0", "logo" => "/pvske1MyAoymrs5bguRfVqYiM9a.jpg"],
    337 => ["nom" => "Disney+", "couleur" => "#113CCF", "logo" => "/97yvRBw1GzX7fXprcF80er19ot.jpg"], 
    190 => ["nom" => "Canal+", "couleur" => "#333333", "logo" => "/geOzgeKZWpZC3lymAVEHVIk3X0q.jpg"],
    350 => ["nom" => "Apple TV+", "couleur" => "#555555", "logo" => "/mHrYMgnZIp6lgW2aXg7ix9zGOnA.jpg"]
];

$info = $plateformeInfo[(int)$idPlateforme] ?? ["nom" => "Plateforme", "couleur" => "#333333"]; // On recupere les infos de la plateforme selectionnée
$type = $typePlateforme ?? "film"; // On recupere le type de la plateforme (film, serie). par défaut la valeur est "film"

?>

<!-- Bannière plateforme -->
<div class="banniere-plateforme" style="border-bottom: 4px solid <?= $info["couleur"];?>">
    <?php if(isset($info["logo"])) : ?>
        <img src="https://image.tmdb.org/t/p/w92<?= $info["logo"] ?>" alt="<?= $info["nom"] ?>" style="width: 48px; height: 48px; border-radius: 8px;">
    <?php endif; ?>
    <h2 style="color: <?= $info["couleur"] ?>;"><?= $info["nom"] ?></h2>
</div>

<!-- Filtres genres -->
<div class="films-plateformes" style="padding: 20px 40px;">
    <!-- Si aucun genre n'est selectionné alors le bouton est actif, sinon inactif -->
    <a href="index.php?view=plateforme&id=<?= $idPlateforme ?>&type=<?= $type ?>" class="badge-plateforme <?= !$idGenre ? 'actif' : '' ?>">Tous</a>
    <?php foreach($genres as $g) : ?>
        <!-- Création de tous les boutons de filtrages selon les genres -->
        <a href="index.php?view=plateforme&id=<?= $idPlateforme ?>&genre=<?= $g["id"] ?>&type=<?= $type ?>" class="badge-plateforme <?= $idGenre == $g["id"] ? 'actif' : '' ?>">
            <?= $g["nom"] ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Contenu -->
<?php if($idGenre) : ?>
    <!-- Un seul genre selectionné -->
    <h2 style="padding: 10px 40px;"><?= $genres[array_search($idGenre, array_column($genres, "id"))]["nom"] ?? '' ?></h2>
    <div class="carrousel-container">
        <button class="fleche-gauche" onclick="scrollCarrousel(this, -1)">&#10094;</button>
        <div class="liste-cards">
            <?php foreach($contenus as $c) : ?>
                <!-- Redirection vers la fiche de film ou serie selon le type -->
                <a href="index.php?view=<?= $type ?>&tmdb_id=<?= $c["id"] ?>">
                    <div class="card">
                        <?php if(!empty($c['poster_path'])) : ?>
                            <!-- Si le film possede une affiche dispo -->
                            <!-- htmlspecialchars converti les caracteres en code html -->
                             <!-- Comme le nom l'argument change si c'est un film ou une série on verifie le type d'abord -->
                            <img src="https://image.tmdb.org/t/p/w500<?= $c['poster_path'] ?>" alt="<?= htmlspecialchars($type == 'film' ? ($c['title'] ?? '') : ($c['name'] ?? '')) ?>">
                        <?php else : ?>
                            <!-- Sinon on affiche un design par défaut simple -->
                            <div style="width:100%; height:100%; background:#222; display:flex; align-items:center; justify-content:center; color:#555;">🎬</div>
                        <?php endif; ?>
                        <?php if(isset($c['vote_average']) && $c['vote_average'] > 0) : ?>
                            <!-- Si la note existe ET qu'elle n'est pas nulle on affiche la note sous format "★ 8.3" par exemple -->
                            <span class="note">★ <?= number_format($c['vote_average'], 1) ?></span>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <button class="fleche-droite" onclick="scrollCarrousel(this, 1)">&#10095;</button>
    </div>

<?php else : ?>
    <!-- Tous les genres -->
    <?php foreach($genres as $g) : ?>
        <?php
            // Il y a deux fonctions selon si c'est un film ou une série on verifie d'abord le type
            // On recupere les films / series selon le genre et la plateforme
            $contenuGenre = $type == "film" ? getFilmsPlateformeGenre($idPlateforme, $g['id']) : getSeriesPlateformeGenre($idPlateforme, $g['id']);
        ?>
        <?php if(!empty($contenuGenre)) : ?>
        <h2 style="padding: 20px 40px 10px;"><?= $g['nom'] ?></h2>
        <div class="carrousel-container">
            <button class="fleche-gauche" onclick="scrollCarrousel(this, -1)">&#10094;</button>
            <div class="liste-cards">
                <?php foreach($contenuGenre as $item) : ?>
                    <a href="index.php?view=<?= $type ?>&tmdb_id=<?= $item['id'] ?>">
                        <div class="card">
                            <?php if(!empty($item['poster_path'])) : ?>
                                <!-- Si le film possede une affiche dispo -->
                                <!-- htmlspecialchars converti les caracteres en code html -->
                                <!-- Comme le nom l'argument change si c'est un film ou une série on verifie le type d'abord -->
                                <img src="https://image.tmdb.org/t/p/w500<?= $item['poster_path'] ?>" alt="<?= htmlspecialchars($type == 'film' ? ($item['title'] ?? '') : ($item['name'] ?? '')) ?>">
                            <?php else : ?>
                                <!-- Sinon on affiche un design par défaut simple -->
                                <div style="width:100%; height:100%; background:#222; display:flex; align-items:center; justify-content:center; color:#555;">🎬</div>
                            <?php endif; ?>
                            <?php if(isset($item['vote_average']) && $item['vote_average'] > 0) : ?>
                                <!-- Si la note existe ET qu'elle n'est pas nulle on affiche la note sous format "★ 8.3" par exemple -->
                                <span class="note">★ <?= number_format($item['vote_average'], 1) ?></span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <button class="fleche-droite" onclick="scrollCarrousel(this, 1)">&#10095;</button>
        </div>
        <?php endif; ?>
    <?php endforeach ?>
<?php endif; ?>
