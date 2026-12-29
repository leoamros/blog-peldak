# Temporal: dátum és idő JavaScriptben

A [Temporal: dátum és idő JavaScriptben, a Date helyett](https://dev.leoamros.com/temporal-api-datumkezeles-date-helyett) cikk példái: a `Date` hónapcsúszása, `PlainDate`, `ZonedDateTime` a nyári időszámítás váltásán át, `until()` és `Duration`, `compare()` és rendezés, átjárás a `Date` és a Temporal között, magyar formázás.

## Futtatás

```bash
python -m http.server 8000 --bind 127.0.0.1
```

Ebben a mappában indítsd, aztán nyisd meg a `http://127.0.0.1:8000/` címet. Minden sor mellett pipa jelzi, ha a böngésző ugyanazt adta, amit a cikk ír; ha eltér, a sor piros, és mellette a cikkbeli érték.

A Temporal a Chrome és az Edge 144-es, a Firefox 139-es verziója óta él. A Safari stabil kiadásaiban 2026 decemberében még nincs: ott az oldal teteje kiírja, hogy nincs Temporal, és a példák hibát dobnak. Safarihoz polyfill kell (`@js-temporal/polyfill`, `temporal-polyfill` vagy `temporal-polyfill-lite`), ahogy a cikk vége leírja.

## Eltérések a cikktől

- A cikkben a kifejezések mellett kommentben áll az eredmény (`d.add({ months: 1 }).toString(); // "2026-02-28"`). Itt a kifejezés egy `console.vart(kifejezés, "2026-02-28")` hívásba került, ami kiírja és összeveti az értéket. A hibát dobó sorok (`RangeError`, `TypeError`) egy `console.dob(() => ...)` hívásban futnak, hogy az oldal ne álljon meg.
- A „Hónapok hozzáadása” rész szövegében leírt esetek (`"2026-02-30"`, objektumból `overflow: "reject"`-tel) is lefutnak, „A szövegből” felirat alatt.
- A Chromium 159-ben minden kimenet egyezett a cikkel, a `<` összehasonlítás hibaüzenetével együtt.
