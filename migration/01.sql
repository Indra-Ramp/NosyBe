CREATE TABLE saison (
    id INTEGER PRIMARY KEY,
    label VARCHAR(100),
    pourcentage NUMERIC
);

CREATE TABLE date_saison (
    id INTEGER PRIMARY KEY,
    date1 TEXT,
    date2 TEXT,
    id_saison INTEGER REFERENCES saison(id)
);

CREATE TABLE sejour_min (
    id INTEGER PRIMARY KEY,
    date1 TEXT,
    date2 TEXT,
    min INTEGER
);