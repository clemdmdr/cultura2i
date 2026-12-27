<?php

/** 
 * Fichier : modele.php  
 * Projet : Cultura'2i : Groupe 6  
 * Auteur : Clément Demandre  
 * Module : Données & API Core  
 * Description : Intégration complète de l'API externe TMDB (maLibTMDB.php) et conception de la base de données locale (modele.php). 
 * Dernière mise à jour : 26/05/2026
 */

/* Dans ce fichier, on définit diverses fonctions permettant de récupérer des données utiles pour notre site.*/


include_once("maLibSQL.pdo.php"); 

/* Fonction sur la table users */

function getUserByemail($email){
  // Retourne les infos d'utilisateur par son email de connexion
  $sql = "SELECT * FROM users WHERE email = '$email';";
  return parcoursRs(SQLSelect($sql))[0] ?? null;
}

function creerUser($email, $pseudo, $passe){
  // Créer un nouvel utilisateur dans la BDD. Retourne l'id du nouveau utilisateur
  // ATTENTION : $passe doit être hashé avec password_hash() avant d'appeler cette fonction
  $sql = "INSERT INTO users (pseudo, passe , email) VALUES ('$pseudo', '$passe', '$email');";
  return SQLInsert($sql);
}

function getInfosUser($idUser){
  // Retourne toutes les infos d'un user donné
  $sql = "SELECT * FROM users WHERE id = '$idUser'";
  return parcoursRs(SQLSelect($sql))[0] ?? null;
}

function modifierUser($idUser, $email = false, $pseudo = false){
  // Modifie certaines infos d'un user donné. 
  // Si email = pseudo = false on ne modifie rien et retourne false (0)
  // Si modification réussi on retourne vrai (1)
  if ($email == false && $pseudo == false){
    return false;
  }
  else if ($email == false){
    $sql = "UPDATE users SET pseudo = '$pseudo' WHERE id = '$idUser';";
  }
  else if ($pseudo == false){
    $sql = "UPDATE users SET email = '$email' WHERE id = '$idUser';";
  }
  else{
    $sql = "UPDATE users SET pseudo = '$pseudo', email = '$email' WHERE id = '$idUser';";
  }
  return SQLUpdate($sql);
}

function modifierPasseUser($idUser, $passe){
  // Modifie le mot de passe d'un user donné.
  // Si modification échoue retourne 0 (faux)
  // Si modification réussie retourne 1 (vrai)
  // ATTENTION : $passe doit être hashé avec password_hash() avant d'appeler cette fonction
  $sql = "UPDATE users SET passe = '$passe' WHERE id = '$idUser';";
  return SQLUpdate($sql);
}




/* Fonction pour la page d'un film */

function verifLogFilm($idUser, $idContenu){
  // Verifie si un user donné a déjà noté ou vu le film
  $sql = "SELECT * FROM logs_films WHERE tmdb_id = '$idContenu' AND id_user = '$idUser';";
  if (SQLSelect($sql) == false) return false;
  else return true;
}

function getNoteCritiqueFilm($idUser, $idContenu){
  // Récupere la note ainsi que la critique d'un user donné pour un film donné
  $sql = "SELECT note, critique FROM logs_films WHERE tmdb_id = '$idContenu' AND id_user = '$idUser';";
  return parcoursRs(SQLSelect($sql))[0] ?? null;
}

function verifLikeFilm($idUser, $idContenu){
  // Verifie si un user donné a déjà liké le film
  $sql = "SELECT * FROM likes_films WHERE tmdb_id = '$idContenu' AND id_user = '$idUser';";
  if (SQLSelect($sql) == false) return false;
  else return true;
}

function getNoteGlobaleFilm($idContenu){
  // Recupere les notes de de tous les logs pour un film donné
  // Calcule et retourne la moyenne de ces notes
  $sql = "SELECT AVG(note) AS Moyenne FROM logs_films WHERE tmdb_id = '$idContenu';";
  return SQLGetChamp($sql);
}




/* Fonctions pour la page d'une série */

function verifLogSerie($idUser, $idContenu, $numSaison){
  // Verifie si un user donné a déjà noté ou vu le film
  $sql = "SELECT * FROM logs_series WHERE tmdb_id = '$idContenu' AND id_user = '$idUser' AND numero_saison = '$numSaison';";
  if (SQLSelect($sql) == false) return false;
  else return true;
}

function getNoteCritiqueSerie($idUser, $idContenu, $numeroSaison){
  // Récupere la note ainsi que la critique d'un user donné pour une saison d'une série donnée
  $sql = "SELECT note, critique FROM logs_series WHERE tmdb_id = '$idContenu' AND id_user = '$idUser' AND numero_saison = '$numeroSaison';";
  return parcoursRs(SQLSelect($sql))[0] ?? null;
}

function verifLikeSerie($idUser, $idContenu){
  // Verifie si un user donné a déjà liké la série
  $sql = "SELECT * FROM likes_series WHERE tmdb_id = '$idContenu' AND id_user = '$idUser';";
  if (SQLSelect($sql) == false) return false;
  else return true;
}

function getNoteGlobaleSerie($idContenu, $numeroSaison){
  // Recupere les notes de de tous les logs pour une saison d'une série donnée
  // Calcule et retourne la moyenne de ces notes
  $sql = "SELECT AVG(note) AS Moyenne FROM logs_series WHERE tmdb_id = '$idContenu' AND numero_saison = '$numeroSaison';";
  return SQLGetChamp($sql);
}




/* Fonctions pour la watchlist */

function listerWatchlistFilm($idUser){
  // Liste tous les films qui sont dans la watchlist d'un user donné
  $sql = "SELECT tmdb_id FROM watchlist_films WHERE id_user = '$idUser';";
  return parcoursRs(SQLSelect($sql));
}

function listerWatchlistSerie($idUser){
  // Liste toutes les séries qui sont dans la watchlist d'un user donné
  $sql = "SELECT tmdb_id FROM watchlist_series WHERE id_user = '$idUser';";
  return parcoursRs(SQLSelect($sql));  
}

function ajouterWatchlistFilm($idUser, $idFilm){
  // Ajoute un film donné dans la watchlist d'un user donné
  $sql = "INSERT INTO watchlist_films(id_user, tmdb_id) VALUES ('$idUser', '$idFilm');";
  return SQLInsert($sql);
}

function ajouterWatchlistSerie($idUser, $idSerie){
  // Ajoute une série donnée dans la watchlist d'un user donné
  $sql = "INSERT INTO watchlist_series(id_user, tmdb_id) VALUES ('$idUser', '$idSerie');";
  return SQLInsert($sql);
}

function supprimerWatchlistFilm($idUser, $idFilm){
  // Supprime un film donné de la watchlist d'un user donné
  $sql = "DELETE FROM watchlist_films WHERE id_user = '$idUser' AND tmdb_id = '$idFilm';";
  return SQLDelete($sql);
}

function supprimerWatchlistSerie($idUser, $idSerie){
  // Supprime une série donnée de la watchlist d'un user donné
  $sql = "DELETE FROM watchlist_series WHERE id_user = '$idUser' AND tmdb_id = '$idSerie';";
  return SQLDelete($sql);
}




/* Fonctions sur l'historique de visionnage */

function getLogUserFilm($idUser){
  // Récupere tous les logs de film d'un user donné (historique de visionnage de films)
  $sql = "SELECT * FROM logs_films WHERE id_user = '$idUser';";
  return parcoursRs(SQLSelect($sql));
}

function getLogUserSerie($idUser){
  // Récupere tous les logs de série d'un user donné (historique de visionnage de séries)
  $sql = "SELECT * FROM logs_series WHERE id_user = '$idUser';";
  return parcoursRs(SQLSelect($sql));
}

function ajouterLogFilm($idUser, $idFilm, $note = NULL, $critique = NULL){
  // Ajoute a l'historique de visionnage
  // Interprétation : Ajoute un log pour un film donné et un user donné
  if ($note == NULL && $critique != NULL) return false;
  else $sql = "INSERT INTO logs_films(id_user, tmdb_id, date_visionnage, note, critique) VALUES ('$idUser', '$idFilm', NOW(), '$note', '$critique');";
  return SQLInsert($sql);
}

function ajouterLogSerie($idUser, $idSerie, $numSaison, $note = NULL, $critique = NULL){
  // Ajoute a l'historique de visionnage
  // Interprétation : Ajoute un log pour une saison donnée d'une série donnée et un user donné
  if ($note == NULL && $critique != NULL) return false;
  else $sql = "INSERT INTO logs_series(id_user, tmdb_id, date_visionnage, numero_saison, note, critique) VALUES ('$idUser', '$idSerie', NOW(), '$numSaison', '$note', '$critique');";
  return SQLInsert($sql);
}


function modifierLogFilm($idUser, $idFilm, $date_vu = false, $note = NULL, $critique = NULL){
  // Modifie les infos d'un log (date de visionnage, note, critique) d'un film donné pour un user donné
  if ($date_vu == false && $note == NULL && $critique == NULL) return false; // On ne modifie rien 
  else if ($date_vu != false){
    if ($note != NULL && $critique == NULL) $sql = "UPDATE logs_films SET date_visionnage = '$date_vu', note = '$note' WHERE id_user = '$idUser' AND tmdb_id = '$idFilm';"; // On modifie date et note
    else if ($note == NULL && $critique != NULL) return false;
    else if ($note != NULL && $critique != NULL) $sql = "UPDATE logs_films SET date_visionnage = '$date_vu', note = '$note', critique = '$critique' WHERE id_user = '$idUser' AND tmdb_id = '$idFilm';"; // On modifie date, note et critique
    else $sql = "UPDATE logs_films SET date_visionnage = '$date_vu' WHERE id_user = '$idUser' AND tmdb_id = '$idFilm';"; // On modifie uniquement la date
  }
  else if ($date_vu == false){
    if ($note != NULL && $critique == NULL) $sql = "UPDATE logs_films SET note = '$note' WHERE id_user = '$idUser' AND tmdb_id = '$idFilm';"; // On modifie uniquement note
    else if ($note == NULL && $critique != NULL) return false;
    else if ($note != NULL && $critique != NULL) $sql = "UPDATE logs_films SET note = '$note', critique = '$critique' WHERE id_user = '$idUser' AND tmdb_id = '$idFilm';"; // On modifie note et critique
    else return false; // On ne modifie rien
  }
  return SQLUpdate($sql);
}

function modifierLogSerie($idUser, $idSerie, $numSaison, $date_vu = false, $note = NULL, $critique = NULL){
  // Modifie les infos d'un log (date de visionnage, note, critique) pour une saison donnée d'une série donnée et pour un user donné
  if ($date_vu == false && $note == NULL && $critique == NULL) return false; // On ne modifie rien 
  else if ($date_vu != false){
    if ($note != NULL && $critique == NULL) $sql = "UPDATE logs_series SET date_visionnage = '$date_vu', note = '$note' WHERE id_user = '$idUser' AND tmdb_id = '$idSerie' AND numero_saison = '$numSaison';"; // On modifie date et note
    else if ($note == NULL && $critique != NULL) return false;
    else if ($note != NULL && $critique != NULL) $sql = "UPDATE logs_series SET date_visionnage = '$date_vu', note = '$note', critique = '$critique' WHERE id_user = '$idUser' AND tmdb_id = '$idSerie' AND numero_saison = '$numSaison';"; // On modifie date, note et critique
    else $sql = "UPDATE logs_series SET date_visionnage = '$date_vu' WHERE id_user = '$idUser' AND tmdb_id = '$idSerie' AND numero_saison = '$numSaison';"; // On modifie uniquement la date
  }
  else if ($date_vu == false){
    if ($note != NULL && $critique == NULL) $sql = "UPDATE logs_series SET note = '$note' WHERE id_user = '$idUser' AND tmdb_id = '$idSerie' AND numero_saison = '$numSaison'"; // On modifie uniquement note
    else if ($note == NULL && $critique != NULL) return false;
    else if ($note != NULL && $critique != NULL) $sql = "UPDATE logs_series SET note = '$note', critique = '$critique' WHERE id_user = '$idUser' AND tmdb_id = '$idSerie' AND numero_saison = '$numSaison';"; // On modifie note et critique
    else return false; // On ne modifie rien
  }
  return SQLUpdate($sql);
}

function supprimerLogFilm($idUser, $idFilm){
  // Supprime le log d'un film donné pour un user donné
  $sql = "DELETE FROM logs_films WHERE id_user = '$idUser' AND tmdb_id = '$idFilm';";
  return SQLDelete($sql);
}

function supprimerLogSerie($idUser, $idSerie, $numSaison){
  // Supprime le log d'une saison donnée d'une serie donnée pour un user donné
  $sql = "DELETE FROM logs_series WHERE id_user = '$idUser' AND tmdb_id = '$idSerie' AND numero_saison = '$numSaison';";
  return SQLDelete($sql);
}

function ajouterLikeFilm($idUser, $idFilm){
  // Ajoute un like selon un film donné et un user donné
  $sql = "INSERT INTO likes_films (id_user, tmdb_id) VALUES ('$idUser', '$idFilm');";
  return SQLInsert($sql);
}

function ajouterLikeSerie($idUser, $idSerie){
  // Ajoute un like selon une série donnée et un user donné
  $sql = "INSERT INTO likes_series(id_user, tmdb_id) VALUES ('$idUser', '$idSerie');"; 
  return SQLInsert($sql);
}

function supprimerLikeFilm($idUser, $idFilm){
  // Supprimer un like d'un film donné selon un user donné
  $sql = "DELETE FROM likes_films WHERE id_user = '$idUser' AND tmdb_id = '$idFilm';";
  return SQLDelete($sql);
}

function supprimerLikeSerie($idUser, $idSerie){
  // Supprimer un like d'une série donné selon un user donné
  $sql = "DELETE FROM likes_series WHERE id_user = '$idUser' AND tmdb_id = '$idSerie';";
  return SQLDelete($sql);
}


function verifUserBdd($login,$password){
  // Vérifie que le user est bien présent dans la BDD
  $user = getUserByemail($login);
  if ($user && password_verify($password,$user["passe"]))
    return $user["id"];
  else
    return false;
}


function getCritiquesCommunauteFilm($idFilm){
  // Retourne toutes les critiques (non-vides) de tous les users pour un film donné
  $sql = "SELECT users.pseudo, logs_films.note, logs_films.critique, logs_films.date_visionnage 
          FROM logs_films 
          JOIN users ON logs_films.id_user = users.id 
          WHERE logs_films.tmdb_id = '$idFilm' AND logs_films.critique IS NOT NULL AND logs_films.critique != ''
          ORDER BY logs_films.date_visionnage DESC";
  return parcoursRs(SQLSelect($sql));
}


function getCritiquesCommunauteSerie($idSerie, $numSaison){
  // Retourne toutes les critiques (non-vides) de tous les users pour une saison d'une série donnée
  $sql = "SELECT users.pseudo, logs_series.note, logs_series.critique, logs_series.date_visionnage 
          FROM logs_series 
          JOIN users ON logs_series.id_user = users.id 
          WHERE logs_series.tmdb_id = '$idSerie' AND logs_series.critique IS NOT NULL AND logs_series.critique != '' AND logs_series.numero_saison = '$numSaison'
          ORDER BY logs_series.date_visionnage DESC";
  return parcoursRs(SQLSelect($sql));
}

function getNbFilmsVus($idUser) {
    // Retourne le nombre de films vus par un utilisateur
    $sql = "SELECT COUNT(*) as nb FROM logs_films WHERE id_user = '$idUser'";
    $res = parcoursRs(SQLSelect($sql));
    return $res[0]["nb"] ?? 0;
}
 
function getNbSeriesVues($idUser) {
    // Retourne le nombre de séries vues (distinctes) par un utilisateur
    $sql = "SELECT COUNT(DISTINCT tmdb_id) as nb FROM logs_series WHERE id_user = '$idUser'";
    $res = parcoursRs(SQLSelect($sql));
    return $res[0]["nb"] ?? 0;
}
 
function getNbWatchlist($idUser) {
    // Retourne le nombre total d'éléments en watchlist (films + séries)
    $sql = "SELECT 
                (SELECT COUNT(*) FROM watchlist_films WHERE id_user = '$idUser') +
                (SELECT COUNT(*) FROM watchlist_series WHERE id_user = '$idUser') as nb";
    $res = parcoursRs(SQLSelect($sql));
    return $res[0]["nb"] ?? 0;
}

function getNoteMoyenne($idUser) {
    // Retourne la note moyenne donnée par un utilisateur (films + séries)
    $sql = "SELECT AVG(note) as moyenne FROM (
                SELECT note FROM logs_films WHERE id_user = '$idUser' AND note IS NOT NULL
                UNION ALL
                SELECT note FROM logs_series WHERE id_user = '$idUser' AND note IS NOT NULL
            ) as toutes_notes";
    $res = parcoursRs(SQLSelect($sql));
    return $res[0]["moyenne"] ?? null;
}
 
function getDerniersFilmsVus($idUser, $limite = 8) {
    // Retourne les derniers films vus avec poster et note
    $sql = "SELECT f.titre, f.poster_path, lf.note, lf.date_visionnage
            FROM logs_films AS lf
            JOIN films AS f ON f.id = lf.tmdb_id
            WHERE lf.id_user = '$idUser'
            ORDER BY lf.date_visionnage DESC
            LIMIT $limite";
    return parcoursRs(SQLSelect($sql));
}
 
function getWatchlistFilmsAvecDetails($idUser, $limite = 8) {
    // Retourne les films en watchlist avec poster et note TMDB
    // (différent de listerWatchlistFilm qui retourne seulement tmdb_id)
    $sql = "SELECT f.titre, f.poster_path, f.note_tmdb
            FROM watchlist_films AS wf
            JOIN films AS f ON f.id = wf.tmdb_id
            WHERE wf.id_user = '$idUser'
            ORDER BY wf.date_ajout DESC
            LIMIT $limite";
    return parcoursRs(SQLSelect($sql));
}

function getHistorique($idUser, $limite = 5) {
    // Retourne les derniers logs films ET séries mélangés triés par date
    $sql = "SELECT f.titre, f.poster_path, lf.note, lf.date_visionnage
            FROM logs_films AS lf
            JOIN films AS f ON f.id = lf.tmdb_id
            WHERE lf.id_user = '$idUser'
            UNION ALL /* Meme que UNION mais permet d’inclure tous les enregistrements, même les doublons.*/
            SELECT s.titre, s.poster_path, ls.note, ls.date_visionnage
            FROM logs_series AS ls
            JOIN series AS s ON s.id = ls.tmdb_id
            WHERE ls.id_user = '$idUser'
            ORDER BY date_visionnage DESC
            LIMIT $limite";
    return parcoursRs(SQLSelect($sql));
}

function filmExisteEnCache($idFilm) {
    // On compte combien de fois cet ID apparaît dans notre table locale
    $sql = "SELECT COUNT(*) FROM films WHERE id = '$idFilm'";
    
    // SQLGetChamp renvoie directement le résultat (0 s'il n'existe pas, 1 s'il existe)
    return SQLGetChamp($sql);
}

function serieExisteEnCache($idSerie){
  $sql = "SELECT COUNT(*) FROM series WHERE id = '$idSerie'";
  return SQLGetChamp($sql);
}

function ajouterFilmBDD($idFilm, $titre, $poster){
    // Ces valeurs viennent de l'API et pas de valider() : il faut les échapper ici (ex : L'Odyssée)
    $titre = addslashes($titre);
    $poster = addslashes($poster ?? '');
    $sql = "INSERT INTO films (id, titre, poster_path) VALUES ('$idFilm', '$titre', '$poster')";
    return SQLInsert($sql);
}

function ajouterSerieBDD($idSerie, $titre, $poster){
    // Ces valeurs viennent de l'API et pas de valider() : il faut les échapper ici (ex : L'Odyssée)
    $titre = addslashes($titre);
    $poster = addslashes($poster ?? '');
  $sql = "INSERT INTO series (id, titre, poster_path) VALUES ('$idSerie', '$titre', '$poster')";
    return SQLInsert($sql);
}
