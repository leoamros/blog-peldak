<?php

/**
 * ORDER BY RAND() helyett – az előre kevert oszlop lekérdezése PHP-ból.
 *
 * Előtte: 03-elore-kevert-oszlop.sql. Futtatás: php 04-elore-kevert.php
 * A cikk Laravel-kódja PDO-val, körbefordulással.
 */

$pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=blog_peldak_sql;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
]);

$next = $pdo->prepare('SELECT id, nev, veletlen FROM termekek WHERE veletlen >= ? ORDER BY veletlen LIMIT 1');
$first = $pdo->prepare('SELECT id, nev, veletlen FROM termekek ORDER BY veletlen LIMIT 1');

function pick(PDOStatement $next, PDOStatement $first, float $r): object
{
    $next->execute([$r]);
    $termek = $next->fetch();
    if ($termek === false) {
        // Körbefordulás: a sorsolt szám nagyobb a legnagyobb tárolt értéknél.
        $first->execute();
        $termek = $first->fetch();
    }

    return $termek;
}

$start = microtime(true);
$termek = pick($next, $first, mt_rand() / mt_getrandmax());
printf("Véletlen termék: %d (%s), %.2f ms\n", $termek->id, $termek->nev, (microtime(true) - $start) * 1000);

// Önellenőrzés: 1.0 fölött nincs találat, ilyenkor a legkisebb értékű sor jön.
$min = $pdo->query('SELECT MIN(veletlen) FROM termekek')->fetchColumn();
if (pick($next, $first, 1.0)->veletlen != $min) {
    exit("HIBA: a körbefordulás nem a legkisebb értékű sort adta\n");
}
echo "Körbefordulás 1.0-nál: OK\n";
