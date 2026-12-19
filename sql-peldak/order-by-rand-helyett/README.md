# ORDER BY RAND() helyett

A cikk: [ORDER BY RAND() helyett: gyors véletlen sor MySQL-ben](https://dev.leoamros.com/order-by-rand-helyett)

Egy 500 ezer soros `termekek` táblán megmutatja, miért olvassa végig az egész táblát az `ORDER BY RAND() LIMIT 1`, és lemér négy gyorsabb módszert: véletlen id a MIN és a MAX között, véletlen `OFFSET`, előre kevert oszlop, plusz a lyukak okozta torzítást.

## Futtatás

Sorban, mert a lépések egymásra épülnek (a `02` törli a tábla 200 ezer sorát, a `03` erre a 300 ezres táblára tesz oszlopot):

```bash
mariadb -uroot -t -vvv < 01-tabla-es-lekerdezesek.sql   # MySQL: mysql -uroot -t -vvv < ...
php 02-lyukak.php
mariadb -uroot -t -vvv < 03-elore-kevert-oszlop.sql
php 04-elore-kevert.php
mariadb -uroot -e "DROP DATABASE blog_peldak_sql"
```

A `-vvv` minden lekérdezés után kiírja a futásidőt. A PHP-szkriptek PDO-val csatlakoznak (`127.0.0.1`, `root`, jelszó nélkül), ha nálad más, a fájl elején írd át. A táblafeltöltés nálam 20 másodperc.

| Fájl | Mit csinál |
| --- | --- |
| `01-tabla-es-lekerdezesek.sql` | Tábla 500 ezer sorral, `ORDER BY RAND()`, MIN/MAX, a `WHERE RAND()` csapda, `OFFSET`, AUTO_INCREMENT-lyuk |
| `02-lyukak.php` | Törli a 100 001–300 000 id-ket, tízezerszer sorsol `>=`-vel, aztán `=`-vel és újrasorsolással |
| `03-elore-kevert-oszlop.sql` | `veletlen` oszlop `DEFAULT (RAND())`-dal, `UPDATE`, a rések egyenetlensége |
| `04-elore-kevert.php` | A cikk Laravel-lekérdezése PDO-val, körbefordulással és önellenőrzéssel |

## Amit nálam mutatott (MariaDB 11.4.3)

```text
EXPLAIN SELECT id, nev FROM termekek ORDER BY RAND() LIMIT 1;
type  key   rows    Extra
ALL   NULL  498168  Using temporary; Using filesort
```

- Futásidő: 1,96 / 1,37 / 0,94 mp (három futás).
- `ANALYZE FORMAT=JSON`: `"r_used_priority_queue": true`, a filesort 107 ms, az egész 834 ms.
- `Handler_read_rnd_next` egy futás után: 1 040 090.
- `MIN(id), MAX(id)`: `Select tables optimized away`. A `WHERE id >= @r ORDER BY id LIMIT 1`: `type: range`, `key: PRIMARY`, `Handler_read_key` = 1, 1 ms.
- `RAND()` a `WHERE`-ben: `type: index`, a három futás eredménye 918, 1744, 441 (mind a tábla elejéről).
- `COUNT(*)`: 0,19–0,21 mp. `OFFSET 499000`: `Handler_read_next` = 499 000, 0,30 mp.
- Új sor az `INSERT ... SELECT` után: id 524 281.
- Lyukas tábla, 10 000 sorsolás `>=`-vel: a 300 001-es sor 3997-szer jött ki (40%), a többi legfeljebb 3-szor. `=`-vel és újrasorsolással átlag 1,69 kör, a leggyakoribb sor 3-szor.
- Előre kevert oszlop: az `ALTER TABLE` után `COUNT(DISTINCT veletlen)` = 1, az `UPDATE` 300 ezer soron 5,8 mp, utána 297 160 különböző érték. A legnagyobb rés az átlag 14,0-szerese, 2840 sor kapta ugyanazt az értéket, mint a szomszédja. A lekérdezés `type: range`, `key: idx_veletlen`, `Using index condition`, PHP-ból 0,6–0,7 ms.

## Eltérések a cikktől

- A számok a véletlen adatok miatt futásonként kicsit mások (a cikkben 3944 találat, 2649 azonos érték, nálam 3997 és 2840), a lényeg ugyanaz.
- A futásidők nálam lassabbak voltak (`ORDER BY RAND()` 0,9–2 mp a cikk 0,8 mp-e helyett, `OFFSET 499000` 0,3 mp a 0,17 helyett), a `UPDATE` gyorsabb (5,8 mp a 9 helyett). A számlálók (`Handler_*`) pontosan egyeznek.
- A cikk Laravel-kódja helyett PDO-s PHP van itt, hogy Laravel nélkül is fusson. Az `inRandomOrder()` állítást a Laravel 13 forrásában ellenőriztem: a `Builder::inRandomOrder()` az `orderByRaw($this->grammar->compileRandom($seed))`-et hívja, a `MySqlGrammar` `RAND()`-ot ad, a `MariaDbGrammar` ebből öröklődik.
- A táblát számjegytáblák keresztszorzatával töltöm fel, nem a MariaDB `seq_1_to_500000` táblájával, hogy MySQL-en is fusson. MySQL-en viszont nem próbáltam ki: az `ANALYZE FORMAT=JSON` MariaDB-s, MySQL-en `EXPLAIN ANALYZE` a megfelelője.
