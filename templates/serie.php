<?php 

/** 
 * Fichier : serie.php  
 * Projet : Cultura'2i : Groupe 6  
 * Auteur : Clément Demandre  
 * Module : Films & Series  
 * Description : Logique métier et gabarits des catalogues (listes), des fiches détaillées, du stockage des logs de visionnage et du système de likes.
 * Dernière mise à jour : 29/05/2026
 */

if (basename($_SERVER['PHP_SELF']) == "serie.php") {
    header("Location:../index.php?view=serie");
    die();
}

$URLPoster = "https://image.tmdb.org/t/p/w500" . $infostmdb["poster_path"];
$URLFond = "https://image.tmdb.org/t/p/w500" . $infostmdb["backdrop_path"];
$annee = substr($infostmdb["first_air_date"] ?? "", 0, 4);
$genres = implode(", ", array_map(fn($g) => $g["name"], $infostmdb["genres"] ?? []));
$langues = ["fr"=>"Français","en"=>"Anglais","ja"=>"Japonais","es"=>"Espagnol","de"=>"Allemand","it"=>"Italien","ko"=>"Coréen","zh"=>"Chinois","pt"=>"Portugais"];
$langue = $langues[$infostmdb["original_language"] ?? ""] ?? strtoupper($infostmdb["original_language"] ?? "");
$tmdb_id = $infostmdb["id"];
$nbSaisons =$infostmdb["number_of_seasons"] ?? 1;
$saisonSelectionnee = (int)(valider("saison") ?: 1);
$noteUser = ($evaluation && isset($_SESSION["id_user"])) ? (int)$evaluation["note"] : 0;
$critiqueUser = ($evaluation && isset($_SESSION["id_user"])) ? $evaluation["critique"] ?? "" : "";

?>

<div class="fiche-hero" style="background-image: linear-gradient(to bottom, transparent, #0A0A0A 100%), url('<?= $URLFond ?>'); background-size: cover; background-position: center; padding-top: 100px; padding-bottom: 50px;"> 
    <div class="card-fiche">

        <!-- Affiche -->
         <div class="affiche">
            <img src="<?= $URLPoster ?>" alt="Affiche de <?= htmlspecialchars($infostmdb["name"]) ?>">
            <?php if(isset($_SESSION["id_user"])) : ?>
                <a href="controleur.php?action=ChangerLikeSerie&tmdb_id=<?= $tmdb_id ?>" class="like <?= $estLike ? 'actif' : "" ?>">
                    <?= $estLike ? '♥' : '♡' ?>
                </a>
            <?php endif; ?>
         </div>

         <!-- Infos -->
          <div class="infos">
            <h1><?= htmlspecialchars($infostmdb["name"]) ?></h1>
            <p class="meta">
                <?= $annee ?> &bull; <?= $nbSaisons ?> saison<?= $nbSaisons > 1 ? "s" : "" ?>
            </p>
            <p class="synopsis">
                <?= htmlspecialchars($infostmdb["overview"] ?: "Aucun synopsis disponible.") ?>
            </p>
            <?php if(isset($_SESSION["id_user"])) : ?>
                <label class="checkbox-vu">
                    <input type="checkbox" <?= $evaluation ? 'checked' : '' ?> disabled>Vu 
                </label>
            <?php endif; ?>
          </div>

          <!-- Actions -->
           <div class="actions">
                <?php if(isset($_SESSION["id_user"])) : ?>
                    <a href="controleur.php?action=ChangerWatchlistSerie&tmdb_id=<?= $tmdb_id ?>" class="btn-watchlist" style="text-decoration: none; text-align: center;">
                        <?= $dansWatchlist ? '✓ Watchlist' : '+ Watchlist' ?>
                    </a>
                <?php else : ?>
                    <a href="index.php?view=login" class="btn-watchlist" style="text-decoration: none; text-align: center; background: #1a1a1a; font-size: 11px; color: #888;">
                        Se connecter pour interagir
                    </a>
                <?php endif; ?>

                <button class="btn-trailer" id="btn-trailer" data-id="<?= $tmdb_id ?>">▶ Trailer</button>

                <!-- Note globale communauté -->
                 <div class="etoiles" title="Note moyenne saison <?= $saisonSelectionnee ?>">
                    <?php 
                        $noteG = $noteGlobaleSaison ? round($noteGlobaleSaison) : 0;
                        for($i=1; $i <= 5; $i++){
                            echo $i <= $noteG ? '★' : '☆';
                        }
                    ?>
                    <span style="font-size: 13px; color: #888; margin-left: 4px;">
                        <?= $noteGlobaleSaison ? number_format($noteGlobaleSaison, 1) . "/5" : "-"; ?>
                    </span>
                 </div>
           </div>
    </div>
</div>

<!-- Corps -->
 <div class="fiche-body">
    
    <!-- Selecteur de saison --> 
     <div class="fiche-section">
        <div style="display: flex; align-items: center; gap: 16px;">
            <h2 class="fiche-section-titre" style="margin-bottom: 0;">Saison</h2>
            <select class="select-saison" onchange="changerSaison(this.value, <?= $tmdb_id ?>)">
                <?php for($i=1; $i <= $nbSaisons; $i++) : ?>
                    <option value="<?= $i ?>" <?= $i == $saisonSelectionnee ? 'selected' : '' ?>>
                        Saison <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
            <!-- Note saison sélectionnée -->
             <span style="color: #888; font-size: 13px;">
                Note saison <?= $saisonSelectionnee ?> :
                <?= $noteGlobaleSaison ? number_format($noteGlobaleSaison, 1) . "/5" : "Aucune note." ?>
             </span>
        </div>
     </div>

     <!-- Ou regarder -->
      <?php if(!empty($plateformes)) : ?>
      <div class="fiche-section">
        <h2 class="fiche-section-titre">Où regarder</h2>
        <div class="liste-plateformes">
            <?php foreach($plateformes as $p) : ?>
                <div class="badge-plateforme-logo" title="<?= htmlspecialchars($p["provider_name"]) ?>">
                    <img src="https://image.tmdb.org/t/p/w92<?= $p['logo_path'] ?>" alt="<?= htmlspecialchars($p['provider_name']) ?>">
                    <span><?= htmlspecialchars($p["provider_name"]) ?></span>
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
                <tr><td>Créateur</td><td><?= htmlspecialchars($createur ?: "N/A") ?></td></tr>
                <tr><td>Genres</td><td><?= htmlspecialchars($genres ?: "N/A") ?></td></tr>
                <tr><td>Saisons</td><td><?= $nbSaisons  ?></td></tr>
                <tr><td>Episodes</td><td><?= $infostmdb["number_of_episodes"] ?? "N/A" ?></td></tr>
                <tr><td>Langue</td><td><?= htmlspecialchars($langue) ?></td></tr>
            </table>
        </div>
     </div>

     <!-- Critiques -->
     <div class="fiche-section">
        <div class="section-critiques">
            <h2 class="fiche-section-titre" style="margin-bottom: 0;">Critiques - Saison <?= $saisonSelectionnee ?></h2>
            <?php if(isset($_SESSION["id_user"])) : ?>
                <button class="btn-critique" onclick="changerFormulaire()">Ecrire une critique</button>
            <?php else : ?>
                <p class="discret">💡 <a href="index.php?view=login" style="color: #E50914; text-decoration: none; font-weight: bold;">Connectez-vous</a> pour laisser votre avis !</p>
            <?php endif; ?>
        </div>

        <!-- Formulaire Avis -->
         <?php if(isset($_SESSION["id_user"])) : ?>
        <div id="formAvis" style="display: none; margin-bottom: 24px;">
            <form method="POST" action="controleur.php?action=EnregistrerAvisSerie&tmdb_id=<?= $tmdb_id ?>&saison=<?= $saisonSelectionnee ?>" class="form-avis">
                <div class="etoiles-interactives" id="etoilesForm">
                    <?php for($i=1; $i <= 5; $i++) : ?>
                        <span class="etoile-input <?= $i <= $noteUser ? 'active' : '' ?>" data-val="<?= $i ?>">★</span>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="note" id="input-Note" value="<?= $noteUser ?>">
                <textarea name="critique" placeholder="Votre critique (facultatif) ..."><?= htmlspecialchars($critiqueUser) ?></textarea>
                <button type="submit" class="btn-submit-avis">
                    <?= $evaluation ? "Modifier mon avis" : "Publier" ?>
                </button>
            </form>
        </div>
        <?php endif; ?>

        <!-- Liste des critiques -->
         <?php if(!empty($critiqueCommunaute)) : ?>
            <?php foreach($critiqueCommunaute as $c) : ?>
                <div class="card-critique">
                    <div class="critique-header">
                        <div class="avatar"><?= htmlspecialchars(mb_strtoupper(mb_substr($c["pseudo"] ?? "?", 0, 1))) ?></div>
                        <div>
                            <div class="username"><?= htmlspecialchars($c["pseudo"] ?? "Anonyme") ?></div>
                            <div class="date"><?= htmlspecialchars($c["date_visionnage"] ?? "") ?></div>
                        </div>
                        <div class="note">
                            <?php $n = (int)($c["note"] ?? 0); for($i=1; $i <= 5; $i++) echo $i <=$n ? '★':'☆'; ?>
                        </div>
                    </div>
                    <?php if(!empty($c["critique"])) : ?>
                        <div class="texte"><?= htmlspecialchars($c["critique"]) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="discret" style="margin-top: 16px;">Aucune critique pour cette saison. Soyez le premier !</p>
        <?php endif; ?>
     </div>
 </div>

<!------------------------------------- Javascript ------------------------------------->

<script>
    function changerSaison(saison, tmdb_id){
        window.location.href= "index.php?view=serie&tmdb_id=" + tmdb_id + "&saison=" + saison;
    }

    function changerFormulaire(){
        const f = document.getElementById("formAvis");
        f.style.display = f.style.display === "none" ? "block" : "none";
    }

    document.addEventListener("DOMContentLoaded", function(){
            document.querySelectorAll(".etoile-input").forEach(etoile => {
                etoile.addEventListener("click", function() {
                    const val = parseInt(this.dataset.val);
                    document.getElementById("input-Note").value = val;
                    document.querySelectorAll(".etoile-input").forEach((e, i) => {
                        e.classList.toggle("active", i<val);
                    });
                });
                etoile.addEventListener("mouseover", function() {
                    const val = parseInt(this.dataset.val);
                    document.querySelectorAll(".etoile-input").forEach((e, i) => {
                        e.classList.toggle("hover", i<val);
                    });
                });
                etoile.addEventListener("mouseout", function() {
                    document.querySelectorAll(".etoile-input").forEach(e => e.classList.remove("hover"));
                });
            });
            
            document.getElementById("btn-trailer").addEventListener("click", function() {
                window.open("https://www.themoviedb.org/tv/" + this.dataset.id + "/videos", "_blank");
            });
    });
</script>