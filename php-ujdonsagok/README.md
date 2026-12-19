# PHP-újdonságok: 8.4, 8.5, 8.6

A PHP-verziókról szóló cikkeim példái, futtatható parancssori scriptként. Verziónként egy mappa, a scriptek a cikk sorrendjében számozva. Minden mappa README-je leírja, melyik script mit mutat, és ott van a valódi kimenet is.

| Mappa | Cikk | Kell hozzá |
| --- | --- | --- |
| [php-8.4](php-8.4/) | [PHP 8.4: property hookok és aszimmetrikus láthatóság](https://dev.leoamros.com/php-8-4-property-hookok-aszimmetrikus-lathatosag) | PHP 8.4+ |
| [php-8.5](php-8.5/) | [PHP 8.5: a pipe operátor és a többi újdonság](https://dev.leoamros.com/php-8-5-pipe-operator-ujdonsagok) | PHP 8.5+ |
| [php-8.6](php-8.6/) | [PHP 8.6: részleges alkalmazás, clamp() és ami eltörhet](https://dev.leoamros.com/php-8-6-ujdonsagok) | PHP 8.6+ |

Futtatás, például:

```bash
cd php-8.5
php 01-pipe-operator.php
```

Nincs Composer, nincs függőség, csak a PHP. Ahol a cikk szándékosan hibát mutat, a script elkapja és kiírja az üzenetet, így végigfut. Két kivétel van, ahol ez nem megy: a `php-8.4/05-readonly-hook-hiba.php` fordítási hiba, a `php-8.5/08-backtrace.php` pedig fatal errorral áll meg, mert pont azt mutatja.
