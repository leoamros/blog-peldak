# PHP 8.5: a pipe operátor és a többi újdonság

A [PHP 8.5: a pipe operátor és a többi újdonság](https://dev.leoamros.com/php-8-5-pipe-operator-ujdonsagok) cikk példái, futtatható parancssori scriptként. A kód a cikkből jön; ahol futtatni kellett, csak egy `var_dump()` vagy egy `try`/`catch` került mellé, hogy a hibát dobó sor után is folytatódjon a script.

PHP 8.5 kell hozzá (én 8.5.12-n futtattam). PHP 8.4-en egyik sem megy: a legtöbb el sem indul (`Parse error`), a többi nem ismeri az új függvényt vagy osztályt. Lépj be a mappába, és futtasd egyenként:

```bash
cd php-8.5
php 01-pipe-operator.php
```

A kimeneteket a saját gépemről másoltam be. A fájl útvonalát az üzenetekből kivettem, és az üres sorokat is.

## 01 – A pipe operátor

A slug elkészítése `|>` lánccal. A második sor azt ellenőrzi, hogy a pipe nélküli, egymásba ágyazott változat ugyanazt adja.

```bash
php 01-pipe-operator.php
```

```text
string(43) "php-8-5-a-pipe-operator-es-a-tobbi-ujdonsag"
bool(true)
```

## 02 – A pipe korlátai

Jobb oldalon csak egyparaméteres callable állhat, és referenciás paraméter sem megy.

```bash
php 02-pipe-korlatok.php
```

```text
ArgumentCountError: explode() expects at least 2 arguments, 1 given
Error: sort(): Argument #1 ($array) could not be passed by reference
```

## 03 – clone with

Módosított másolat readonly osztályból. Kívülről nem megy, mert a readonly írása `protected(set)`.

```bash
php 03-clone-with.php
```

```text
NULL
string(44) "A mysql_* függvények PHP 7 óta nincsenek."
string(23) "mysqli-mysql-es-php-5-5"
Cannot modify protected(set) readonly property Post::$title from global scope
```

## 04 – array_first() és array_last()

Az első és az utolsó érték, üres tömbnél `null`.

```bash
php 04-array-first-last.php
```

```text
int(2026)
int(2015)
NULL
```

## 05 – #[\NoDiscard]

Figyelmeztetés, ha eldobod a visszatérési értéket; a `(void)` cast elhallgattatja. A `DateTimeImmutable::setTime()` is megkapta.

```bash
php 05-nodiscard.php
```

```text
Warning: The return value of function withPublishDate() should either be used or intentionally ignored by casting it as (void), különben elveszik a módosított dátum in 05-nodiscard.php on line 13
Warning: The return value of method DateTimeImmutable::setTime() should either be used or intentionally ignored by casting it as (void), as DateTimeImmutable::setTime() does not modify the object itself in 05-nodiscard.php on line 18
```

## 06 – URI bővítmény

RFC 3986 és WHATWG URL. Az utolsó két sor a hibás bemenetet mutatja: a konstruktor `InvalidUrlException`-t dob, a `parse()` `null`-t ad.

```bash
php 06-uri-bovitmeny.php
```

```text
string(16) "dev.leoamros.com"
string(22) "/php-8-5-pipe-operator"
string(14) "utm_source=rss"
string(4) "pipe"
https://dev.leoamros.com/php-8-5-pipe-operator
https://dev.leoamros.com/php-8-5
Uri\WhatWg\InvalidUrlException
NULL
```

## 07 – Closure konstans kifejezésben

Statikus closure alapértékként, first-class callable konstansként. A konstanst zárójelben kell meghívni: `(TRIMMER)(...)`, mert a `TRIMMER(...)` függvénynévnek számít.

```bash
php 07-closure-konstans-kifejezesben.php
```

```text
php 8.5
string(7) "trimmer"
```

## 08 – Backtrace a fatal errornál

A cikk csak a kimenetet mutatta, ez a script adja. Szándékosan fatal errorral áll meg, egy másodperc után.

```bash
php 08-backtrace.php
```

```text
Fatal error: Maximum execution time of 1 second exceeded in 08-backtrace.php on line 5
Stack trace:
#0 08-backtrace.php(5): usleep(100000)
#1 08-backtrace.php(6): recurse()
#2 08-backtrace.php(6): recurse()
#3 08-backtrace.php(6): recurse()
#4 08-backtrace.php(6): recurse()
#5 08-backtrace.php(6): recurse()
#6 08-backtrace.php(6): recurse()
#7 08-backtrace.php(6): recurse()
#8 08-backtrace.php(6): recurse()
#9 08-backtrace.php(6): recurse()
#10 08-backtrace.php(8): recurse()
#11 {main}
```

A keretek száma futásonként eltérhet, attól függ, hányszor fér bele az alvás az egy másodpercbe. PHP 8.4-en ugyanez stack trace nélkül, csak az első sor jön.

Windowson a `max_execution_time` a valódi eltelt időt méri. Linuxon és macOS-en csak a script saját futásidejét, a `usleep()` alvását nem, ott ez a script nem áll meg egy másodperc után. Ha ott próbálod, a `usleep(100000);` helyére írj egy üres ciklust, például `for ($i = 0; $i < 10_000_000; $i++);`.
