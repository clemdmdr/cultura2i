<?php

/** 
 * Fichier : maLibTMDB.php  
 * Projet : Cultura'2i : Groupe 6  
 * Auteur : Clément Demandre  
 * Module : Données & API Core  
 * Description : Intégration complète de l'API externe TMDB (maLibTMDB.php) et conception de la base de données locale (modele.php). 
 * Dernière mise à jour : 24/05/2026
 */

// Dans ce fichier sont incrémentées les fonctions principales (auxquelles nous avons pensé) d'utlisation de l'API TMDB (The Movie DB)


include_once __DIR__ . "/config.php";

function appelTMDB($url){
// But : appeler l'API et retourner le json decodé
// Retourne un tableau vide si TMDB ne répond pas ou renvoie une erreur (clé invalide, id inconnu...)
    $contexte = stream_context_create(["http" => ["timeout" => 8, "ignore_errors" => true]]);
    $res = @file_get_contents($url, false, $contexte);
    $donnees = $res === false ? null : json_decode($res, true);
    if(!is_array($donnees) || ($donnees["success"] ?? true) === false){
        error_log("TMDB : " . ($donnees["status_message"] ?? "pas de réponse"));
        return [];
    }
    return $donnees;
}


/* Fonctions de récupération par id tmdb */ 

function getFilmTMDB($tmdb_id){
// But : récupérer un film dans l'API TMDB par son id
// URL a construire : https://api.themoviedb.org/3/movie/{id}?api_key={clé}&language=fr-FR
// Appeler l'URL avec appelTMDB
// Retourne le json decodé 
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/movie/" . (int)$tmdb_id . "?api_key=" . $cle_tmdb . "&language=fr-FR" . "&append_to_response=credits,watch%2Fproviders"; // %2F = encodage de "/"
    return appelTMDB($url);
}

function getSerieTMDB($tmdb_id){
// But : récupérer une série dans l'API TMDB par son id
// URL a construire : https://api.themoviedb.org/3/tv/{id}?api_key={clé}&language=fr-FR
// Appeler l'URL avec appelTMDB
// Retourne le json decodé 
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/tv/" . (int)$tmdb_id . "?api_key=" . $cle_tmdb . "&language=fr-FR" . "&append_to_response=credits,watch%2Fproviders";
    return appelTMDB($url);
}




/* Fonctions de recherche par nom */

function rechercherFilm($nom){
// But : Récuperer un film selon son nom (utile quand l'user va rechercher un film sur le site)
// Principe :
// URL a construire : https://api.themoviedb.org/3/search/movie?api_key={clé}&language=fr-FR&query={texte}
// Appeler l'URL avec appelTMDB
// Retourne le json decodé 
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    // on utilise urlencode() car le nom du film peut contenir des carcteres spéciaux ou des espaces
    $url = "https://api.themoviedb.org/3/search/movie?api_key=" . $cle_tmdb . "&language=fr-FR&query=" . urlencode($nom);
    return appelTMDB($url)['results'] ?? [];
}

function rechercherSerie($nom){
// But : Récuperer une série selon son nom (utile quand l'user va rechercher une série sur le site)
// Principe :
// URL a construire : https://api.themoviedb.org/3/search/tv?api_key={clé}&language=fr-FR&query={texte}
// Appeler l'URL avec appelTMDB
// Retourne le json decodé 
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/search/tv?api_key=" . $cle_tmdb . "&language=fr-FR&query=" . urlencode($nom);
    return appelTMDB($url)['results'] ?? [];
}

function getFilmsPopulaires(){
// But : Récupérer les films du moment (utile pour la page d'accueil)
// URL a construire : https://api.themoviedb.org/3/movie/popular?api_key={clé}&language=fr-FR
// Meme principe qu'avant mais $res est un tableau 
/* Format du json retourné
{
    "results": [ film1, film2, film3... ],
    "total_pages": 500,
    "total_results": 10000
}
*/
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/movie/popular?api_key=" . $cle_tmdb . "&language=fr-FR";
    return appelTMDB($url)['results'] ?? []; // retourne le tableau des résultats
}

function getSeriesPopulaires(){
// But : Récupérer les séries du moment (utile pour la page d'accueil)
// URL a construire : https://api.themoviedb.org/3/tv/popular?api_key={clé}&language=fr-FR
// Meme principe qu'avant mais $res est un tableau 
/* Format du json retourné
{
    "results": [ serie1, serie2, serie3... ],
    "total_pages": 500,
    "total_results": 10000
}
*/  
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/tv/popular?api_key=" . $cle_tmdb . "&language=fr-FR";
    return appelTMDB($url)['results'] ?? []; // retourne le tableau des résultats
}


/* Fonctions pour les différentes plateformes (sur l'API c'est les "watch_providers")
* Le principe ne change pas des autres fonctions
* Mais maintenant dépendance à l'id des plateformes
* id des plateformes :
* - Netflix = 8
* - Disney+ = 337
* - Prime Video = 119
* - Apple TV+ = 350
* - Canal+ = 190
*/

function getFilmsPlateforme($id_plateforme){
// But Récuperer les films disponibles selon une plateforme donnée
// URL a construire : https://api.themoviedb.org/3/discover/movie?api_key={clé}&language=fr-FR&with_watch_providers={id_plateforme}&watch_region=FR
// sinon meme principe
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/discover/movie?api_key=" . $cle_tmdb . "&language=fr-FR&with_watch_providers=" . (int)$id_plateforme . "&watch_region=FR";
    return appelTMDB($url)['results'] ?? [];
}

function getSeriesPlateforme($id_plateforme){
// But Récuperer les séries disponibles selon une plateforme donnée
// URL a construire : https://api.themoviedb.org/3/discover/tv?api_key={clé}&language=fr-FR&with_watch_providers={id_plateforme}&watch_region=FR
// sinon meme principe
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/discover/tv?api_key=" . $cle_tmdb . "&language=fr-FR&with_watch_providers=" . (int)$id_plateforme . "&watch_region=FR";
    return appelTMDB($url)['results'] ?? [];
}


/* Fonctions pour récuperer des films / séries selon le genre 
* Donc dépendance de l'id du genre en question 
* id des différents genres :
* - Action = 28
* - Comédie = 35
* - Horreur = 27
* - Science-Fi = 878
* - Drame = 18
* - Animation = 16
*/ 

function getFilmsGenre($id_genre){
// But : Récupere les films selon un genre donné
// URL a construire : https://api.themoviedb.org/3/discover/movie?api_key={clé}&language=fr-FR&with_genres={id_genre}
// sinon meme principe
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/discover/movie?api_key=" . $cle_tmdb . "&language=fr-FR&with_genres=" . (int)$id_genre;
    return appelTMDB($url)['results'] ?? [];
}

function getSeriesGenre($id_genre){
// But : Récupere les séries selon un genre donné
// URL a construire : https://api.themoviedb.org/3/discover/tv?api_key={clé}&language=fr-FR&with_genres={id_genre}
// sinon meme principe  
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/discover/tv?api_key=" . $cle_tmdb . "&language=fr-FR&with_genres=" . (int)$id_genre;
    return appelTMDB($url)['results'] ?? [];
}

function getFilmsPlateformeGenre($id_plateforme, $id_genre){
// Combinaison des fonctions getFilmsPlateforme() et getFilmsGenre()
// URL a construire : https://api.themoviedb.org/3/discover/movie?api_key={clé}&language=fr-FR&with_watch_providers={id_plateforme}&watch_region=FR&with_genres={id_genre}
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/discover/movie?api_key=" . $cle_tmdb . "&language=fr-FR&with_watch_providers=" . (int)$id_plateforme . "&watch_region=FR&with_genres=" . (int)$id_genre;
    return appelTMDB($url)['results'] ?? [];
}

function getSeriesPlateformeGenre($id_plateforme, $id_genre){
// Combinaison des fonctions getSeriesPlateforme() et getSeriesGenre()
// URL a construire : https://api.themoviedb.org/3/discover/tv?api_key={clé}&language=fr-FR&with_watch_providers={id_plateforme}&watch_region=FR&with_genres={id_genre}
    $cle_tmdb = $GLOBALS['API_TMDB_KEY'];
    $url = "https://api.themoviedb.org/3/discover/tv?api_key=" . $cle_tmdb . "&language=fr-FR&with_watch_providers=" . (int)$id_plateforme . "&watch_region=FR&with_genres=" . (int)$id_genre;
    return appelTMDB($url)['results'] ?? [];
}
