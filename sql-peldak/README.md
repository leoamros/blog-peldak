# SQL-példák a dev.leoamros.com cikkeihez

Eldobható MariaDB/MySQL-adatbázisok több százezer soros mintaadattal, hogy a cikkek `EXPLAIN`-kimenetei és futásidői nálad is előjöjjenek. Minden mappa egy cikkhez tartozik, a README-je leírja a futtatást, a nálam kapott kimenetet és az eltéréseket a cikktől.

| Mappa | Miről szól | Cikk |
| --- | --- | --- |
| [order-by-rand-helyett](order-by-rand-helyett/) | Miért lassú az `ORDER BY RAND() LIMIT 1`, és négy gyorsabb módszer mérésekkel, PHP-ból is | [ORDER BY RAND() helyett: gyors véletlen sor MySQL-ben](https://dev.leoamros.com/order-by-rand-helyett) |
| [indexek-es-explain](indexek-es-explain/) | Az `EXPLAIN` oszlopai, összetett index, amikor az index nem segít, `ANALYZE` | [Lassú lekérdezés? Indexek és EXPLAIN MySQL-ben, MariaDB-ben](https://dev.leoamros.com/indexek-es-explain-lassu-lekerdezes) |

Mindkét példa a `blog_peldak_sql` adatbázist hozza létre (és az elején el is dobja, ha már van). Ha végeztél:

```bash
mariadb -uroot -e "DROP DATABASE blog_peldak_sql"
```

Ezen futtattam: MariaDB 11.4.3, Windows 10, 8 GB RAM-os laptop. MySQL-en nem próbáltam ki, a különbségeket a mappák README-je jelzi.
