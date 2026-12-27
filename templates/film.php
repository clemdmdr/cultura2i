<?php 

/** 
 * Fichier : film.php  
 * Projet : Cultura'2i : Groupe 6  
 * Auteur : Clément Demandre  
 * Module : Films & Series  
 * Description : Logique métier et gabarits des catalogues (listes), des fiches détaillées, du stockage des logs de visionnage et du système de likes.
 * Dernière mise à jour : 29/05/2026
 */

if (basename($_SERVER['PHP_SELF']) == "film.php") {
    header("Location:../index.php?view=film");
    die();
}

$URLPoster = "https://image.tmdb.org/t/p/w500" . $infostmdb["poster_path"];
$URLFond = "https://image.tmdb.org/t/p/w500" . $infostmdb["backdrop_path"];
$duree = $infostmdb["runtime"] ?? 0;
$heures = floor($duree / 60);
$minutes = $duree % 60;
$annee = substr($infostmdb["release_date"] ?? "", 0, 4);
$genres = implode(", ", array_map(fn($g) => $g["name"], $infostmdb["genres"] ?? []));
$langues = ["fr"=>"Français","en"=>"Anglais","ja"=>"Japonais","es"=>"Espagnol","de"=>"Allemand","it"=>"Italien","ko"=>"Coréen","zh"=>"Chinois","pt"=>"Portugais"];
$langue = $langues[$infostmdb["original_language"] ?? ""] ?? strtoupper($infostmdb["original_language"] ?? "");
$tmdb_id = $infostmdb["id"];
$noteUser = ($evaluation && isset($_SESSION["id_user"])) ? (int)$evaluation["note"] : 0;
$critiqueUser = ($evaluation && isset($_SESSION["id_user"])) ? $evaluation["critique"] ?? "" : "";

?>

<div class="fiche-hero" style="background-image: linear-gradient(to bottom, transparent, #0A0A0A 100%), url('<?php echo $URLFond; ?>'); background-size: cover; background-position: center; padding-top: 100px; padding-bottom: 50px;">
    <div class="card-fiche">

        <!-- Affiche -->
        <div class="affiche">
            <img src="<?= $URLPoster ?>" alt="Affiche de <?= htmlspecialchars($infostmdb["title"]) ?>">
            <?php if(isset($_SESSION["id_user"])) : ?>
                <a href="controleur.php?action=ChangerLike&tmdb_id=<?= $tmdb_id ?>" class="like <?= $estLike ? "actif" : '' ?>" style="text-decoration:none;">
                    <?= $estLike ? '♥' : '♡' ?>
                </a>
            <?php endif; ?>
        </div>

        <!-- Infos -->
        <div class="infos">
            <h1><?= htmlspecialchars($infostmdb["title"]) ?></h1>
            <p class="meta">
                <?= $annee ?> &bull; <?= $heures . "h" . str_pad($minutes, 2, "0", STR_PAD_LEFT) ?>
            </p>
            <p class="synopsis">
                <?= htmlspecialchars($infostmdb["overview"] ?: "Aucun synopsis disponible.") ?>
            </p>
            <?php if(isset($_SESSION["id_user"])) : ?>
                <label class="checkbox-vu">
                    <input type="checkbox" <?= $evaluation ? 'checked' : '' ?> disabled> Vu
                </label>
            <?php endif; ?>
        </div>

        <!-- Actions -->
        <div class="actions">
            <?php if(isset($_SESSION["id_user"])) : ?>
                <a href="controleur.php?action=ChangerWatchlist&tmdb_id=<?= $tmdb_id ?>" class="btn-watchlist <?= $dansWatchlist ? 'actif' : '' ?>" style="text-decoration:none; text-align:center;">
                    <?= $dansWatchlist ? '✓ Watchlist' : '+ Watchlist'; ?>
                </a>
            <?php else : ?>
                <a href="index.php?view=login" class="btn-watchlist" style="text-decoration:none; text-align:center; background: #1a1a1a; font-size: 11px; color: #888">
                    Se connecter pour interagir
                </a>
            <?php endif; ?>

            <button class="btn-trailer" id="btn-trailer" data-id="<?= $tmdb_id ?>">▶ Trailer</button>

            <!-- Note globale de la communauté -->
            <div class="etoiles" title="Note moyenne de la communauté">
                <?php
                    $noteG = $noteGlobaleLocale ? round($noteGlobaleLocale) : 0;
                    for($i=1; $i<=5; $i++){
                        echo $i <= $noteG ? '★' : '☆';
                    }
                ?>
                <span style="font-size: 13px; color: #888; margin-left: 4px;">
                    <?= $noteGlobaleLocale ? number_format($noteGlobaleLocale, 1) . "/5" : "-" ?>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Corps -->
<div class="fiche-body">

    <!-- Où regarder -->
    <?php if(!empty($plateformes)) : ?>
    <div class="fiche-section">
        <h2 class="fiche-section-titre">Où regarder</h2>
        <div class="liste-plateformes">
            <?php foreach($plateformes as $p) : ?>
                <div class="badge-plateforme-logo" title="<?= htmlspecialchars($p['provider_name']) ?>">
                    <img src="https://image.tmdb.org/t/p/w92<?= $p['logo_path'] ?>" alt="<?= htmlspecialchars($p['provider_name']) ?>">
                    <span><?= htmlspecialchars($p['provider_name']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Casting -->
    <?php if(!empty($casting)) : ?>
    <div class="fiche-section">
        <h2 class="fiche-section-titre">Casting</h2>
        <div class="fiche-casting">
            <?php foreach($casting as $acteur) : ?>
                <div class="casting-card">
                    <?php if(!empty($acteur["profile_path"])) : ?>
                        <img src="https://image.tmdb.org/t/p/w185<?= $acteur['profile_path'] ?>" alt="<?= htmlspecialchars($acteur['name']) ?>">
                    <?php else : ?>
                        <div class="casting-placeholder">👤</div>
                    <?php endif; ?>
                    <p class="casting-nom"><?= htmlspecialchars($acteur["name"]) ?></p>
                    <p class="casting-role"><?= htmlspecialchars($acteur["character"]) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Détails -->
    <div class="fiche-section">
        <h2 class="fiche-section-titre">Détails</h2>
        <div class="table-details">
            <table>
                <tr><td>Réalisateur</td><td><?= htmlspecialchars($realisateur ?: "N/A") ?></td></tr>
                <tr><td>Genre</td><td><?= htmlspecialchars($genres ?: "N/A") ?></td></tr>
                <tr><td>Durée</td><td><?= $heures ."h" . str_pad($minutes, 2, '0', STR_PAD_LEFT) ?></td></tr>
                <tr><td>Langue</td><td><?= htmlspecialchars($langue) ?></td></tr>
            </table>
        </div>
    </div>

    <!-- Critique -->
    <div class="fiche-section">
        <div class="section-critiques">
            <h2 class="fiche-section-titre" style="margin-bottom: 0;">Critiques de la communauté</h2>
            <?php if(isset($_SESSION["id_user"])) : ?>
                <button class="btn-critique" onclick="changerFormulaire()">Ecrire une critique</button>
            <?php else : ?>
                <p class="discret">💡 <a href="index.php?view=login" style="color:#E50914; text-decoration: none; font-weight: bold;">Connectez-vous</a> pour laisser votre avis !</p>
            <?php endif; ?>
        </div>

        <!-- Formulaire avis -->
        <?php if(isset($_SESSION["id_user"])) : ?>
        <div id="formAvis" style="display:none; margin-bottom: 24px;">
            <form method="POST" action="controleur.php?action=EnregistrerAvis&tmdb_id=<?= $tmdb_id ?>&type=film" class="form-avis">
                <div class="etoiles-interactives" id="etoilesForm">
                    <?php for($i=1; $i<=5; $i++) : ?>
                        <span class="etoile-input <?= $i <= $noteUser ? 'active' : '' ?>" data-val="<?= $i ?>">★</span>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="note" id="inputNote" value="<?= $noteUser ?>">
                <textarea name="critique" placeholder="Votre critique (facultatif)..." ><?= htmlspecialchars($critiqueUser) ?></textarea>
                <button type="submit" class="btn-submit-avis">
                    <?= $evaluation ? 'Modifier mon avis' : 'Publier' ?>
                </button>
            </form>
        </div>
        <?php endif; ?>

        <!-- Liste des critiques -->
        <?php if(!empty($critiqueCommunaute)) : ?>
            <?php foreach($critiqueCommunaute as $c) : ?>
                <div class="card-critique">
                    <div class="critique-header">
                        <div class="avatar">
                            <?= htmlspecialchars(mb_strtoupper(mb_substr($c["pseudo"] ?? "?", 0, 1))) ?>
                        </div>
                        <div>
                            <div class="username"><?= htmlspecialchars($c["pseudo"] ?? "Anonyme") ?></div>
                            <div class="date"><?= htmlspecialchars($c["date_visionnage"] ?? "") ?></div>
                        </div>
                        <div class="note">
                            <?php
                                $n = (int)($c["note"] ?? 0);
                                for($i=1; $i<=5; $i++) echo $i <= $n ? '★' : '☆';
                            ?>
                        </div>
                    </div>
                    <?php if(!empty($c["critique"])) : ?>
                        <div class="texte"><?= htmlspecialchars($c["critique"]) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="discret" style="margin-top: 16px; padding-left: 4px;">
                Aucune critique pour ce film. Soyez le premier !
            </p>
        <?php endif; ?>
    </div>
</div>


<!------------------------------------- Javascript ------------------------------------->

<script>
    function changerFormulaire(){
        const f = document.getElementById("formAvis");
        f.style.display = f.style.display === "none" ? "block" : "none";
    }

document.addEventListener('DOMContentLoaded', function() {
document.querySelectorAll('.etoile-input').forEach(etoile => {
    etoile.addEventListener('click', function() {
        const val = parseInt(this.dataset.val);
        document.getElementById('inputNote').value = val;
        document.querySelectorAll('.etoile-input').forEach((e, i) => {
            e.classList.toggle('active', i < val);
        });
    });
    etoile.addEventListener('mouseover', function() {
        const val = parseInt(this.dataset.val);
        document.querySelectorAll('.etoile-input').forEach((e, i) => {
            e.classList.toggle('hover', i < val);
        });
    });
    etoile.addEventListener('mouseout', function() {
        document.querySelectorAll('.etoile-input').forEach(e => e.classList.remove('hover'));
    });
});

document.getElementById('btn-trailer').addEventListener('click', function(){
    window.open("https://www.themoviedb.org/movie/" + this.dataset.id + "/videos", "_blank");
});
});

</script>