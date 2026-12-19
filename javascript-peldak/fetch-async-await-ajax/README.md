# AJAX 2026-ban: fetch() és CSRF

Az „AJAX 2026-ban: fetch(), async/await és Laravel CSRF” (2027. január 22.) cikk példái: a `fetch()` alapjai, a 404 és az 500 csapdája és a `valasz.ok`, JSON küldése, időkorlát `AbortSignal.timeout()`-tal, megszakítás `AbortController`-rel egy keresőben, és egy CSRF-tokennel védett végpont 422-es és 419-es válasszal.

## Futtatás

PHP 8.0 vagy újabb kell (Laravel nem). Ebben a mappában:

```bash
php -S 127.0.0.1:8000 server.php
```

aztán nyisd meg a `http://127.0.0.1:8000/` címet. Az oldalt a `server.php` szolgálja ki, ezért ne `python -m http.server`-rel nyisd meg: akkor nem lesz token és végpont.

A `server.php` egyetlen fájl, ami ezt tudja:

| Útvonal | Mit csinál |
| --- | --- |
| `GET /` | az `index.html`, a `{{ csrf_token() }}` helyén a session tokenjével |
| `GET /api/termekek` | JSON-lista, vagy az oldal választója szerint 404-es vagy 500-as HTML hibaoldal |
| `POST /api/kosar` | visszaküldi a kapott JSON-t |
| `GET /api/jelentes` | 6 másodpercig vár (a példa 5 másodperc után feladja) |
| `GET /kereses?q=` | 300 ms várakozás után a találatok |
| `POST /hirlevel` | CSRF-ellenőrzés (419), e-mail-ellenőrzés (422 JSON-ban, vagy átirányítás, ha a kérés nem kér JSON-t), siker: 201 |

## A CSRF itt és Laravelben

Itt a token egy sima PHP-session értéke: a szerver beírja az oldal `<meta name="csrf-token">` tagjébe, a JavaScript `X-CSRF-TOKEN` fejlécben küldi vissza, a szerver pedig összeveti a sessionben tárolttal. Ha nem egyezik, 419-et ad. A „Munkamenet lejárata” gomb új tokent generál a szerveren, így a következő küldés 419-et kap, ahogy egy órákig nyitva hagyott lapnál.

Laravelben ugyanez a kliensoldal: a layoutba `<meta name="csrf-token" content="{{ csrf_token() }}">` kerül, a `fetch()` `X-CSRF-TOKEN` fejlécben küldi, ahogy a cikk mutatja. A szerveroldalt a Laravel 13 `PreventRequestForgery` middleware-je intézi (HTTPS-en a `Sec-Fetch-Site` fejléc alapján token nélkül is átengedheti az azonos originről jövő kérést), a 422-es választ pedig a validáció adja, saját kód nélkül.

## Eltérések a cikktől

- A cikk Laravel-útvonala (`Route::post('/hirlevel', ...)`) helyett a `server.php` válaszol, ugyanazzal a válaszformával.
- A cikk kódja gombokhoz és űrlapokhoz van kötve, és egy kis segédfüggvény (`const console = naplo(...)`) az oldalra is kiírja a kimenetét. A keresőben a „találatok kiírása” komment alá és a megszakított kérésekhez egy-egy kiíró sort tettem, hogy lásd, mi történik.
- A 404-es és az 500-as választ a cikk a Playwrighttal szimulálta, itt az oldal választója kéri a szervertől (süti).
- Az „Ugyanez Accept fejléc nélkül” gomb a cikk „Miért kell az Accept fejléc?” részét mutatja meg: hibás e-maillel a szerver átirányít, a `fetch()` követi, a válasz 200-as HTML lesz, és a `valasz.json()` `SyntaxError`-t dob.
- A böngésző konzolja pirossal kiírja a 404-es, 422-es, 419-es és 500-as válaszokat. Ezek szándékosak, a böngésző a sikertelen hálózati kéréseket mindig így naplózza.
