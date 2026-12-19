# Tailwind 4: dark mode és a typography plugin

A [Tailwind 4: dark mode és a typography plugin](https://dev.leoamros.com/tailwind-4-dark-mode-typography) cikk példái, két oldalon:

- `index.html`: a `dark:` a rendszer beállítását követi (`prefers-color-scheme`). A kiemelőszín sötétben magától vált, mellette a `prose-blog` utility, a Phiki-féle kódszínezés sötétben és a kikapcsolt ligatúrák.
- `kapcsolo.html`: a `@custom-variant dark` a `<html>` `dark` osztályát figyeli, egy gombbal váltasz (a választást a `localStorage` őrzi). Itt látszik a cikkben leírt csapda is: a `@variant dark`-os `.my-element` követi a kapcsolót, a kézzel írt `@media (prefers-color-scheme: dark)` blokkból jövő kiemelőszín nem.

## Futtatás

Ebben a mappában: `python -m http.server 8000 --bind 127.0.0.1`, aztán nyisd meg a `http://127.0.0.1:8000/` címet. A sötét témát a géped beállításával vagy a böngésző fejlesztői eszközeiben (Rendering → `prefers-color-scheme`) kapcsolod.

A Tailwind böngészős buildje csak kipróbálásra való, élesben a Vite-plugin vagy a CLI kell (részletek a [tailwind-4 mappa README-jében](../README.md)).

## Eltérések a cikktől

- **A typography plugin itt nem fut.** A böngészős build nem tölt be pluginokat, a `@plugin '@tailwindcss/typography';` sorra hibát dob, és akkor az egész CSS elmarad. Ezért a sor kimaradt, és a cikk tartalomblokkjának `prose`, `prose-zinc`, `sm:prose-lg`, `dark:prose-invert`, `prose-pre:*` és `prose-img:*` osztályai nem csinálnak semmit. Ami látszik, az a saját `prose-blog` réteg: monospace címsor, kiemelőszínű link, `not-prose` kivétel, 16:9-es iframe. A plugint egy Vite- vagy CLI-buildes projektben próbáld ki.
- A Phiki-kimenet kézzel írt minta (a világos téma inline `style`, a sötét `--phiki-dark-*` változókban), a Phiki maga PHP-ban fut.
- A `latin-ext` betűkészletes rész a Laravel Vite-pluginjának `bunny()` beállítása, itt nem reprodukálható: az oldal a Bunny Fonts CSS-ét tölti be, ami minden készletet hoz, így az ő és az ű itt rendben van.
- A kapcsoló kétállású (világos, sötét). A doksiban egy háromállású (világos, sötét, rendszer) példa van, a cikk csak hivatkozik rá.
