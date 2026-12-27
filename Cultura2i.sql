CREATE TABLE users(
    id INT NOT NULL AUTO_INCREMENT,
    pseudo VARCHAR(50) NOT NULL,
    passe VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    photo_profil VARCHAR(255),
    PRIMARY KEY(id) 
);

CREATE TABLE films (
    id INT NOT NULL, -- Reçoit le tmdb_id de l'API
    titre VARCHAR(255) NOT NULL,
    titre_original VARCHAR(255) DEFAULT NULL,
    synopsis TEXT,
    poster_path VARCHAR(255) DEFAULT NULL,
    backdrop_path VARCHAR(255) DEFAULT NULL,
    date_sortie DATE DEFAULT NULL,
    note_tmdb FLOAT(3,1) DEFAULT NULL,
    date_ajout_bdd DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY(id)
);

CREATE TABLE series (
    id INT NOT NULL, -- Reçoit le tmdb_id de l'API
    titre VARCHAR(255) NOT NULL,
    titre_original VARCHAR(255) DEFAULT NULL,
    synopsis TEXT,
    poster_path VARCHAR(255) DEFAULT NULL,
    backdrop_path VARCHAR(255) DEFAULT NULL,
    date_sortie DATE DEFAULT NULL,
    note_tmdb FLOAT(3,1) DEFAULT NULL,
    date_ajout_bdd DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

-- ON DELETE CASCADE : supprimer un utilisateur supprime aussi ses logs, ses likes et sa watchlist
CREATE TABLE logs_films(
    id INT NOT NULL AUTO_INCREMENT,
    id_user INT NOT NULL,
    tmdb_id INT NOT NULL,
    date_visionnage DATETIME,
    note FLOAT(2,1),
    critique TEXT,
    PRIMARY KEY(id),
    FOREIGN KEY(id_user) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY(tmdb_id) REFERENCES films(id)
);

CREATE TABLE logs_series(
    id INT NOT NULL AUTO_INCREMENT,
    id_user INT NOT NULL,
    tmdb_id INT NOT NULL,
    date_visionnage DATETIME,
    note FLOAT(2,1),
    critique TEXT,
    numero_saison INT,
    PRIMARY KEY(id),
    FOREIGN KEY(id_user) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY(tmdb_id) REFERENCES series(id)
);

CREATE TABLE likes_films (
    id INT NOT NULL AUTO_INCREMENT,
    id_user INT NOT NULL,
    tmdb_id INT NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tmdb_id) REFERENCES films(id)
);

CREATE TABLE likes_series (
    id INT NOT NULL AUTO_INCREMENT,
    id_user INT NOT NULL,
    tmdb_id INT NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tmdb_id) REFERENCES series(id)
);

CREATE TABLE watchlist_films (
    id INT NOT NULL AUTO_INCREMENT,
    id_user INT NOT NULL,
    tmdb_id INT NOT NULL,
    date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tmdb_id) REFERENCES films(id)
);

CREATE TABLE watchlist_series (
    id INT NOT NULL AUTO_INCREMENT,
    id_user INT NOT NULL,
    tmdb_id INT NOT NULL,
    date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tmdb_id) REFERENCES series(id)
);

ALTER TABLE likes_films
ADD CONSTRAINT uq_likes_films UNIQUE (id_user, tmdb_id);

ALTER TABLE likes_series
ADD CONSTRAINT uq_likes_series UNIQUE (id_user, tmdb_id);

ALTER TABLE watchlist_films
ADD CONSTRAINT uq_watchlist_films UNIQUE (id_user, tmdb_id);

ALTER TABLE watchlist_series
ADD CONSTRAINT uq_watchlist_series UNIQUE (id_user, tmdb_id);
