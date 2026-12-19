# A Bootstrap használata – a sorozat példái

A [Bootstrap-sorozatom](https://dev.leoamros.com/sorozat/bootstrap) példakódjai, részenként egy kész HTML-oldalon. Minden oldal a Bootstrap 5.3-at tölti be CDN-ről, így nem kell semmit telepíteni: nyisd meg az `index.html`-t a böngészőben, és nézd meg, hogyan néz ki a cikkben látott kód.

| Mappa | Cikk |
| --- | --- |
| [1-resz-alapok](1-resz-alapok/) | [Bootstrap 5 telepítése: CDN, letöltés, npm és az első oldal](https://dev.leoamros.com/a-bootstrap-hasznalata-1-resz) |
| [2-resz-racsrendszer](2-resz-racsrendszer/) | [A Bootstrap rácsrendszer alapjai](https://dev.leoamros.com/a-bootstrap-hasznalata-2-resz) |
| [3-resz-tipografia](3-resz-tipografia/) | [Tipográfia a Bootstrapben](https://dev.leoamros.com/a-bootstrap-hasznalata-3-resz) |
| [4-resz-gombok-szinek-utilityk](4-resz-gombok-szinek-utilityk/) | [Gombok, színek, utilityk](https://dev.leoamros.com/a-bootstrap-hasznalata-4-resz) |
| [5-resz-navbar](5-resz-navbar/) | [A navbar](https://dev.leoamros.com/a-bootstrap-hasznalata-5-resz) |
| [6-resz-urlapok](6-resz-urlapok/) | [Űrlapok](https://dev.leoamros.com/a-bootstrap-hasznalata-6-resz) |

Ha még csak ismerkedsz vele: [Mi az a Bootstrap? Jelentése, története, verziói](https://dev.leoamros.com/mi-az-a-bootstrap) (2027. január 26-án jelenik meg).

## Mire figyelj

- Az 1. rész oldala pontosan az, amit a cikk mutat (Bootstrap 5.3.3). A többi oldal az 5.3.9-et tölti be; ha frissítesz, a verziószám mellett a két `integrity` hasht is cseréld, különben a böngésző nem tölti be a fájlt.
- Az oldalak a cikkek példáit egymás alá teszik, a cikk alcímeivel. Az 5. részben a sötét és a ragadós navbar a cikkben rövidítve szerepel („a navbar tartalma ugyanaz, mint fent”), itt ki van töltve.
- A 6. rész validációs szkriptje a lap alján van; a Blade-példát (Laravel) kihagytam, mert az csak Laravelben fut.
