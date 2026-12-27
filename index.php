<?php
ob_start(); // permet aux vues de rediriger même après l'affichage du header
session_start();
/* Basé sur le fichier utilisé en TP de backend */

	include_once "libs/maLibUtils.php";
	include_once "libs/maLibTMDB.php";
	include_once "libs/modele.php";


	// on récupère le paramètre view éventuel 
	$view = valider("view"); 

	// S'il est vide, on charge la vue accueil par défaut
	if (!$view) $view = "accueil"; 

	include("templates/header.php");

	// En fonction de la vue à afficher, on appelle tel ou tel template
	switch($view)
	{		

		case "accueil" : 
			include("templates/accueil.php");
		break;

		case "film" :
			// Recuperation de l'id du film
			$idFilm = (int)valider("tmdb_id");

			if (!$idFilm) rediriger("index.php", ["view" => "films"]);
			if ($idFilm){
				// Recuperation des données TMDB avec credits et providers FR
				$infostmdb = getFilmTMDB($idFilm);
				// On verifie si le film existe ou est trouvable
				if(empty($infostmdb)) rediriger("index.php", ["view" => "films", "msg" => "Film introuvable"]);

				// Initialisation
				$estLike = false;
				$dansWatchlist = false;
				$evaluation = false;

				// On verifie que l'id user existe bien dans les variables de session
				if(isset($_SESSION["id_user"])){
					$idUser = $_SESSION["id_user"]; // On récupere l'id d'user

					$estLike = verifLikeFilm($idUser, $idFilm); // on verifie si le film est deja liké

					$watchlist = listerWatchlistFilm($idUser); // on recupere tous les films en watchlist
					// On verifie si le film est dans la watchlist
					foreach($watchlist as $film){
						if($film["tmdb_id"] == $idFilm){
							$dansWatchlist = true;
							break;
						}
					}
					// si l'user a deja noté / vu le film on récupere son log
					if(verifLogFilm($idUser, $idFilm)){
						$evaluation = getNoteCritiqueFilm($idUser, $idFilm); 
					}
				}
				$noteGlobaleLocale = getNoteGlobaleFilm($idFilm); // On recupere la note moyenne du film (locale au site)
			}
		$realisateur = "";
		// On recupere le nom du producteur 
		foreach($infostmdb["credits"]["crew"] ?? [] as $membre){
			if($membre["job"] == 'Director'){
				$realisateur = $membre["name"];
				break;
			}
		}

		// Casting (8 premiers par choix technique / ethetique)

		$casting = array_slice($infostmdb["credits"]["cast"] ?? [], 0, 8);

		// Plateformes dispos en France (car notre site est francais <3)

		$plateformes = $infostmdb["watch/providers"]["results"]["FR"]["flatrate"] ?? [];

		// Critique communauté (tous users) 

		$critiqueCommunaute = getCritiquesCommunauteFilm($idFilm);
		
		include("templates/film.php");
		break;

		case "serie":
			$idSerie = (int)valider("tmdb_id"); // on recupere l'id de la serie
			$saisonSelectionnee = (int)(valider("saison") ?: 1); // on recupere la saison actuellement selectionnée sur la page, si pas de saison selectionnée, par défaut c'est 1

			if (!$idSerie) rediriger("index.php", ["view" => "series"]);
			if($idSerie){
				$infostmdb = getSerieTMDB($idSerie); // Recuperation des données TMDB avec credits et providers FR
				// On verifie si la série existe ou est trouvable
				if(empty($infostmdb)) rediriger("index.php", ["view" => "series", "msg" => "Série introuvable"]);

				// Initialisation
				$estLike = false;
				$dansWatchlist = false;
				$evaluation = false;

				// On verifie que l'id user existe bien dans les variables de session
				if(isset($_SESSION["id_user"])){
					$idUser = $_SESSION["id_user"]; // On recupere l'id de l'user 
					$estLike = verifLikeSerie($idUser, $idSerie); // on regarde si le serie est deja liké par l'user en question

					$watchlist = listerWatchlistSerie($idUser); // on recupere toutes les series dans la watchlist de l'user
					// On regarde si la série actuelle est dans la watchlist de l'user
					foreach($watchlist as $serie){
						if($serie["tmdb_id"] == $idSerie){
							$dansWatchlist = true;
							break;
						}
					}
					// on regarde si l'user a déja vu / noté cette séries (peu importe la saison)
					if(verifLogSerie($idUser, $idSerie, $saisonSelectionnee)){
						$evaluation = getNoteCritiqueSerie($idUser, $idSerie, $saisonSelectionnee); // on recupere la note eventuelle de l'user
					}
				}
				$noteGlobaleSaison = getNoteGlobaleSerie($idSerie, $saisonSelectionnee);  // On recupere la note moyenne de la saison actuellement selectionnée (locale au site)

				$createur = "";
				$createurs = $infostmdb["created_by"] ?? []; // on récupere tous les créateurs de série
				if(!empty($createurs)){
					// On recupere les noms de tous les créateurs de la série. Ex : ["Vince Gilligan", "Peter Gould"]
					$nomsCreateurs = [];
					foreach($createurs as $c){
						$nomsCreateurs[] = $c['name'];
					}
					$createur = implode(", ", $nomsCreateurs); // implode : Colle tous les éléments du tableau avec ", " comme séparateur. Résultat : "Vince Gilligan, Peter Gould"
				}

				// Casting (8 premiers par choix technique / ethetique)

				$casting = array_slice($infostmdb["credits"]["cast"] ?? [], 0, 8); // On ne prends que les 8 premiers elements de $infostmdb["credits"]["cast"]

				// Plateformes dispos en France (car notre site est francais <3)
					
				$plateformes = $infostmdb["watch/providers"]["results"]["FR"]["flatrate"] ?? [];

				// Critique communauté (tous users) 

				$critiqueCommunaute = getCritiquesCommunauteSerie($idSerie, $saisonSelectionnee); 
			}
			include("templates/serie.php");
		break;

		case "films":
			$filmsPopulaires = getFilmsPopulaires(); // On récupere tous les films les plus populaires au moment de la requete
			include("templates/films.php");
			break;
		
		case "series":
			$seriesPopulaires = getSeriesPopulaires(); // On récupere toutes les series les plus populaires au moment de la requete
			include("templates/series.php");
			break;

		case "plateforme":
			$idPlateforme = (int)valider("id"); // On recupere l'id de la plateforme 
			$idGenre = (int)valider("genre"); // Idem pour l'id du genre
			$typePlateforme = valider("type") == "serie" ? "serie" : "film"; // Idem pour le type de plateforme (film, serie). La valeur par défaut c'est "film"

			if($idGenre){
				// Si le genre existe ET type est film, alors on recupere les films qui correspondent au genre ET à la plateforme, sinon on recupere les series qui correspondent au genre ET à la plateforme
				$contenus = $typePlateforme == "film" ? getFilmsPlateformeGenre($idPlateforme, $idGenre) : getSeriesPlateformeGenre($idPlateforme, $idGenre);
			} // sans genre, la vue charge elle-même une ligne par genre
			include("templates/plateforme.php");
			break;
		
		case "recherche":
			$query = stripslashes(valider('q'));
			if($query){
				$resultatsFilms = rechercherFilm($query);
				$resultatsSeries = rechercherSerie($query);
			}
			include("templates/recherche.php");
			break;

		// Vues sans traitement particulier. Liste fermée : on n'inclut jamais un fichier choisi par l'URL
		case "login" :
		case "inscription" :
		case "profil" :
		case "modifier_profil" :
			include("templates/$view.php");
		break;

		default :
			rediriger("index.php");
	}

	// Dans tous les cas, on affiche le pied de page
	include("templates/footer.php");
