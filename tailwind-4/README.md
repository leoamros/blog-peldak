# Tailwind CSS 4 – példák

A Tailwind 4-ről szóló cikkeim példái, cikkenként egy mappában. Mindegyik egy sima HTML-oldal, ami a Tailwind böngészős buildjét tölti be (`@tailwindcss/browser@4` a jsDelivr CDN-ről), így nem kell hozzá se Node, se build.

| Mappa | Cikk |
| --- | --- |
| [tailwind-css-4-theme-konfiguracio-atallas](tailwind-css-4-theme-konfiguracio-atallas/) | [Tailwind CSS 4: konfiguráció CSS-ben és átállás a 3-asról](https://dev.leoamros.com/tailwind-css-4-theme-konfiguracio-atallas) |
| [tailwind-4-dark-mode-typography](tailwind-4-dark-mode-typography/) | [Tailwind 4: dark mode és a typography plugin](https://dev.leoamros.com/tailwind-4-dark-mode-typography) |
| [tailwind-4-dinamikus-ertekek-es-container-query](tailwind-4-dinamikus-ertekek-es-container-query/) | [Tailwind 4: dinamikus értékek, container query és 3D](https://dev.leoamros.com/tailwind-4-dinamikus-ertekek-es-container-query) |
| [tailwind-4-oklch-szinek-color-mix-es-az-uj-gradiensek](tailwind-4-oklch-szinek-color-mix-es-az-uj-gradiensek/) | [Tailwind 4: OKLCH-színek, color-mix() és új gradiensek](https://dev.leoamros.com/tailwind-4-oklch-szinek-color-mix-es-az-uj-gradiensek) |
| [tailwind-4-kaszkad-retegek-apply-es-blade-komponensek](tailwind-4-kaszkad-retegek-apply-es-blade-komponensek/) | [Tailwind 4: kaszkád rétegek, @apply és Blade-komponensek](https://dev.leoamros.com/tailwind-4-kaszkad-retegek-apply-es-blade-komponensek) |

## Így futtatod

A példa mappájában:

```bash
python -m http.server 8000 --bind 127.0.0.1
```

aztán nyisd meg a `http://127.0.0.1:8000/` címet.

## A böngészős build csak kipróbálásra való

A böngészős build az oldal betöltése után, a böngészőben fordítja le a CSS-t, a `<style type="text/tailwindcss">` blokkból. Kipróbálásra jó, élesben viszont a Vite-plugin (`@tailwindcss/vite`) vagy a CLI kell: az előre lefordított, kicsi CSS-fájlt tölt be, és nem villan az oldal. Ami ebben a buildben másképp megy:

- A Tailwindet behúzó import sort (`@import 'tailwindcss';`) a build magától hozzáteszi, ezért az oldalakon nincs benne. Ha kiírod, működik, de a böngésző egy nem létező `tailwindcss` fájlt is letöltene (404-es hiba a konzolon). Kommentben se hagyd benne: ha a build a szövegben meglátja, azt hiszi, te importálod, és akkor semmit nem húz be.
- Pluginokat nem tölt be: a `@plugin` sorra a konzolban „The browser build does not support plugins or config files.” hiba jön, és az egész CSS elmarad. Ezért a typography plugin (`prose`) itt nem működik.
- A `@source` sorok nem csinálnak semmit, mert a build a kész oldal HTML-jét nézi át.
