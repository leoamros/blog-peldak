---
name: blog-audit
description: Blogcikkek publikálás előtti technikai és tartalmi ellenőrzése. Akkor használd, ha a felhasználó egy Markdown-cikk átnézését, ellenőrzését vagy javítását kéri.
---

# Blogcikk publikálás előtti ellenőrzése

Amikor egy cikket ellenőrzöl, kövesd pontosan az alábbi négy lépést.

## 1. Technikai ellenőrzés

Futtasd a következő parancsot a célfájlra:
`php .claude/skills/blog-audit/scripts/verify-post.php <fájl_útvonala>`

Ha a szkript hibát jelez (például törött linket vagy rossz hosszúságú leírást), azt mindenképp vedd fel a jelentésbe.

## 2. Kódblokkok és szintaxis

Nézd át a cikk összes kódblokkját:

- Minden kódblokknál meg van-e adva a nyelv (pl. `php`, `css`, `bash`, `rust`)?
- A Tailwind CSS-példák a v4 szintaxisát használják-e (nincs elavult `tailwind.config.js` hivatkozás, hacsak nem a v3-as összehasonlítás része)?
- A PHP-példák szintaktikailag helyesek-e?

## 3. Stílus és olvashatóság

- A szöveg megtartja-e a blog első személyű, gyakorlatias hangnemét?
- Vannak-e felesleges angol tükörfordítások vagy négy-öt soros körmondatok?
- Van-e a cikk végén tömör „Tanulság” szakasz?

## 4. Kimeneti formátum

A vizsgálat végén rövid, strukturált listában foglald össze a találatokat:

- **Kritikus hibák** (publikálás előtt kötelező javítani)
- **Javaslatok** (stilisztikai vagy olvashatósági finomítások)

Ne írd át a teljes cikket engedély nélkül, csak a konkrét javasolt módosításokat mutasd meg.
