# Saját AI skill: blogcikk-ellenőrző (blog-audit)

Egy Agent Skills szabvány szerinti skill, ami publikálás előtt átnézi a Markdown-blogcikket. A pontosan ellenőrizhető dolgokat (a `description` hossza, a belső linkek) egy PHP-szkript nézi, a többit (kódblokkok, stílus) a nyelvi modell, a `SKILL.md` utasításai szerint.

A cikk, ami végigvezet rajta: [Saját AI skill építése: így ellenőrzöm a blogcikkeimet](https://dev.leoamros.com/sajat-ai-skill-epitese-lepesrol-lepesre) (2027. január 19-én jelenik meg).

## Mi van benne

```text
.claude/skills/blog-audit/
├── SKILL.md                 # mikor és hogyan ellenőrizzen a modell
└── scripts/
    └── verify-post.php      # a determinisztikus ellenőrzés
content/blog/hu/             # két példacikk a kipróbáláshoz
```

## Kipróbálás

Kell hozzá PHP 8.1 vagy újabb (az `mbstring` bővítménnyel).

```bash
php .claude/skills/blog-audit/scripts/verify-post.php content/blog/hu/elso-cikk.md
# OK: minden technikai ellenőrzés sikeres.

php .claude/skills/blog-audit/scripts/verify-post.php content/blog/hu/masodik-cikk.md
# HIBA: A description hossza 17 karakter (110–160 az ajánlott).
# HIBA: Törött belső hivatkozás: /nincs-ilyen-cikk
```

A saját projektedben a `.claude/skills/blog-audit` mappát másold a projekt gyökerébe. A szkript a projekt gyökeréhez képest a `content/blog/hu/{slug}.md` fájlokat keresi; ha a cikkeid máshol vannak, ezt az egy sort írd át. Claude Code-ban utána elég annyit kérni, hogy „nézd át ezt a cikket”, és a skill a leírása alapján magától betöltődik.

## Eltérés a cikktől

A cikkben a link-ellenőrző a `/category/pelda`-féle linkeknél csak az első tagot nézte, és törött linknek jelezte. Itt csak az egytagú `/slug` linkeket ellenőrzi.
