<?php

/**
 * Lassú lekérdezés? – rejtett típuskonverzió PHP-ból, paraméterkötéssel.
 *
 * Előtte: 01-indexek-es-explain.sql. Futtatás: php 02-parameterkotes.php
 *
 * A cikk Laravel-próbája (DB::select('EXPLAIN ...', [412345])) PDO-val. A Laravel
 * natív prepared statementet használ (ATTR_EMULATE_PREPARES = false), ezt is,
 * és az emulált módot (a sima PDO alapértéke) is kipróbálja.
 *
 * Fontos: a Laravel az int értéket PDO::PARAM_INT típussal köti (Connection::bindValues()).
 * A sima $stmt->execute([412345]) viszont mindent szövegként köt, azzal nincs gond,
 * ezért itt bindValue() kell, ahogy a Laravel csinálja.
 */

foreach ([false => 'natív prepare (Laravel)', true => 'emulált prepare (PDO alapértéke)'] as $emulate => $label) {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=blog_peldak_sql;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        PDO::ATTR_EMULATE_PREPARES => (bool) $emulate,
    ]);

    echo "{$label}:\n";
    foreach ([412345, '412345'] as $value) {
        $explain = $pdo->prepare('EXPLAIN SELECT * FROM termekek WHERE cikkszam = ?');
        $explain->bindValue(1, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        $explain->execute();
        $plan = $explain->fetch();
        printf("  %-10s type: %-5s key: %s\n", var_export($value, true), $plan->type, $plan->key ?? 'NULL');
    }

    $plain = $pdo->prepare('EXPLAIN SELECT * FROM termekek WHERE cikkszam = ?');
    $plain->execute([412345]);
    printf("  execute([412345]) bindValue nélkül: type: %s\n", $plain->fetch()->type);
}
