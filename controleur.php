<?php
session_start();
// Basé sur le fichier utilisé en CTP de backend

	include_once "libs/maLibUtils.php";	
	include_once "libs/modele.php"; 
	include_once "libs/maLibSecurisation.php"; 
	include_once "libs/maLibTMDB.php";

	$qs = "";
	
	// voir les entetes HTTP venant du client : 
	// tprint($_SERVER);
	// die("");

	if ($action = valider("action"))
	{
		ob_start ();
		echo "Action = '$action' <br />";

		switch($action)
		{
			
			case 'Connexion' :
                // On verifie la presence des champs login et passe
                if ($login = valider("email"))
                if ($passe = valider("passe")) {
                    // On verifie l'utilisateur, 
                    // et on crée des variables de session si tout est OK
                    // Cf. maLibSecurisation
                    if (verifUser($login, $passe)) {
                    // On redirigera vers la page index automatiquement, avec la vue d'accueil
                    $qs = http_build_query(array("view" => "accueil", "msg" => "Connexion réussie, bienvenue " . $_SESSION["pseudo"] . " !"));
                    } else {
                    $qs = http_build_query(array("view" => "login", "msg" => "Erreur de connexion, veuillez réessayer"));
                    }
                }
            break;

			case 'Logout' :
			case 'logout' :
				session_destroy();
				$qs = http_build_query(array("view" => "login", "msg" => "Déconnexion réussie"));
			break;

			case "EnregistrerAvis" :
				if($idUser = $_SESSION["id_user"] ?? NULL){
					$idFilm = (int)valider("tmdb_id");
					$note = valider("note");
					$critique = valider("critique");

					$filmEnCache = filmExisteEnCache($idFilm);
                    if(!$filmEnCache){
                        $infosAPI = getFilmTMDB($idFilm);
                        if($infosAPI){
                            $titre = $infosAPI['title'];
                            $poster = $infosAPI['poster_path'];
                            ajouterFilmBDD($idFilm, $titre, $poster);
                        }
					}

					if(verifLogFilm($idUser, $idFilm)){
						modifierLogFilm($idUser, $idFilm, false, $note, $critique);
					} else{
						ajouterLogFilm($idUser, $idFilm, $note, $critique);
					}
					$qs = "?view=film&tmdb_id=" . $idFilm . "&msg=" . urlencode("Votre avis a été enregistré");
				}
			break;

			case "EnregistrerAvisSerie" :
				if($idUser = $_SESSION["id_user"] ?? NULL){
					$idSerie = (int)valider("tmdb_id");
					$saison = (int)(valider("saison") ?: 1);
					$note = valider("note");
					$critique = valider("critique");

					$serieEnCache = serieExisteEnCache($idSerie);
                    if(!$serieEnCache){
                        $infosAPI = getSerieTMDB($idSerie);
                        if($infosAPI){
                            $titre = $infosAPI['name'];
                            $poster = $infosAPI['poster_path'];
                            ajouterSerieBDD($idSerie, $titre, $poster);
                        }
                    }

					if(verifLogSerie($idUser, $idSerie, $saison)){
						modifierLogSerie($idUser, $idSerie, $saison, false, $note, $critique);
					} else{
						ajouterLogSerie($idUser, $idSerie, $saison, $note, $critique);
					}
					$qs = "?view=serie&tmdb_id=" . $idSerie . "&saison=" . $saison;				
				}	
			break;

			case "ChangerLike" :
				if($idUser = $_SESSION["id_user"] ?? NULL){
					$idFilm = (int)valider("tmdb_id");
					
					$filmEnCache = filmExisteEnCache($idFilm);
                    if(!$filmEnCache){
                        $infosAPI = getFilmTMDB($idFilm);
                        if($infosAPI){
                            $titre = $infosAPI['title'];
                            $poster = $infosAPI['poster_path'];
                            ajouterFilmBDD($idFilm, $titre, $poster);
                        }
					}

					if(verifLikeFilm($idUser, $idFilm)){
						supprimerLikeFilm($idUser, $idFilm);
					} else{
						ajouterLikeFilm($idUser, $idFilm);
					}
				$qs = http_build_query(array("view" => "film", "tmdb_id" => $idFilm));
				}
			break;

			case "ChangerLikeSerie" :
				if($idUser = $_SESSION["id_user"] ?? NULL){
					$idSerie = (int)valider("tmdb_id");

					$serieEnCache = serieExisteEnCache($idSerie);
                    if(!$serieEnCache){
                        $infosAPI = getSerieTMDB($idSerie);
                        if($infosAPI){
                            $titre = $infosAPI['name'];
                            $poster = $infosAPI['poster_path'];
                            ajouterSerieBDD($idSerie, $titre, $poster);
                        }
                    }
					
					if(verifLikeSerie($idUser, $idSerie)){
						supprimerLikeSerie($idUser, $idSerie);
					} else{
						ajouterLikeSerie($idUser, $idSerie);
					}
				$qs = http_build_query(array("view" => "serie", "tmdb_id" => $idSerie));
				}
			break;

			case "ChangerWatchlist" :
				if($idUser = $_SESSION["id_user"] ?? NULL){
					$idFilm = (int)valider("tmdb_id");
					
					$filmEnCache = filmExisteEnCache($idFilm);

					if(!$filmEnCache){
						$infosAPI = getFilmTMDB($idFilm);
						if($infosAPI) ajouterFilmBDD($idFilm, $infosAPI['title'], $infosAPI['poster_path']);
					}


					$watchlist = listerWatchlistFilm($idUser);
					$dejaDansWatchlist = false;
					foreach($watchlist as $film){
						if($film["tmdb_id"] == $idFilm){
							$dejaDansWatchlist = true; 
							break;
						}
					} 
					if($dejaDansWatchlist){
						supprimerWatchlistFilm($idUser, $idFilm);
					} else{
						ajouterWatchlistFilm($idUser, $idFilm);
					}
				$qs = http_build_query(array("view" => "film", "tmdb_id" => $idFilm));
				}
			break;

			case "ChangerWatchlistSerie" :
				if($idUser = $_SESSION["id_user"] ?? NULL){
					$idSerie = (int)valider("tmdb_id");

					$serieEnCache = serieExisteEnCache($idSerie);

					if(!$serieEnCache){
						$infosAPI = getSerieTMDB($idSerie);
						if($infosAPI) ajouterSerieBDD($idSerie, $infosAPI['name'], $infosAPI['poster_path']);
					}

					$watchlist = listerWatchlistSerie($idUser);
					$dejaDansWatchlist = false;
					foreach($watchlist as $serie){
						if($serie["tmdb_id"] == $idSerie){
							$dejaDansWatchlist = true; 
							break;
						}
					} 
					if($dejaDansWatchlist){
						supprimerWatchlistSerie($idUser, $idSerie);
					} else{
						ajouterWatchlistSerie($idUser, $idSerie);
					}
				$qs = http_build_query(array("view" => "serie", "tmdb_id" => $idSerie));
				}
			break;

			case 'Inscription':
                // On verifie la presence des champs 
                if ($email = valider("email"))
                if ($passe = valider("passe"))
                if ($pseudo = valider("pseudo"))
                if ($confirmpasse = valider("confirmpasse")) {

                    if ($passe == $confirmpasse ) {
                        if ( empty(getUserByemail($email))) {
                            $mdp = password_hash($passe,PASSWORD_DEFAULT);
                            creerUser($email, $pseudo, $mdp);
                            // On redirigera vers la page index automatiquement, avec la vue d'accueil
                            verifUser($email, $passe); // on connecte directement le nouvel utilisateur
                            $qs = array("view" => "accueil", "msg" => "Inscription réussie, bienvenue " . $_SESSION["pseudo"] . " !");
                        }
                        else {
                            $qs = array("view" => "inscription", "msg" => "Email déjà utilisé, veuillez réessayer");
                        }
                    } else {
                        $qs = array("view" => "inscription", "msg" => "Les mots de passe ne correspondent pas");
                    }
                }
                if ($qs == "") $qs = array("view" => "inscription", "msg" => "Veuillez remplir tous les champs");
            break;

			case 'ModifierInfos':
                if (empty($_SESSION["connecte"])) {
                    $qs = array("view" => "login", "msg" => "Vous devez être connecté");
                    break;
                }
                $id     = $_SESSION["id_user"];
                $pseudo = valider("pseudo");
                $email  = valider("email");

                if (!$pseudo && !$email) {
                    $qs = array("view" => "modifier_profil", "msg" => "Aucune modification effectuée");
                    break;
                }
                // L'email est unique dans la BDD : on verifie qu'il n'est pas pris par quelqu'un d'autre
                $autre = $email ? getUserByemail($email) : null;
                if ($autre && $autre["id"] != $id) {
                    $qs = array("view" => "modifier_profil", "msg" => "Cet email est déjà utilisé");
                    break;
                }
                modifierUser($id, $email, $pseudo);
                // On met à jour la session avec les valeurs enregistrées
                $info = getInfosUser($id);
                $_SESSION["pseudo"] = $info["pseudo"];
                $_SESSION["email"] = $info["email"];
                $qs = array("view" => "profil", "msg" => "Profil mis à jour avec succès !");
            break;

			case 'ModifierPasse':
                if (empty($_SESSION["connecte"])) {
                    $qs = array("view" => "login", "msg" => "Vous devez être connecté");
                    break;
                }
                $id = $_SESSION["id_user"];
                $ancien_passe = valider("ancien_passe");
                $nouveau_passe = valider("nouveau_passe");
                $confirm_passe = valider("confirm_passe");

                if (!$ancien_passe || !$nouveau_passe || !$confirm_passe) {
                    $qs = array("view" => "modifier_profil", "msg" => "Veuillez remplir tous les champs");
                    break;
                }
                if ($nouveau_passe !== $confirm_passe) {
                    $qs = array("view" => "modifier_profil", "msg" => "Les mots de passe ne correspondent pas");
                    break;
                }
                // On vérifie l'ancien mot de passe
                $info = getInfosUser($id);
                if (!password_verify($ancien_passe, $info["passe"])) {
                    $qs = array("view" => "modifier_profil", "msg" => "Mot de passe actuel incorrect");
                    break;
                }
                $hash = password_hash($nouveau_passe, PASSWORD_DEFAULT);
                $result = modifierPasseUser($id, $hash);
                if ($result) {
                    $qs = array("view" => "profil", "msg" => "Mot de passe modifié avec succès !");
                } else {
                    $qs = array("view" => "modifier_profil", "msg" => "Erreur lors de la modification");
                }
            break;

			case 'ModifierPhoto':
                if (empty($_SESSION["connecte"])) {
                    $qs = array("view" => "login", "msg" => "Vous devez être connecté");
                    break;
                }
                $id = $_SESSION["id_user"];

                if (empty($_FILES["photo"]["tmp_name"])) {
                    $qs = array("view" => "modifier_profil", "msg" => "Aucune photo sélectionnée, ou photo trop lourde");
                    break;
                }

                // On regarde le contenu du fichier et pas son extension : sinon on pourrait envoyer un script .php
                $extensions = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_WEBP => "webp"];
                $infosImage = @getimagesize($_FILES["photo"]["tmp_name"]);
                $extension = $extensions[$infosImage[2] ?? 0] ?? false;
                if (!$extension) {
                    $qs = array("view" => "modifier_profil", "msg" => "Format accepté : JPG, PNG ou WebP");
                    break;
                }
                $nomFichier  = "avatar" . $id . "." . $extension;
                $destination = __DIR__ . "/ressources/uploads/" . $nomFichier;

                // Déplace le fichier uploadé depuis le dossier temporaire vers ressources/uploads
                if (move_uploaded_file($_FILES["photo"]["tmp_name"], $destination)) {
                    SQLUpdate("UPDATE users SET photo_profil = '$nomFichier' WHERE id = '$id'");
                    $qs = array("view" => "profil", "msg" => "Photo mise à jour !");
                } else {
                    $qs = array("view" => "modifier_profil", "msg" => "Erreur lors de l'upload");
                }
            break;
		}
	}

	// rtrim : à la racine du serveur, dirname() renvoie déjà "/" et on obtenait "//index.php"
	$urlBase = rtrim(dirname($_SERVER["PHP_SELF"]), "/") . "/index.php";

	// Action non traitée (champ manquant, utilisateur non connecté...) : retour à la connexion ou à l'accueil
	if ($qs == "")
		$qs = array("view" => empty($_SESSION["connecte"]) ? "login" : "accueil");

	// On redirige vers la page index avec les bons arguments
	rediriger($urlBase, $qs);
