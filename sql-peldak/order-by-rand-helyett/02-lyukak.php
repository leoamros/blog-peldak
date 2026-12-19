<?php

/**
 * ORDER BY RAND() helyett – a MIN/MAX-os módszer torzítása lyukas táblán.
 *
 * Előtte futtasd az 01-tabla-es-lekerdezesek.sql-t.
 * Futtatás: php 02-lyukak.php
 *
 * Törli a 100 001 és 300 000 közötti id-ket, aztán tízezerszer sorsol
 * a cikk két lépésével (MIN/MAX, majd id >= véletlen), végül ugyanennyiszer
 * az `=`-es, újrasorsolós változattal.
 */

$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=blog_peldak_sql;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
]);

$deleted = $pdo->exec('DELETE FROM termekek WHERE id BETWEEN 100001 AND 300000');
echo "Törölve: {$deleted} sor\n\n";

const RUNS = 10000;

// A cikk Laravel-példája PDO-val: a véletlen szám PHP-ban készül, nem a WHERE-ben.
$range = $pdo->query('SELECT MIN(id) AS min_id, MAX(id) AS max_id FROM termekek')->fetch();
$pick = $pdo->prepare('SELECT id, nev FROM termekek WHERE id >= ? ORDER BY id LIMIT 1');

$hits = [];
$start = microtime(true);
for ($i = 0; $i < RUNS; $i++) {
    $pick->execute([random_int($range->min_id, $range->max_id)]);
    $id = $pick->fetch()->id;
    $hits[$id] = ($hits[$id] ?? 0) + 1;
}
$ms = (microtime(true) - $start) * 1000 / RUNS;
arsort($hits);
$top = array_slice($hits, 0, 3, true);
$second = array_values($hits)[1];

echo "id >= véletlen (" . number_format($ms, 2) . " ms/sorsolás)\n";
foreach ($top as $id => $count) {
    echo "  id {$id}: {$count}x\n";
}
printf("  a leggyakoribb sor a találatok %.1f%%-a, a második legfeljebb %dx jött ki\n\n", reset($top) / RUNS * 100, $second);

// Torzítás nélküli változat: = és újrasorsolás, ha az id hiányzik.
$exact = $pdo->prepare('SELECT id, nev FROM termekek WHERE id = ?');
$hits = [];
$tries = 0;
for ($i = 0; $i < RUNS; $i++) {
    do {
        $tries++;
        $exact->execute([random_int($range->min_id, $range->max_id)]);
        $row = $exact->fetch();
    } while ($row === false);
    $hits[$row->id] = ($hits[$row->id] ?? 0) + 1;
}
arsort($hits);
printf("id = véletlen, újrasorsolással: átlag %.2f kör/sorsolás, a leggyakoribb sor %dx jött ki\n", $tries / RUNS, reset($hits));
