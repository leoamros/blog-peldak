# Indexek és EXPLAIN

A cikk: [Lassú lekérdezés? Indexek és EXPLAIN MySQL-ben, MariaDB-ben](https://dev.leoamros.com/indexek-es-explain-lassu-lekerdezes)

Egy 300 ezer soros `termekek` táblán végigmegy a cikk lekérdezésein: mit jelent a `type`, a `key`, a `rows` és az `Extra`, mit ad egy sima és egy összetett index, mikor nem használja a szerver az indexet (függvény az oszlopon, `LIKE '%...'`, szöveges oszlop számmal), és mit mutat az `ANALYZE`.

## Futtatás

```bash
mariadb -uroot -t -vvv --force < 01-indexek-es-explain.sql   # MySQL: mysql -uroot -t -vvv --force < ...
php 02-parameterkotes.php
mariadb -uroot -e "DROP DATABASE blog_peldak_sql"
```

A `--force` azért kell, mert az `EXPLAIN ANALYZE` MariaDB-n szintaktikai hibát ad (ezt mutatja a cikk), és nélküle ott megállna a szkript. A tábla ugyanaz, mint az [ORDER BY RAND() példában](../order-by-rand-helyett/) a törlés után: 500 ezer sorból a 100 001–300 000 id-k törölve. Ezért ad a `LIKE 'Termék 4123%'` 111 sort (4123, 41230–41239 és 412300–412399). A feltöltés nálam kb. 40 mp.

| Fájl | Mit csinál |
| --- | --- |
| `01-indexek-es-explain.sql` | Tábla, indexek, a cikk összes `EXPLAIN`-je és `ANALYZE`-ja sorban |
| `02-parameterkotes.php` | A rejtett típuskonverzió PDO-paraméterkötéssel, ahogy a Laravel köt |

## Amit nálam mutatott (MariaDB 11.4.3)

A 42-es kategóriában 1475 termék volt.

```text
-- WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10
type  key            rows    Extra
ALL   NULL           299655  Using where; Using filesort      -- index nélkül, 0,36–0,49 mp
ref   idx_kategoria  1475    Using where; Using filesort      -- 9–65 ms
ref   idx_kat_ar     1475    Using where                      -- 1–2 ms

-- SELECT id, ar ... WHERE kategoria_id = 42
ref   idx_kat_ar     1475    Using index

-- GROUP BY ar   (az idx_kat_ar ekkor már megvan!)
index idx_kat_ar     299655  Using index; Using temporary; Using filesort
-- GROUP BY kategoria_id
index idx_kategoria  299655  Using index

-- MONTH(letrehozva) = 3, DATE_FORMAT(...) = '2023-03', letrehozva + INTERVAL 1 DAY > ...
ALL   NULL           299167  Using where
-- letrehozva >= '2023-03-01' AND letrehozva < '2023-04-01'
range idx_letrehozva 4573    Using index condition
-- DATE(letrehozva) = '2023-03-11'
range idx_letrehozva 162     Using index condition
-- YEAR(letrehozva) = 2023   (54 766 sor, a tábla 18%-a; possible_keys: idx_letrehozva)
ALL   NULL           299167  Using where
-- YEAR(letrehozva) = 2019
range idx_letrehozva 1       Using index condition

-- LOWER(nev) = 'termék 4123'
ALL   NULL           299167  Using where
-- nev = 'termék 4123'   (megtalálja a 'Termék 4123'-at)
ref   idx_nev        1       Using index condition
-- nev LIKE 'Termék 4123%'
range idx_nev        111     Using index condition
-- nev LIKE '%4123'
ALL   NULL           299167  Using where                      -- 0,6–1,3 mp

-- cikkszam = '412345'
const idx_cikkszam   1                                        -- 22–36 ms
-- cikkszam = 412345   (possible_keys: idx_cikkszam)
ALL   NULL           299167  Using where                      -- 0,45–1,08 mp
-- id = '5'
const PRIMARY        1

-- kategoria_id = 42 AND ar > 40000
range idx_kat_ar     283     Using index condition
-- ar > 49000
ALL   NULL           299167  Using where
-- SELECT kategoria_id, ar ... WHERE ar = 49979
index idx_kat_ar     299167  Using where; Using index
```

A `cikkszam = 412345` után a `SHOW WARNINGS` meg is mondja az okát:

```text
Note 1105  Cannot use key `idx_cikkszam` part[0] for lookup: `blog_peldak_sql`.`termekek`.`cikkszam`
           of type `varchar` = "412345" of type `int`
```

`EXPLAIN ANALYZE SELECT ...`: `ERROR 1064 (42000) ... near 'ANALYZE SELECT ...'`. Az `ANALYZE` működik:

```text
-- ANALYZE ... WHERE kategoria_id = 42 ORDER BY ar DESC LIMIT 10
type  key         rows  r_rows     filtered  r_filtered  Extra
ref   idx_kat_ar  1475  10.00      100.00    100.00      Using where
-- ANALYZE ... WHERE cikkszam = 412345
ALL   NULL        299167 300000.00 100.00    0.00        Using where
```

A `02-parameterkotes.php` kimenete:

```text
natív prepare (Laravel):
  412345     type: ALL   key: NULL
  '412345'   type: const key: idx_cikkszam
  execute([412345]) bindValue nélkül: type: const
emulált prepare (PDO alapértéke):
  412345     type: ALL   key: NULL
  '412345'   type: const key: idx_cikkszam
  execute([412345]) bindValue nélkül: type: const
```

## Eltérések a cikktől

- **`GROUP BY ar`:** a cikk `ALL`, `key: NULL`, `Using temporary; Using filesort` kimenetet mutat, nálam `index`, `idx_kat_ar`, `Using index; Using temporary; Using filesort` lett. A cikk sorrendjében ekkor már megvan az `idx_kat_ar (kategoria_id, ar)`, és mivel az `ar` benne van, a szerver a kisebb indexet olvassa végig a tábla helyett. A csoportosításhoz ettől még ideiglenes tábla kell, mert az árak az indexben kategóriánként szétszórva állnak. A cikk kimenete csak `idx_kat_ar` nélkül jön ki.
- A cikk nem mutatja az `idx_letrehozva`, az egyedi `idx_cikkszam` és az `idx_nev` létrehozását, csak hivatkozik rájuk. A szkript ezeket a „mégsem használja” rész előtt hozza létre.
- Plain PDO-nál a `$stmt->execute([412345])` minden értéket szövegként köt, azzal nincs típuskonverzió (`const`). A Laravel viszont az `int`-et `PDO::PARAM_INT`-tel köti (`Connection::bindValues()`), azzal `ALL` lesz, ahogy a cikk írja.
- A `cikkszam = 412345` `ANALYZE`-jában az `r_rows` nálam pontosan 300 000 (a cikkben 300 001, ott eggyel több sor volt a táblában).
- A számok a véletlen adatok miatt kicsit mások (1475 a 1500 helyett, 4573 a 4825 helyett, 283 a 300 helyett). A futásidők nálam lassabbak, a különbség aránya hasonló: index nélkül 0,36–0,49 mp (a cikkben 115 ms), `LIKE '%4123'` 0,6–1,3 mp (262 ms), `cikkszam = 412345` 0,45–1,08 mp (197 ms). Csak a márciusi számlálásnál kisebb a különbség: `MONTH()`/`YEAR()`-ral 0,10–0,24 mp, tartománnyal 0,05–0,07 mp (a cikkben 39 és 3 ms).
- MySQL-en nem futtattam. Az `ANALYZE SELECT` és az `ANALYZE FORMAT=JSON` MariaDB-s utasítás, a MySQL megfelelője a cikk szerint az `EXPLAIN ANALYZE` (8.0.18+), és a dokumentáció szerint a `WHERE ar = 49979` lekérdezésnél Skip Scan (`Using index for skip scan`) jöhet elő.
