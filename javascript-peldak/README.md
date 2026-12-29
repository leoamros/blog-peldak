# JavaScript-példák

A JavaScript-cikkeim példái, cikkenként egy mappában. Mindegyik egy sima HTML-oldal build nélkül: a cikk kódja `<script type="module">` blokkokban fut, és minden példa kimenete kiíródik az oldalra.

| Mappa | Cikk |
| --- | --- |
| [jquery-fogasok-nativ-javascriptben](jquery-fogasok-nativ-javascriptben/) | [jQuery-fogások natív JavaScriptben: a gyakori parancsok](https://dev.leoamros.com/jquery-fogasok-nativ-javascriptben) |
| [temporal-api-datumkezeles-date-helyett](temporal-api-datumkezeles-date-helyett/) | [Temporal: dátum és idő JavaScriptben, a Date helyett](https://dev.leoamros.com/temporal-api-datumkezeles-date-helyett) |
| [lusta-betoltes-kepek-videok-nativan](lusta-betoltes-kepek-videok-nativan/) | „Natív lusta betöltés: képek, iframe-ek, YouTube kattintásra” (2027. január 6.) |
| [fetch-async-await-ajax](fetch-async-await-ajax/) | „AJAX 2026-ban: fetch(), async/await és Laravel CSRF” (2027. január 22.) |

## Így futtatod

A `file://` címről a modulok és a `fetch()` nem mennek, ezért kell egy kis helyi szerver. A mappába lépve:

```bash
python -m http.server 8000 --bind 127.0.0.1
```

aztán nyisd meg a `http://127.0.0.1:8000/` címet. A `fetch-async-await-ajax` mappához PHP kell, ott a mappa README-je írja le az indítást.

A szervert mindig a példa saját mappájában indítsd, ne itt: a cikkek kódja gyökérhez képesti útvonalakat használ (`/api/termekek`, `/images/...`).
