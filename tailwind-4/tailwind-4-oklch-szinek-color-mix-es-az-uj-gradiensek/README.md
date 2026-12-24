# Tailwind 4: OKLCH színek, color-mix() és új gradiensek

A [Tailwind 4: OKLCH színek, color-mix() és új gradiensek](https://dev.leoamros.com/tailwind-4-oklch-szinek-color-mix-es-az-uj-gradiensek) cikk példái: a 700-as árnyalatok `oklch()` értéke a böngészőből kiolvasva, átlátszóság `color-mix()`-szel (`bg-white/5`, `bg-accent/15`, `bg-accent/(--my-opacity)`), gradiensek szöggel, `/oklch` és `/srgb` interpolációval, radiális és kúpos változatban, plusz `inset-ring` és a négy `box-shadow` réteg.

## Futtatás

Ebben a mappában: `python -m http.server 8000 --bind 127.0.0.1`, aztán nyisd meg a `http://127.0.0.1:8000/` címet. Nézd meg sötét rendszertémában is: a `bg-accent/15` és a gradiensek kiemelőszíne vált.

A Tailwind böngészős buildje csak kipróbálásra való, élesben a Vite-plugin vagy a CLI kell (részletek a [tailwind-4 mappa README-jében](../README.md)).

## Eltérések a cikktől

- A `--color-accent` (és a sötét témás felülírása) a blog beállítása, a sötét témás cikkből vettem át.
- A `bg-white/5` lefordított CSS-e itt másképp néz ki, mint a cikkben. A cikk a blog éles buildjét mutatja, ahol a Vite optimalizálója (Lightning CSS) a tartalékot `#ffffff0d`-re egyszerűsíti, és a `@supports` blokkot külön szabályba teszi. A böngészős build ezt nem csinálja: a tartalék `color-mix(in srgb, …)`, a `@supports` a szabályon belül marad. A lényeg ugyanaz.
- A Chrome a gradiens kiszámított stílusából (`getComputedStyle`) elhagyja az `in oklab` részt, mert a CSS-ben ez az alapértelmezés. A Tailwind által írt CSS-ben ott van (`--tw-gradient-position: to right in oklab`).
- A `bg-linear-to-r` (alapból oklab), a `/srgb` változat, a `bg-gradient-to-r`, a `-bg-linear-45` és a `bg-conic-180` sorokat én tettem mellé összehasonlításnak; a cikk csak említi őket.
