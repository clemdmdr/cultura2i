<?php
if (basename($_SERVER['PHP_SELF']) == "recherche.php") {
    header("Location:../index.php?view=recherche");
    die();
}

$query = $query ?: '';

?>

<div style="padding: 40px">
    <h1 style="margin-bottom: 30px; padding: 80px 20px 40px;">
        Résultat pour "<?= htmlspecialchars($query) ?>"
    </h1>

    <?php if(empty($query)) : ?>
        <p class="muted">Entrer un terme de recherche.</p>

    <?php else : ?>

        <!-- Films -->
         <?php if(!empty($resultatsFilms)) : ?>
            <h2 style="margin-bottom: 16px">Films</h2>
            <div class="grille-recherche">
                <?php foreach($resultatsFilms as $film) : ?>
                    <?php if(empty($film["poster_path"])) continue; ?>
                        <a href="index.php?view=film&tmdb_id=<?= $film["id"] ?>">
                            <div class="card">
                                <img src="https://image.tmdb.org/t/p/w500<?= $film['poster_path'] ?>" alt="<?= htmlspecialchars($film['title']) ?>">
                                <span class="note">★ <?= number_format($film['vote_average'], 1) ?></span>
                            </div>
                        </a>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="muted" style="margin-bottom: 30px;">Aucun film trouvé.</p>
        <?php endif; ?>

        <!-- Series -->
        <?php if(!empty($resultatsSeries)) : ?>
            <h2 style="margin: 30px 0 16px;">Séries</h2>
            <div class="grille-recherche">
                <?php foreach($resultatsSeries as $serie) : ?>
                    <?php if(empty($serie['poster_path'])) continue; ?>
                    <a href="index.php?view=serie&tmdb_id=<?= $serie['id'] ?>">
                        <div class="card">
                            <img src="https://image.tmdb.org/t/p/w500<?= $serie['poster_path'] ?>" 
                                 alt="<?= htmlspecialchars($serie['name']) ?>">
                            <span class="note">★ <?= number_format($serie['vote_average'], 1) ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="muted">Aucune série trouvée.</p>
        <?php endif; ?>

    <?php endif; ?>
</div>