# PHP 8.4: property hookok és aszimmetrikus láthatóság

A [PHP 8.4: property hookok és aszimmetrikus láthatóság](https://dev.leoamros.com/php-8-4-property-hookok-aszimmetrikus-lathatosag) cikk példái, futtatható parancssori scriptként. A kód a cikkből jön; ahol futtatni kellett, csak egy `echo`/`var_dump()` vagy egy `try`/`catch` került mellé, hogy a hibát dobó sor után is folytatódjon a script.

PHP 8.4 kell hozzá (én 8.4.27-en futtattam). Lépj be a mappába, és futtasd egyenként:

```bash
cd php-8.4
php 01-property-hookok.php
```

A kimeneteket a saját gépemről másoltam be. A fájl útvonalát az üzenetekből kivettem, és az üres sorokat is.

## 01 – Property hookok

A `set` hook ellenőrzi a slugot, a `get` hook kiszámolja az URL-t, a konstruktorban a `$title` hookja levágja a szóközöket. A virtuális `$url`-t nem lehet írni, és a `var_dump()` sem mutatja (a dumpban csak a `slug` és a `title` látszik).

```bash
php 01-property-hookok.php
```

```text
string(20) "PHP 8.4 újdonságok"
string(8) "/php-8-4"
Hibás slug: Ékezetes Cím
Property Article::$url is read-only
object(Article)#3 (2) {
  ["slug"]=>
  string(7) "php-8-4"
  ["title"]=>
  string(20) "PHP 8.4 újdonságok"
}
```

## 02 – Hook az interfészben

Az interfész tulajdonságot ír elő: a `Page` kiszámolja az URL-t, a `Link` eltárolja, a hívó oldalon mindkettő `$item->url`.

```bash
php 02-hook-az-interfeszben.php
```

```text
https://dev.leoamros.com/php-8-4
https://www.php.net/releases/8.4/en.php
```

## 03 – Aszimmetrikus láthatóság

Kívülről olvasható, de csak az osztály írhatja: a `private(set)`. A tömbhöz hozzáfűzés is írásnak számít.

```bash
php 03-aszimmetrikus-lathatosag.php
```

```text
2
Cannot modify private(set) property Counter::$views from global scope
Cannot indirectly modify private(set) property Counter::$tags from global scope
```

## 04 – A readonly mostantól protected(set)

A leszármazott osztály is inicializálhatja a szülő readonly tulajdonságát.

```bash
php 04-readonly-protected-set.php
```

```text
string(9) "piszkozat"
```

PHP 8.3-on ugyanez:

```text
Cannot initialize readonly property Post::$slug from scope DraftPost
```

## 05 – Hook readonly osztályban (szándékosan hibás)

Ez a script nem fut le, és nem is tud: fordítási hiba, `try`/`catch` nem fogja el. Azt mutatja, hogy readonly tulajdonságon nem lehet hook.

```bash
php 05-readonly-hook-hiba.php
```

```text
Fatal error: Hooked properties cannot be readonly in 05-readonly-hook-hiba.php on line 10
```

## 06 – readonly helyett private(set), hookkal

A `readonly` levétele után a tulajdonságok `private(set)`-et kapnak, a `$lastModified` virtuális tulajdonság. A script a két `Post` példányon mutatja, hogy a `$modified` hiányában a `$date` jön.

```bash
php 06-private-set-post.php
```

```text
2026-11-06
2026-12-19
Cannot modify private(set) property Post::$slug from global scope
```

## 07 – new zárójel nélkül

A cikk nem mutatja a `Slugger` osztályt, itt egy egyszerű változat van hozzá.

```bash
php 07-new-zarojel-nelkul.php
```

```text
property-hooks
```

## 08 – array_find() és társai

A négy új tömbfüggvény; a cikk megjegyzésben írta az eredményt, itt `var_dump()` mutatja.

```bash
php 08-array-find.php
```

```text
string(14) "a-this-valtozo"
int(2)
bool(false)
bool(true)
NULL
```

## 09 – #[\Deprecated] a saját kódra

A futásidő is szól, ha elavultnak jelölt metódust hívsz.

```bash
php 09-deprecated-attributum.php
```

```text
Deprecated: Method Registry::getInstance() is deprecated since 2026-11, használd a service containert in 09-deprecated-attributum.php on line 12
```

## 10 – Lazy objectek

A `render()` nem olvas tulajdonságot, ezért nem indítja el az inicializálást; a konstruktor csak a `$languages` elérésekor fut le. A cikk nem mutatja a `MarkdownRenderer` osztályt, itt egy egyszerű változat van hozzá.

```bash
php 10-lazy-objects.php
```

```text
Létrejött a ghost
<p>szia</p>
[a konstruktor most fut le]
3 nyelv
```

## Ami kimaradt

- A cikk eleji régi getter/setter osztály: csak összehasonlításnak van ott, nincs mit futtatni rajta.
- A blog saját `Post` osztálya `CarbonImmutable`-lel: Carbon nélkül nem fut, a lényege a 06-os scriptben van.
