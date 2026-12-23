-- Lassú lekérdezés? Indexek és EXPLAIN MySQL-ben, MariaDB-ben
-- Eldobható adatbázis 300 ezer termékkel, utána a cikk lekérdezései sorban.
-- Futtatás: mariadb -uroot -t -vvv --force < 01-indexek-es-explain.sql
-- A --force azért kell, mert az EXPLAIN ANALYZE MariaDB-n szándékosan hibát ad.

DROP DATABASE IF EXISTS blog_peldak_sql;
CREATE DATABASE blog_peldak_sql CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog_peldak_sql;

CREATE TABLE termekek (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nev VARCHAR(100) NOT NULL,
  cikkszam VARCHAR(20) NOT NULL,
  kategoria_id INT UNSIGNED NOT NULL,
  ar INT UNSIGNED NOT NULL,
  letrehozva DATETIME NOT NULL
) ENGINE=InnoDB;

-- Számgenerátor 0-9 számjegyekből (MySQL-en és MariaDB-n is fut).
CREATE TABLE szamjegyek (d TINYINT UNSIGNED NOT NULL);
INSERT INTO szamjegyek VALUES (0),(1),(2),(3),(4),(5),(6),(7),(8),(9);

-- Ugyanaz a tábla, mint az ORDER BY RAND() cikk végén: 500 ezer sor, amiből
-- a 100 001-300 000 id-k törölve vannak, így 300 ezer marad (id 1-100 000 és 300 001-500 000).
-- 200 kategória (kategóriánként kb. 1500 termék), ár 1-50 000,
-- létrehozás 2020 júliusa és 2025 decembere között (2019-es sor nincs).
-- Név: 'Termék <id>', cikkszám: 400000 + id szövegként.
INSERT INTO termekek (nev, cikkszam, kategoria_id, ar, letrehozva)
SELECT CONCAT('Termék ', n), CAST(400000 + n AS CHAR), 1 + FLOOR(RAND() * 200),
       1 + FLOOR(RAND() * 50000), '2020-07-01' + INTERVAL FLOOR(RAND() * 1990 * 86400) SECOND
FROM (
  SELECT 1 + a.d + 10 * b.d + 100 * c.d + 1000 * e.d + 10000 * f.d + 100000 * g.d AS n
  FROM szamjegyek a, szamjegyek b, szamjegyek c, szamjegyek e, szamjegyek f, szamjegyek g
) szamok
WHERE n <= 500000
ORDER BY n;

DELETE FROM termekek WHERE id BETWEEN 100001 AND 300000;

ANALYZE TABLE termekek;
SELECT COUNT(*) FROM termekek;
SELECT COUNT(*) AS kategoria_42 FROM termekek WHERE kategoria_id = 42;

-- ---------------------------------------------------------------
-- Egy lekérdezés, három index
-- ---------------------------------------------------------------
-- Index nélkül
EXPLAIN SELECT * FROM termekek WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10;
SELECT * FROM termekek WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10;

ALTER TABLE termekek ADD INDEX idx_kategoria (kategoria_id);
EXPLAIN SELECT * FROM termekek WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10;
SELECT * FROM termekek WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10;

ALTER TABLE termekek ADD INDEX idx_kat_ar (kategoria_id, ar);
EXPLAIN SELECT * FROM termekek WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10;
SELECT * FROM termekek WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10;

-- Covering index: csak az index oszlopai (+ az id, ami minden InnoDB-indexben benne van)
EXPLAIN SELECT id, ar FROM termekek WHERE kategoria_id = 42;

-- Using temporary: csoportosítás index nélküli oszlopon
EXPLAIN SELECT ar, COUNT(*) FROM termekek GROUP BY ar;
-- ugyanez indexelt oszlopon
EXPLAIN SELECT kategoria_id, COUNT(*) FROM termekek GROUP BY kategoria_id;

-- ---------------------------------------------------------------
-- Amikor az index ott van, mégsem használja
-- ---------------------------------------------------------------
-- Ezeket az indexeket a cikk nem mutatja, de a lenti példák feltételezik
ALTER TABLE termekek
  ADD INDEX idx_letrehozva (letrehozva),
  ADD UNIQUE INDEX idx_cikkszam (cikkszam),
  ADD INDEX idx_nev (nev);
ANALYZE TABLE termekek;

-- Függvény az oszlopon
EXPLAIN SELECT * FROM termekek WHERE MONTH(letrehozva) = 3;
EXPLAIN SELECT * FROM termekek WHERE DATE_FORMAT(letrehozva, '%Y-%m') = '2023-03';
EXPLAIN SELECT * FROM termekek
WHERE letrehozva >= '2023-03-01' AND letrehozva < '2023-04-01';

-- 2023 márciusa megszámolva: függvénnyel és tartománnyal
SELECT COUNT(*) FROM termekek WHERE YEAR(letrehozva) = 2023 AND MONTH(letrehozva) = 3;
SELECT COUNT(*) FROM termekek WHERE letrehozva >= '2023-03-01' AND letrehozva < '2023-04-01';

-- Számítás az oszlopon
EXPLAIN SELECT * FROM termekek WHERE letrehozva + INTERVAL 1 DAY > '2025-12-01';

-- MariaDB 11.1+: a DATE() és a YEAR() feltételt maga írja át tartományra
EXPLAIN SELECT * FROM termekek WHERE DATE(letrehozva) = '2023-03-11';

-- LOWER() fölösleges _ci kollációnál
EXPLAIN SELECT * FROM termekek WHERE LOWER(nev) = 'termék 4123';
EXPLAIN SELECT * FROM termekek WHERE nev = 'termék 4123';
SELECT id, nev FROM termekek WHERE nev = 'termék 4123';

-- A YEAR() esete: túl sok sor egyezik
SELECT COUNT(*) AS ev_2023, COUNT(*) / (SELECT COUNT(*) FROM termekek) AS arany
FROM termekek WHERE letrehozva >= '2023-01-01' AND letrehozva < '2024-01-01';
EXPLAIN SELECT * FROM termekek WHERE YEAR(letrehozva) = 2023;
EXPLAIN SELECT * FROM termekek WHERE YEAR(letrehozva) = 2019;

-- LIKE százalékjellel az elején
EXPLAIN SELECT * FROM termekek WHERE nev LIKE 'Termék 4123%';
EXPLAIN SELECT * FROM termekek WHERE nev LIKE '%4123';
SELECT COUNT(*) FROM termekek WHERE nev LIKE 'Termék 4123%';
SELECT * FROM termekek WHERE nev LIKE '%4123';

-- Rejtett típuskonverzió (szöveges oszlop, szám érték)
EXPLAIN SELECT * FROM termekek WHERE cikkszam = '412345';
EXPLAIN SELECT * FROM termekek WHERE cikkszam = 412345;
SHOW WARNINGS;
SELECT * FROM termekek WHERE cikkszam = '412345';
SELECT * FROM termekek WHERE cikkszam = 412345;
-- Fordítva nincs gond: szám oszlop, szöveges érték
EXPLAIN SELECT * FROM termekek WHERE id = '5';

-- Összetett index: a bal oldali előtag
EXPLAIN SELECT * FROM termekek WHERE kategoria_id = 42 AND ar > 40000;
-- key_len: 4 = csak a kategoria_id, 8 = a kategoria_id és az ar is
EXPLAIN SELECT * FROM termekek WHERE kategoria_id = 42 AND ar = 40000;
EXPLAIN SELECT * FROM termekek WHERE kategoria_id > 198 AND ar = 40000;
EXPLAIN SELECT * FROM termekek WHERE ar > 49000;
EXPLAIN SELECT kategoria_id, ar FROM termekek WHERE ar = 49979;

-- ---------------------------------------------------------------
-- A becslés és a valóság: ANALYZE
-- ---------------------------------------------------------------
-- MySQL 8.0.18+ szintaxis, MariaDB 11.4-ben szintaktikai hiba (ezért kell a --force)
EXPLAIN ANALYZE SELECT * FROM termekek WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10;

ANALYZE SELECT * FROM termekek WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10;
ANALYZE SELECT * FROM termekek WHERE cikkszam = 412345;
ANALYZE FORMAT=JSON SELECT * FROM termekek WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10;

-- Takarítás: DROP DATABASE blog_peldak_sql;
