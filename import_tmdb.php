<?php

/** 
 * Fichier : import_tmdb.php  
 * Projet : Cultura'2i : Groupe 6  
 * Auteur : Clément Demandre  
 * Module : Données & API Core  
 * Description : Intégration complète de l'API externe TMDB (maLibTMDB.php) et conception de la base de données locale (modele.php). 
 * Dernière mise à jour : 24/05/2026
 */

// Fichier d'import de données de bases (enregistrements)
// Facultatif, à lancer dans le terminal : php import_tmdb.php

if (PHP_SAPI !== 'cli') die('A lancer depuis le terminal');

require_once __DIR__ . '/libs/config.php';
require_once __DIR__ . '/libs/maLibSQL.pdo.php';
require_once __DIR__ . '/libs/maLibTMDB.php';

echo "== Imports ==\n";

$films = getFilmsPopulaires();
$series = getSeriesPopulaires();

echo "== Films ==\n";

foreach($films as $film){
    $id = $film['id'];
    $titre = addslashes($film['title']);
    $titre_original = addslashes($film['original_title']);
    $synopsis = addslashes($film['overview'] ?? '');
    $poster_path = $film['poster_path'];
    $backdrop_path = $film['backdrop_path'];
    $date_sortie = !empty($film['release_date']) ? "'" . $film['release_date'] . "'" : 'NULL';
    $note_tmdb = $film['vote_average'];

    $sql = "INSERT IGNORE INTO films 
            (id, titre, titre_original, synopsis, poster_path, backdrop_path, date_sortie, note_tmdb) 
            VALUES ($id, '$titre', '$titre_original', '$synopsis', '$poster_path', '$backdrop_path', $date_sortie, $note_tmdb)";

    SQLInsert($sql);
    echo "Importé : " . $film['title'] . "\n";
}

echo "== Séries ==\n";

foreach($series as $serie){
    $id = $serie['id'];
    $titre = addslashes($serie['name']);
    $titre_original = addslashes($serie['original_name']);
    $synopsis = addslashes($serie['overview']);
    $poster_path = $serie['poster_path'];
    $backdrop_path = $serie['backdrop_path'];
    $date_sortie = !empty($serie['first_air_date']) ? "'" . $serie['first_air_date'] . "'" : 'NULL';
    $note_tmdb = $serie['vote_average'];

    $sql = "INSERT IGNORE INTO series 
            (id, titre, titre_original, synopsis, poster_path, backdrop_path, date_sortie, note_tmdb) 
            VALUES ($id, '$titre', '$titre_original', '$synopsis', '$poster_path', '$backdrop_path', $date_sortie, $note_tmdb)";

    SQLInsert($sql);
    echo "Importé : " . $serie['name'] . "\n";
}

echo "Terminé !\n";
