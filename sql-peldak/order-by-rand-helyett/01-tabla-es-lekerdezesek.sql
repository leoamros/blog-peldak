-- ORDER BY RAND() helyett: gyors véletlen sor MySQL-ben
-- Eldobható adatbázis 500 ezer termékkel, utána a cikk lekérdezései sorban.
-- Futtatás: mariadb -uroot -t -vvv < 01-tabla-es-lekerdezesek.sql
-- A -vvv minden lekérdezés után kiírja a futásidőt.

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

-- Számgenerátor 0-9 számjegyekből: MySQL-en és MariaDB-n is fut
-- (a MariaDB seq_1_to_500000 táblája MySQL-ben nincs meg).
CREATE TABLE szamjegyek (d TINYINT UNSIGNED NOT NULL);
INSERT INTO szamjegyek VALUES (0),(1),(2),(3),(4),(5),(6),(7),(8),(9);

-- Egyetlen INSERT ... SELECT, ahogy a cikkben (ez okozza majd az AUTO_INCREMENT-lyukat).
INSERT INTO termekek (nev, cikkszam, kategoria_id, ar, letrehozva)
SELECT CONCAT('Termék ', n), CAST(400000 + n AS CHAR), 1 + FLOOR(RAND() * 200),
       1 + FLOOR(RAND() * 50000), '2020-07-01' + INTERVAL FLOOR(RAND() * 1990 * 86400) SECOND
FROM (
  SELECT 1 + a.d + 10 * b.d + 100 * c.d + 1000 * e.d + 10000 * f.d + 100000 * g.d AS n
  FROM szamjegyek a, szamjegyek b, szamjegyek c, szamjegyek e, szamjegyek f, szamjegyek g
) szamok
WHERE n <= 500000
ORDER BY n;

ANALYZE TABLE termekek;
SELECT COUNT(*), MIN(id), MAX(id) FROM termekek;

-- ---------------------------------------------------------------
-- Mit csinál az ORDER BY RAND() LIMIT 1?
-- ---------------------------------------------------------------
EXPLAIN SELECT id, nev FROM termekek ORDER BY RAND() LIMIT 1;

SELECT id, nev FROM termekek ORDER BY RAND() LIMIT 1;
SELECT id, nev FROM termekek ORDER BY RAND() LIMIT 1;
SELECT id, nev FROM termekek ORDER BY RAND() LIMIT 1;

-- r_used_priority_queue és a rendezés ideje (r_filesort ... r_total_time_ms)
ANALYZE FORMAT=JSON SELECT id, nev FROM termekek ORDER BY RAND() LIMIT 1;

FLUSH STATUS;
SELECT id, nev FROM termekek ORDER BY RAND() LIMIT 1;
SHOW SESSION STATUS LIKE 'Handler_read_rnd_next';

-- ---------------------------------------------------------------
-- 1. Véletlen id a MIN és a MAX között
-- ---------------------------------------------------------------
EXPLAIN SELECT MIN(id), MAX(id) FROM termekek;
SELECT MIN(id), MAX(id) INTO @min, @max FROM termekek;
SET @r = FLOOR(@min + RAND() * (@max - @min + 1));
EXPLAIN SELECT id, nev FROM termekek WHERE id >= @r ORDER BY id LIMIT 1;
FLUSH STATUS;
SELECT id, nev FROM termekek WHERE id >= @r ORDER BY id LIMIT 1;
SHOW SESSION STATUS LIKE 'Handler_read_key';

-- A csapda: RAND() a WHERE-ben, soronként újra kiértékelve
EXPLAIN SELECT id, nev FROM termekek
WHERE id >= FLOOR(@min + RAND() * (@max - @min + 1))
ORDER BY id LIMIT 1;
SELECT id, nev FROM termekek WHERE id >= FLOOR(@min + RAND() * (@max - @min + 1)) ORDER BY id LIMIT 1;
SELECT id, nev FROM termekek WHERE id >= FLOOR(@min + RAND() * (@max - @min + 1)) ORDER BY id LIMIT 1;
SELECT id, nev FROM termekek WHERE id >= FLOOR(@min + RAND() * (@max - @min + 1)) ORDER BY id LIMIT 1;

-- ---------------------------------------------------------------
-- 2. Véletlen OFFSET a COUNT alapján (még a teljes, 500 ezres táblán)
-- ---------------------------------------------------------------
SELECT COUNT(*) INTO @n FROM termekek;
SELECT COUNT(*) FROM termekek;
SET @off = FLOOR(RAND() * @n);
PREPARE s FROM 'SELECT id, nev FROM termekek ORDER BY id LIMIT 1 OFFSET ?';
EXECUTE s USING @off;

-- A legrosszabb eset: OFFSET 499000
SET @off = 499000;
FLUSH STATUS;
EXECUTE s USING @off;
SHOW SESSION STATUS LIKE 'Handler_read_next';
DEALLOCATE PREPARE s;

-- ---------------------------------------------------------------
-- AUTO_INCREMENT-lyuk az INSERT ... SELECT után
-- ---------------------------------------------------------------
INSERT INTO termekek (nev, cikkszam, kategoria_id, ar, letrehozva)
VALUES ('Új termék', '999999', 1, 1000, NOW());
SELECT LAST_INSERT_ID() AS uj_id;
DELETE FROM termekek WHERE id = LAST_INSERT_ID();

-- Tovább: php 02-lyukak.php (törli a 100 001-300 000 id-ket, és 10 000-szer sorsol)
