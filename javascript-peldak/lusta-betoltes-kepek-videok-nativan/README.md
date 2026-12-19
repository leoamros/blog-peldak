# Natív lusta betöltés

A „Natív lusta betöltés: képek, iframe-ek, YouTube kattintásra” (2027. január 6.) cikk példái: `loading="lazy"` képen és iframe-en, a fő kép `fetchpriority="high"`-jal, `width`/`height` a CLS ellen, `IntersectionObserver` `rootMargin`-nel, és a YouTube-videó, ami csak kattintásra tölt be (`youtube-nocookie.com`).

## Futtatás

```bash
python -m http.server 8000 --bind 127.0.0.1
```

Ebben a mappában indítsd, aztán nyisd meg a `http://127.0.0.1:8000/` címet. A jobb alsó doboz a böngésző erőforrás-listájából mutatja, mi töltődött már be. Az oldal tetején egy 4000 pixeles üres sáv van: amíg nem görgetsz le, a lusta kép, a térkép és a YouTube-előnézet nem jön le. A lejátszó csak a „Lejátszás” gombra kattintva töltődik be. A térképhez és a videóhoz internet kell.

## Eltérések a cikktől

- A `borito.jpg` és az `abra.png` egyszínű helyőrző kép, a cikkben szereplő útvonalakon.
- A YouTube-homlokzat kinézetéhez (piros gomb a kép sarkában) adtam egy pár soros CSS-t, a cikk ezt nem részletezi.
- Az állapotdoboz és a 4000 pixeles sáv csak a kipróbáláshoz kell.
- A blog renderelője (a CommonMark `DocumentParsedEvent`-figyelő, ami minden képre `loading="lazy"`-t tesz) PHP-ban, Laravelben fut, itt nincs benne.
