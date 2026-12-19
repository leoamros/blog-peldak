# jQuery-fogások natív JavaScriptben

A [jQuery-fogások natív JavaScriptben: a gyakori parancsok](https://dev.leoamros.com/jquery-fogasok-nativ-javascriptben) cikk példái egy oldalon: `querySelector`, `defer` és `readyState`, eseménydelegálás, `classList`, `dataset`, `forEach` és `for...of`, `fetch()`, `animate()`. A jQuery-s változatok a jQuery 4.1.0-val futnak (jsDelivr CDN-ről).

## Futtatás

```bash
python -m http.server 8000 --bind 127.0.0.1
```

Ebben a mappában indítsd, aztán nyisd meg a `http://127.0.0.1:8000/` címet. Minden doboz alján a példa kimenete látszik. A delegálás és a `.fadeIn()` gombokkal próbálható ki.

## Eltérések a cikktől

- A példák kimenete egy kis segédfüggvénnyel (`const console = naplo(...)`) az oldalra is kiíródik. Ahol a cikkben csak egy kifejezés áll (pl. `kosar.dataset.termekId; // "42"`), ott `console.log()`-ba tettem.
- A `/api/termekek` egy statikus JSON-fájl az `api` mappában, a `/js/app.js` csak kiírja, hogy `defer`-rel már kész a DOM.
- A delegálásból csak a natív változat fut. Ha a jQuery-s is futna, ugyanarra a kattintásra mindkettő törölne, és nem látszana, melyik dolgozott.
- A `classList.toggle("nyitva", szelesKepernyo)` példához a `szelesKepernyo` változót én adtam meg (`window.innerWidth >= 768`).
- A `$("#kosar").data("akcios", false)` kísérletet a cikk csak leírja, itt le is fut: a gomb piros marad, a `dataset` írása után már nem.
