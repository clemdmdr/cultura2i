<?php

// Si la page est appelée directement par son adresse ou que l'utilisater n'est pas connecté, on redirige en passant pas la page index
if (basename($_SERVER["PHP_SELF"]) != "index.php" || empty($_SESSION["connecte"]))
{
	header("Location:index.php?view=login");
	die("");
}

include_once "libs/modele.php";

$id = $_SESSION["id_user"];
$info = getInfosUser($id);
 
// Stats - fonctions existantes réutilisées + nouvelles
$nbFilms = getNbFilmsVus($id);
$nbSeries = getNbSeriesVues($id);
$nbWatchlist = getNbWatchlist($id);
$noteMoyenne = getNoteMoyenne($id);
 
// Derniers films vus (8 max) - nouvelle fonction
$derniersFilms = getDerniersFilmsVus($id, 8);
 
// Watchlist avec détails (8 max) - nouvelle fonction
// NB: listerWatchlistFilm() existe déjà mais retourne seulement tmdb_id
$watchlist = getWatchlistFilmsAvecDetails($id, 8);
 
// Historique (5 derniers) - nouvelle fonction
$historique = getHistorique($id, 5);
 
// Photo de profil
// methode trouvé sur internet pour réaliser un avatar par default et ainsi ne pas etre embéteé quand on veut changer la pdp
$photo = (!empty($info["photo_profil"])) 
    ? "ressources/uploads/" . $info["photo_profil"] 
    : "https://ui-avatars.com/api/?name=" . urlencode($info["pseudo"] ?? '') . "&background=333&color=fff&size=80";
 
// Année d'inscription
$anneeInscription = date("Y", strtotime($info["date_creation"]));
?>
 
<div class="profil-page">
 
    <!-- EN-TETE PROFIL -->
    <div class="profil-header" style="padding: 40px;">
        <div class="profil-header-left">
            <img src="<?php echo $photo; ?>"  class="profil-avatar">
            <div class="profil-identite">
                <h1>
                    <?php echo htmlspecialchars($info["pseudo"]); ?>
                    <span class="membre-depuis">Membre depuis <?php echo $anneeInscription; ?></span>
                </h1>
                <p class="profil-email">@<?php echo htmlspecialchars($info["pseudo"]); ?></p>
            </div>
        </div>
        <a href="index.php?view=modifier_profil" class="btn-modifier">Modifier</a>
    </div>
 
    <!-- STATS -->
    <div class="profil-stats">
        <div class="stat-item">
            <span class="stat-number"><?php echo $nbFilms; ?></span>
            <span class="stat-label">Film(s) vu(s)</span>
        </div>
        <div class="stat-separator"></div>
        <div class="stat-item">
            <span class="stat-number"><?php echo $nbSeries; ?></span>
            <span class="stat-label">Série(s) vue(s)</span>
        </div>
        <div class="stat-separator"></div>
        <div class="stat-item">
            <span class="stat-number"><?php echo $nbWatchlist; ?></span>
            <span class="stat-label">En watchlist</span>
        </div>
        <div class="stat-separator"></div>
        <div class="stat-item">
            <span class="stat-number"><?php echo $noteMoyenne ? number_format($noteMoyenne, 1) : "—"; ?></span>
            <span class="stat-label">Note moyenne</span>
        </div>
    </div>
 
    <!-- DERNIERS FILMS VUS -->
    <div class="profil-section">
        <h2>Derniers films vus</h2>
        <div class="films-grid">
            <?php if (empty($derniersFilms)): ?>
                <p class="empty-msg">Aucun film vu pour l'instant.</p>
            <?php else: ?>
                <?php foreach ($derniersFilms as $film): ?>
                <div class="film-card">
                    <?php if ($film["note"]): ?>
                        <span class="film-note">★ <?php echo number_format($film["note"], 1); ?></span>
                    <?php endif; ?>
                    <?php if ($film["poster_path"]): ?>
                        <img src="https://image.tmdb.org/t/p/w200<?php echo $film["poster_path"]; ?>"
                             alt="<?php echo htmlspecialchars($film["titre"]); ?>">
                    <?php else: ?>
                        <div class="film-no-poster"></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
 
    <!-- WATCHLIST -->
    <div class="profil-section">
        <h2>Watchlist</h2>
        <div class="films-grid">
            <?php if (empty($watchlist)): ?>
                <p class="empty-msg">Votre watchlist est vide.</p>
            <?php else: ?>
                <?php foreach ($watchlist as $film): ?>
                <div class="film-card">
                    <?php if ($film["note_tmdb"]): ?>
                        <span class="film-note">★ <?php echo number_format($film["note_tmdb"], 1); ?></span>
                    <?php endif; ?>
                    <?php if ($film["poster_path"]): ?>
                        <img src="https://image.tmdb.org/t/p/w200<?php echo $film["poster_path"]; ?>"
                             alt="<?php echo htmlspecialchars($film["titre"]); ?>">
                    <?php else: ?>
                        <div class="film-no-poster"></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
 
    <!-- HISTORIQUE -->
    <div class="profil-section">
        <h2>Historique</h2>
        <div class="historique-list">
            <?php if (empty($historique)): ?>
                <p class="empty-msg">Aucun historique pour l'instant.</p>
            <?php else: ?>
                <?php foreach ($historique as $log): ?>
                <?php 
                    // SÉCURITÉ INFRACHISSABLE : Si la ligne est vide ou n'a pas de titre, on la saute
                    if (!$log || empty($log["titre"])) continue; 
                ?>
                <div class="historique-item">
                    <?php if (!empty($log["poster_path"])): ?>
                        <img src="https://image.tmdb.org/t/p/w92<?php echo $log["poster_path"]; ?>" alt="">
                    <?php else: ?>
                        <div class="historique-no-poster"></div>
                    <?php endif; ?>
                    <div class="historique-info">
                        <p class="historique-titre"><?php echo htmlspecialchars($log["titre"]); ?></p>
                        <p class="historique-date">
                            Vu le <?php echo isset($log["date_visionnage"]) ? date("d M Y", strtotime($log["date_visionnage"])) : 'Date inconnue'; ?>
                        </p>
                    </div>
                    <div class="historique-note">
                        <?php
                        $note = isset($log["note"]) ? round($log["note"]) : 0;
                        for ($i = 1; $i <= 5; $i++) {
                            echo $i <= $note ? "★" : "☆";
                        }
                        ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
 
</div>
