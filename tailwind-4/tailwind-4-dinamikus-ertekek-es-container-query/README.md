# Tailwind 4: dinamikus értékek, container query és 3D

A [Tailwind 4: dinamikus értékek, container query és 3D](https://dev.leoamros.com/tailwind-4-dinamikus-ertekek-es-container-query) cikk példái: `mt-17`, `w-128`, `grid-cols-14`, `z-60` konfiguráció nélkül, `data-featured:` és `data-[status=draft]:`, a `@container` kártya keskeny, széles és átméretezhető dobozban, nevesített konténerek, a hoverre megdőlő 3D kártya, és a `field-sizing-content`, `not-*`, `in-*` variánsok.

## Futtatás

Ebben a mappában:

```bash
python -m http.server 8000 --bind 127.0.0.1
```

aztán `http://127.0.0.1:8000/`. Itt kell a szerver, mert a cikk kártyája a `/borito.webp` képet a gyökérből tölti.

A Tailwind böngészős buildje csak kipróbálásra való, élesben a Vite-plugin vagy a CLI kell (részletek a [tailwind-4 mappa README-jében](../README.md)).

## Eltérések a cikktől

- A `borito.webp` egyszínű helyőrző kép.
- A `data-featured` példa a blog `--color-accent` színét használja, ezt a `@theme`-ben megadtam.
- A cikk HTML-je köré keretet és címkét tettem. A `w-128` mellé `max-w-full` került, hogy mobilon ne lógjon ki, a 15 oszlopos rácsba pedig csak pár cella.
- A container query kártyája háromszor szerepel, különböző szélességű dobozban, hogy a váltás a képernyő méretétől függetlenül látszódjon.
