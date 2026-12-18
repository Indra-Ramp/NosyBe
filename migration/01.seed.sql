INSERT INTO saison (id, label, pourcentage) VALUES
(1, 'Basse', 100),
(2, 'Moyenne', 120),
(3, 'Haute', 150);

INSERT INTO date_saison (id, date1, date2, id_saison) VALUES
-- Basse saison (100%)
(1, '01-06', '04-30', 1),
(2, '12-01', '12-14', 1),

-- Moyenne saison (120%)
(3, '05-01', '07-14', 2),
(4, '09-16', '11-30', 2),

-- Haute saison (150%)
(5, '07-15', '09-15', 3),
(6, '12-15', '12-31', 3),
(7, '01-01', '01-05', 3);

INSERT INTO sejour_min (id, date1, date2, min) VALUES
-- Séjour minimal de 5 nuits (24 déc au 1er janv)
(1, '12-24', '12-31', 5),
(2, '01-01', '01-01', 5),

-- Séjour minimal de 3 nuits (autres dates de haute saison)
(3, '07-15', '09-15', 3),
(4, '12-15', '12-23', 3),
(5, '01-02', '01-05', 3);