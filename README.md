# Cultura'2i

Un journal de films et de séries, dans l'esprit de Letterboxd : on cherche une œuvre, on la note, on la critique, on la garde pour plus tard.

Projet web de première année à l'IG2I (Centrale Lille), réalisé en binôme en 2026.
PHP sans framework, MariaDB, CSS et JavaScript écrits à la main, données fournies par l'API [TMDB](https://www.themoviedb.org).

![Page d'accueil](docs/accueil.png)

## Ce qu'on peut faire

- créer un compte, modifier son profil, son mot de passe et sa photo
- parcourir les films et séries du moment, filtrer par plateforme puis par genre
- ouvrir une fiche : synopsis, casting, plateformes disponibles en France, note de la communauté
- noter et critiquer un film, ou une saison précise d'une série
- liker, remplir sa watchlist
- retrouver sur son profil ses statistiques, ses derniers films et son historique

## Installation

Il faut PHP 8 (avec `pdo_mysql`, `mbstring` et `openssl`), MariaDB ou MySQL, et une [clé API TMDB](https://www.themoviedb.org/settings/api) gratuite.

**macOS** (avec [Homebrew](https://brew.sh))

```bash
brew install php mariadb
brew services start mariadb
mariadb
```

**Linux** (Debian, Ubuntu)

```bash
sudo apt install php-cli php-mysql php-mbstring mariadb-server
sudo mariadb
```

Dans la console MariaDB, créer la base et son utilisateur :

```sql
CREATE DATABASE cultura2i CHARACTER SET utf8mb4;
CREATE USER 'cultura2i'@'127.0.0.1' IDENTIFIED BY 'votre_mot_de_passe';
CREATE USER 'cultura2i'@'localhost' IDENTIFIED BY 'votre_mot_de_passe';
GRANT ALL ON cultura2i.* TO 'cultura2i'@'127.0.0.1';
GRANT ALL ON cultura2i.* TO 'cultura2i'@'localhost';
exit
```

Puis, depuis le dossier du projet :

```bash
mariadb -h 127.0.0.1 -u cultura2i -p cultura2i < Cultura2i.sql
cp libs/config.example.php libs/config.php   # y mettre le mot de passe et la clé TMDB
php -S localhost:8000
```

Le site est sur <http://localhost:8000>. Les films s'enregistrent dans la base au fur et à mesure qu'on les note ; `php import_tmdb.php` permet d'en charger une première série.

## Organisation du code

| Fichier              | Rôle                                                   |
| -------------------- | ------------------------------------------------------ |
| `index.php`          | point d'entrée : prépare les données et choisit la vue |
| `controleur.php`     | traite les formulaires et les actions, puis redirige   |
| `libs/modele.php`    | toutes les requêtes SQL                                |
| `libs/maLibTMDB.php` | appels à l'API TMDB                                    |
| `templates/`         | les vues                                               |
| `Cultura2i.sql`      | création des tables                                    |

Un film n'est copié dans notre base que lorsqu'un utilisateur interagit avec lui. Le reste vient directement de TMDB, ce qui évite de maintenir un catalogue.

## Qui a fait quoi

- **Clément Demandre** : base de données et requêtes, intégration de l'API TMDB, catalogues, fiches films et séries, notes et likes
- **Florian Dhouailly** : comptes utilisateurs (inscription, connexion), profil, watchlist et historique

`maLibSQL.pdo.php`, `maLibUtils.php` et `maLibSecurisation.php` sont des bibliothèques fournies en cours, que nous avons adaptées.

## Limites

- Les requêtes SQL reposent sur l'échappement des paramètres. Des requêtes préparées seraient plus sûres.
- Les formulaires n'ont pas de protection CSRF. Le site est prévu pour tourner en local, pas pour être mis en ligne tel quel.

---

Ce produit utilise l'API TMDB mais n'est ni approuvé ni certifié par TMDB.
