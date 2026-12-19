# Cikkvázlat: AI-cikkíró WordPress-bővítmény

Egy kicsi WordPress-bővítmény: az *Eszközök → Cikkvázlat AI-jal* oldalon megadsz egy témát, a bővítmény a WordPress 7.0-s AI Clientjével cikkvázlatot írat, és **mindig piszkozatként** menti. Közzé soha nem tesz semmit.

Ez a második cikk szerinti, Composerrel, névterekkel és Brain Monkey-tesztekkel felépített változat.

A két cikk, amihez a kód tartozik:

- [AI-cikkíró bővítmény WordPressbe: a 7.0-s AI Client](https://dev.leoamros.com/ai-cikkiro-bovitmeny-wordpress-ai-client) (2026. december 23.)
- [WordPress-bővítmény modern PHP-val: Composer és tesztek](https://dev.leoamros.com/wordpress-bovitmeny-composer-nevterek-tesztek) (2027. január 4.)

## Mi kell hozzá?

- WordPress 7.0 vagy újabb
- PHP 8.2 vagy újabb
- Composer
- egy beállított AI-szolgáltató a *Beállítások → Connectors* oldalon (például az Anthropic, a Google vagy az OpenAI bővítménye). Nélküle a bővítmény oldala csak annyit ír, hogy nincs beállított szolgáltató.

API-kulcs nem kell a bővítménybe: a kulcsot a WordPress kezeli a Connectors oldalon.

## Telepítés

Másold a mappát a `wp-content/plugins/cikkvazlat` helyre, és telepítsd a függőségeket:

```bash
cd wp-content/plugins/cikkvazlat
composer install --no-dev --optimize-autoloader
```

Utána kapcsold be a *Bővítmények* oldalon. Ha a `vendor` mappa hiányzik, az admin felületen egy figyelmeztetés szól, az oldal nem omlik össze.

## Tesztek

A tesztek WordPress nélkül futnak, a Brain Monkey helyettesíti a WordPress függvényeit:

```bash
composer install
composer test
```

## Felépítés

```text
cikkvazlat.php            a fő fájl: fejléc, autoload, indítás
src/Plugin.php            a hookok regisztrálása
src/Admin/DraftPage.php   az admin oldal és az űrlap feldolgozása
src/Drafts/DraftWriter.php  az AI-hívás és a piszkozat mentése
tests/                    PHPUnit + Brain Monkey
```
