# Tailwind CSS 4: konfiguráció CSS-ben

A [Tailwind CSS 4: konfiguráció CSS-ben és átállás a 3-asról](https://dev.leoamros.com/tailwind-css-4-theme-konfiguracio-atallas) cikk példái: a blog `@theme` blokkja (saját betűk és kiemelőszín), egy színsor törlése `initial`-lal, a témaváltozó saját CSS-ben (fókuszkeret), a `prose-blog` `@utility` és a `not-prose` kivétel, plusz a 3-asról 4-esre átnevezett és megváltozott osztályok (`shadow-xs`, `ring` és `ring-3`, `bg-black/50`, `outline-hidden`, `grow`, a `border` `currentColor` színe).

## Futtatás

Ebben a mappában: `python -m http.server 8000 --bind 127.0.0.1`, aztán nyisd meg a `http://127.0.0.1:8000/` címet. A betűk a Bunny Fontsról jönnek, a Tailwind a jsDelivr CDN-ről.

A Tailwind böngészős buildje csak kipróbálásra való, élesben a Vite-plugin vagy a CLI kell (részletek a [tailwind-4 mappa README-jében](../README.md)).

## Eltérések a cikktől

- A Tailwindet behúzó import sor nincs benne, a böngészős build magától hozzáteszi. A két `@source` sor benne van, de itt nincs hatásuk.
- A Laravel alap `@theme`-je (Instrument Sans) helyett a blogé van az oldalon, a kettő ugyanazt a változót írná felül.
- A 3-as `tailwind.config.js` és a `vite.config.js` csak a buildhez kell, a 3-as konfigot az oldal szövegként mutatja.
- Az `npx @tailwindcss/upgrade` egy meglévő 3-as projekten fut, itt nincs mire.
