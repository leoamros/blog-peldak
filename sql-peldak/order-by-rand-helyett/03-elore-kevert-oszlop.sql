-- ORDER BY RAND() helyett – 3. Előre kevert oszlop
-- Előtte: 01-tabla-es-lekerdezesek.sql, 02-lyukak.php (a tábla ekkor 300 ezer soros).
-- Futtatás: mariadb -uroot -t -vvv < 03-elore-kevert-oszlop.sql

USE blog_peldak_sql;
SELECT COUNT(*) FROM termekek;

ALTER TABLE termekek
  ADD veletlen DOUBLE NOT NULL DEFAULT (RAND()),
  ADD INDEX idx_veletlen (veletlen);

-- MariaDB 11.4-ben az ALTER minden meglévő sorba ugyanazt az értéket írja: 1
SELECT COUNT(DISTINCT veletlen) FROM termekek;

UPDATE termekek SET veletlen = RAND();
SELECT COUNT(DISTINCT veletlen) FROM termekek;

-- Az új sor már saját értéket kap a DEFAULT (RAND())-ból
INSERT INTO termekek (nev, cikkszam, kategoria_id, ar, letrehozva)
VALUES ('Próba 1', '999998', 1, 1000, NOW()), ('Próba 2', '999999', 1, 1000, NOW());
SELECT id, veletlen FROM termekek WHERE cikkszam IN ('999998', '999999');
DELETE FROM termekek WHERE cikkszam IN ('999998', '999999');

-- A lekérdezés (a PHP-változat: 04-elore-kevert.php)
SET @r = RAND();
EXPLAIN SELECT id, nev FROM termekek WHERE veletlen >= @r ORDER BY veletlen LIMIT 1;
SELECT id, nev FROM termekek WHERE veletlen >= @r ORDER BY veletlen LIMIT 1;

-- Mennyire egyenetlenek a rések? A legnagyobb rés az átlag hányszorosa,
-- és hány sor kapta ugyanazt az értéket, mint az előtte álló.
SELECT MAX(res) / AVG(res) AS legnagyobb_per_atlag, SUM(res = 0) AS azonos_ertek
FROM (
  SELECT veletlen - LAG(veletlen) OVER (ORDER BY veletlen) AS res FROM termekek
) r;

