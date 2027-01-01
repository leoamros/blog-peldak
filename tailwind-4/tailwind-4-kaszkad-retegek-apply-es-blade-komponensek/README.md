# Tailwind 4: kaszkád rétegek, @apply és Blade-komponensek

A [Tailwind 4: kaszkád rétegek, @apply és Blade-komponensek](https://dev.leoamros.com/tailwind-4-kaszkad-retegek-apply-es-blade-komponensek) cikk példái: a lefordított CSS rétegsorrendje, a rétegen kívüli `a { color: blue; }` és a `@layer base`-be tett változat egy kapcsolóval, az `@apply`-os `.btn-primary`, ami mellett a `px-6` veszít, és a cikk Blade-gombjának kész HTML-je, az ütköző osztályokkal (`px-6`, `px-2`, `px-2!`).

## Futtatás

Ebben a mappában: `python -m http.server 8000 --bind 127.0.0.1`, aztán nyisd meg a `http://127.0.0.1:8000/` címet.

A Tailwind böngészős buildje csak kipróbálásra való, élesben a Vite-plugin vagy a CLI kell (részletek a [tailwind-4 mappa README-jében](../README.md)).

## Eltérések a cikktől

- **A Blade-részből csak a CSS- és HTML-oldal van itt.** A `button.blade.php` komponens és a `$attributes->merge()` Laravelben fut; az oldalon az a HTML áll, amit a komponens renderel (a komponens osztályai, mögöttük a kívülről kapottak). A forrásban kommentben ott a Blade-hívás is.
- A két link-változat (rétegen kívül és `@layer base`-ben) sima `<style>` blokk, a kapcsoló mindig csak az egyiket hagyja bekapcsolva. A `@layer base` ugyanabba a rétegbe kerül, mint a Tailwind base rétege.
- A `@reference` egy Vue/Svelte `<style>` blokkba vagy CSS-modulba való, és a buildnek szól, ezért az oldal csak mutatja.
- Hogy a typography plugin `prose` osztálya a `utilities` rétegben van, itt nem látszik, mert a böngészős build nem tölt be pluginokat.
