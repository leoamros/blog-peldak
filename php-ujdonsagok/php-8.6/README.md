# PHP 8.6: részleges alkalmazás, clamp() és ami eltörhet

A [PHP 8.6: részleges alkalmazás, clamp() és ami eltörhet](https://dev.leoamros.com/php-8-6-ujdonsagok) cikk példái, futtatható parancssori scriptként. A kód a cikkből jön; ahol futtatni kellett, csak egy `var_dump()` vagy egy `try`/`catch` került mellé, hogy a hibát dobó sor után is folytatódjon a script.

PHP 8.6 kell hozzá (én 8.6.0-n futtattam). Lépj be a mappába, és futtasd egyenként:

```bash
cd php-8.6
php 01-pfa-pipe.php
```

A kimeneteket a saját gépemről másoltam be. A fájl útvonalát az üzenetekből kivettem, és az üres sorokat is. Ahol a 8.5 másképp viselkedik, ott a PHP 8.5.12 kimenete is ott van. Az 1–12. script 8.5-ön el sem indul, vagy nem ismeri az új függvényt, osztályt.

## 01 – Részleges alkalmazás a pipe-ban

A 8.5-ös slug-példa `?` helyőrzővel, arrow functionök nélkül. PHP 8.5-ön: `Parse error: syntax error, unexpected token "?"`.

```bash
php 01-pfa-pipe.php
```

```text
string(58) "php-8-6-reszleges-fuggvenyalkalmazas-clamp-es-ami-eltorhet"
```

## 02 – Callbacknek, változó számú és névvel megadott paraméterrel

Az `array_filter()` callbackje részleges alkalmazással, a `...` az összes maradék paraméter helyén, a `?` névvel megadott paraméter mellett.

```bash
php 02-pfa-callback.php
```

```text
array(3) {
  [2]=>
  string(3) "8.6"
  [3]=>
  string(3) "8.7"
  [4]=>
  string(3) "9.0"
}
<div class="post">
<div class="card" id="x">
<section class="card">
```

## 03 – A kiértékelés sorrendje

A részleges alkalmazás a megadott paramétereket a closure létrehozásakor számolja ki, az arrow function csak a hívásakor. Az első sor a `$partial` létrehozásakor jön.

```bash
php 03-pfa-kiertekelesi-sorrend.php
```

```text
publishDate() lefutott
--- hívás előtt ---
publishDate() lefutott
php-8-6: 2026-11-28
php-8-6: 2026-11-28
```

## 04 – A korlátok

A kötelező paramétereket le kell fedni, és referenciás paraméter sem megy.

```bash
php 04-pfa-korlatok.php
```

```text
ArgumentCountError: Partial application of explode() expects at least 2 arguments, 1 given
Error: sort(): Argument #1 ($array) could not be passed by reference
```

## 05 – clamp()

Érték két határ közé. Felcserélt határra és `NAN`-ra `ValueError` jön; a `NAN`-os sor a cikk állítását ellenőrzi.

```bash
php 05-clamp.php
```

```text
int(1)
int(100)
string(1) "f"
int(3)
ValueError: clamp(): Argument #2 ($min) must be smaller than or equal to argument #3 ($max)
ValueError: clamp(): Argument #2 ($min) must not be NAN
```

## 06 – SortDirection enum

Beépített, nem backed enum.

```bash
php 06-sortdirection.php
```

```text
enum(SortDirection::Descending)
bool(false)
```

## 07 – readonly tulajdonság alapértékkel

Readonly osztályban alapérték, interfész tulajdonságával. A második rész azt mutatja, hogy az alapérték után a konstruktor már nem írhatja felül.

```bash
php 07-readonly-alapertek.php
```

```text
string(20) "application/atom+xml"
Error: Cannot modify readonly property RssFeed::$mimeType
```

PHP 8.5.12-n:

```text
Fatal error: Readonly property AtomFeed::$mimeType cannot have default value in 07-readonly-alapertek.php on line 10
Stack trace:
#0 {main}
```

## 08 – Time\Duration

Eltelt idő másodpercben és nanoszekundumban. Az utolsó két sor a cikk két állítását ellenőrzi: a `PT1M30S` 90 másodperc, és a `clamp()` is megy vele.

```bash
php 08-duration.php
```

```text
int(1)
int(500000000)
int(1)
int(800000000)
bool(true)
Time\TimeException: The ISO 8601 duration string may only contain the time (T) aspect
int(90)
int(2)
```

## 09 – Stream-hibák kivételként

A stream contextben `StreamErrorMode::Exception`, így a hiányzó fájl `StreamException`-t dob.

```bash
php 09-stream-hibak.php
```

```text
enum(StreamErrorCode::OpenFailed)
string(9) "plainfile"
Failed to open stream: No such file or directory
```

## 10 – Paraméter DocCommentje

A `ReflectionParameter::getDocComment()` új.

```bash
php 10-parameter-doccomment.php
```

```text
string(54) "/** A cikk slugja, ékezet nélkül, kötőjelekkel */"
```

## 11 – isReadable() és isWritable()

Melyik tulajdonság olvasható, írható egy adott scope-ból. Az utolsó sor: `Post::class` scope-pal a `$slug` már írható.

```bash
php 11-isreadable-iswritable.php
```

```text
slug     olvasható: igen írható: nem
title    olvasható: nem  írható: nem
excerpt  olvasható: igen írható: nem
bool(true)
```

## 12 – Polling API

A háttérmegoldás rendszerenként más: Windowson WSAPoll, Linuxon epoll, BSD-n és macOS-en kqueue.

```bash
php 12-polling-api.php
```

```text
enum(Io\Poll\Backend::WSAPoll)
```

## 13 – Ami elavult

A `return` a `finally` blokkban és az `is_double()`.

```bash
php 13-elavult.php
```

```text
Deprecated: Returning from a finally block is deprecated in 13-elavult.php on line 8
string(7) "finally"
Deprecated: Function is_double() is deprecated since 8.6, use is_float() instead in 13-elavult.php on line 13
bool(true)
```

PHP 8.5.12-n ugyanez üzenet nélkül fut:

```text
string(7) "finally"
bool(true)
```

## 14 – Szigorúbb session alapértékek

A `-n` kapcsolóval php.ini nélkül fut, így a beépített alapértékek látszanak. A saját `php.ini`-d felülírhatja őket.

```bash
php -n 14-session-alapertekek.php
```

```text
session.use_strict_mode = '1'
session.cookie_httponly = '1'
session.cookie_samesite = 'Lax'
```

PHP 8.5.12-n (`php -n`):

```text
session.use_strict_mode = '0'
session.cookie_httponly = '0'
session.cookie_samesite = ''
```

## 15 – A trim() a `\f` karaktert is levágja

A szöveg két szélén egy-egy lapdobás (`\f`) van.

```bash
php 15-trim-form-feed.php
```

```text
string(15) "Cím a PDF-ből"
```

PHP 8.5.12-n (a két `\f` megmarad, csak nem látszik):

```text
string(17) "Cím a PDF-ből"
```

## 16 – ValueError a csendes csonkítás helyett

Mindhárom hívás külön `try`-ban van, mert 8.6-on mindegyik kivételt dob.

```bash
php 16-valueerror.php
```

```text
ValueError: array_filter(): Argument #3 ($mode) must be one of ARRAY_FILTER_USE_VALUE, ARRAY_FILTER_USE_KEY, or ARRAY_FILTER_USE_BOTH
ValueError: getenv(): Argument #1 ($name) must not contain any null bytes
ValueError: file_exists(): Argument #1 ($filename) must not contain any null bytes
```

PHP 8.5.12-n:

```text
array(2) {
  [0]=>
  int(1)
  [2]=>
  int(2)
}
bool(false)
bool(false)
```
