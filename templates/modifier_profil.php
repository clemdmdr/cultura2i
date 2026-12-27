<?php
// Si la page est appelée directement ou que l'utilisateur n'est pas connecté
if (basename($_SERVER["PHP_SELF"]) != "index.php" || empty($_SESSION["connecte"])) {
    header("Location:index.php?view=login");
    die("");
}

include_once "libs/modele.php";

$id   = $_SESSION["id_user"];
$info = getInfosUser($id);

// Photo de profil
$photo = (!empty($info["photo_profil"])) 
    ? "ressources/uploads/" . $info["photo_profil"] 
    : "https://ui-avatars.com/api/?name=" . urlencode($info["pseudo"]) . "&background=333&color=fff&size=80";
?>

<div class="profil-page">

    <div class="profil-header">
        <div class="profil-header-left">
            <img src="<?php echo $photo; ?>" alt="Photo de profil" class="profil-avatar">
            <div class="profil-identite">
                <h1><?php echo htmlspecialchars($info["pseudo"]); ?></h1>
                <p class="profil-email">@<?php echo htmlspecialchars($info["pseudo"]); ?></p>
            </div>
        </div>
        <a href="index.php?view=profil" class="btn-modifier">← Retour au profil</a>
    </div>

    <!-- MODIFIER INFOS -->
    <div class="modifier-section">
        <h2>Informations personnelles</h2>
        <form action="controleur.php" method="post" class="modifier-form">
            <div class="modifier-group">
                <label for="pseudo">Pseudo</label>
                <input type="text" id="pseudo" name="pseudo" class="modifier-input"
                       value="<?php echo htmlspecialchars($info["pseudo"]); ?>" placeholder="Votre pseudo">
            </div>
            <div class="modifier-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="modifier-input"
                       value="<?php echo htmlspecialchars($info["email"]); ?>" placeholder="Votre email">
            </div>
            <button type="submit" name="action" value="ModifierInfos" class="btn-submit">
                Sauvegarder les modifications
            </button>
        </form>
    </div>

    <!-- MODIFIER MOT DE PASSE -->
    <div class="modifier-section">
        <h2>Changer le mot de passe</h2>
        <form action="controleur.php" method="post" class="modifier-form">
            <div class="modifier-group">
                <label for="ancien_passe">Mot de passe actuel</label>
                <input type="password" id="ancien_passe" name="ancien_passe" class="modifier-input"
                       placeholder="Mot de passe actuel">
            </div>
            <div class="modifier-group">
                <label for="nouveau_passe">Nouveau mot de passe</label>
                <input type="password" id="nouveau_passe" name="nouveau_passe" class="modifier-input"
                       placeholder="Nouveau mot de passe">
            </div>
            <div class="modifier-group">
                <label for="confirm_passe">Confirmer le nouveau mot de passe</label>
                <input type="password" id="confirm_passe" name="confirm_passe" class="modifier-input"
                       placeholder="Confirmer le mot de passe">
            </div>
            <button type="submit" name="action" value="ModifierPasse" class="btn-submit">
                Changer le mot de passe
            </button>
        </form>
    </div>

    <!-- MODIFIER PHOTO -->
    <div class="modifier-section">
        <h2>Photo de profil</h2>
        <form action="controleur.php" method="post" enctype="multipart/form-data" class="modifier-form">
            <div class="modifier-photo-preview">
                <img src="<?php echo $photo; ?>" alt="Photo actuelle" class="profil-avatar" id="preview-photo">
            </div>
            <div class="modifier-group">
                <label for="photo">Choisir une nouvelle photo</label>
                <input type="file" id="photo" name="photo" class="modifier-input-file"
                       accept="image/jpeg, image/png, image/webp">
            </div>
            <button type="submit" name="action" value="ModifierPhoto" class="btn-submit">
                Mettre à jour la photo
            </button>
        </form>
    </div>

</div>

