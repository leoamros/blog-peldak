# MCP szerver Laravelben

Kicsi Laravel 13-alkalmazás, amely MCP szervert ad a Claude-nak (és minden más MCP-kliensnek) a hivatalos `laravel/mcp` csomaggal. Két dolgot kínál:

- `search-posts-tool` eszköz: keresés a cikkek között cím, leírás és szöveg alapján, slugot, címet és dátumot ad vissza;
- `blog://posts/{slug}` erőforrás: egy cikk teljes Markdown-szövege.

A cikkek Markdown-fájlok a `content/blog` mappában (adatbázis nélkül), a fájl neve a slug. A jövőbeli dátumú cikk ütemezett vázlatnak számít.

A cikk, amihez a kód tartozik: [MCP szerver Laravelben: saját eszközök a Claude-nak](https://dev.leoamros.com/mcp-szerver-epitese-laravelben) (2026. december 28.)

## A fontos fájlok

- `app/Mcp/Servers/BlogServer.php` – a szerver neve, verziója, utasítása, eszközei és erőforrásai;
- `app/Mcp/Tools/SearchPostsTool.php` – a keresőeszköz;
- `app/Mcp/Resources/PostResource.php` – a cikk-erőforrás;
- `routes/ai.php` – a szerver regisztrálása `blog` néven;
- `.mcp.json` – a Claude Code beállítása;
- `app/Blog` – a cikkeket beolvasó, leegyszerűsített `Post` és `PostRepository` (a cikk ezeket nem mutatja, csak használja).

## Mi kell hozzá?

- PHP 8.3 vagy újabb (a `mbstring` bővítménnyel), Composer.
- Az MCP Inspectorhoz Node.js (`npx`) is.

## Telepítés

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

A `migrate` csak a Laravel saját tábláit hozza létre (SQLite), az MCP szerver nem használ adatbázist.

## Tesztek

```bash
php artisan test
```

A `tests/Feature/BlogServerTest.php` a `laravel/mcp` tesztelő segédeivel hívja az eszközt és az erőforrást: keresés, vázlatok szűrése, validálási hiba, ismeretlen slug.

## Bekötés a Claude-ba

**Claude Code:** a projekt gyökerében lévő `.mcp.json` már tartalmazza a szervert. Indítsd el a Claude Code-ot ebben a mappában, és engedélyezd a `leoamros-blog` szervert. A kliens maga futtatja a `php artisan mcp:start blog` parancsot, webszerver nem kell.

**Claude Desktop, Cursor:** ugyanez a JSON megy a saját beállításfájljukba, de az `artisan` teljes útvonalával:

```json
{
    "mcpServers": {
        "leoamros-blog": {
            "command": "php",
            "args": ["/teljes/utvonal/laravel-mcp-szerver/artisan", "mcp:start", "blog"]
        }
    }
}
```

**Kipróbálás kézzel:** a `php artisan mcp:inspector blog` elindítja az MCP Inspectort (`npx`-szel tölti le). Abban kattintva hívhatod az eszközt és olvashatod az erőforrást, és kiírja a kliensbe másolható beállítást is.

Utána kérdezd meg a Claude-ot: „Írtam már a CSS `rem` mértékegységéről? Mi a slugja?” A modell a `search-posts-tool` eszközzel megkeresi, és a `font-meretezes-rem-mel` slugot adja vissza.
