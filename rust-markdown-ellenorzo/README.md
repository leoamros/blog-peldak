# blog-check: Markdown-ellenőrző Rustban

Kicsi parancssori eszköz, amely végignézi egy mappa `.md` fájljait, és szól, ha valamelyikben:

- hiányzik a front matter, vagy benne a `title`, a `description` vagy a `date`;
- a `title` 60 karakternél hosszabb;
- a `description` nem 110 és 160 karakter közötti;
- a `date` nem `ÉÉÉÉ-HH-NN` alakú;
- a törzsben `# ` kezdetű főcím (h1) van;
- egy belső link (`[szöveg](/slug)` vagy `[név]: /slug`) nem létező cikkre mutat.

A kódblokkok sorait nem nézi. Ha hibát talál, 1-es kilépési kóddal áll le, így CI-ba vagy Git hookba is beköthető.

A cikk, amihez a kód tartozik: [Saját CLI-eszköz Rustban: Markdown-ellenőrző a bloghoz](https://dev.leoamros.com/sajat-cli-eszkoz-epitese-rustban-markdown-ellenorzo-a-bloghoz) (2027. január 20.)

## Mi kell hozzá?

- Rust 1.85 vagy újabb (a `LazyLock` és a 2024-es edition miatt), a `rustup`-pal telepítve.
- Windowson az alapértelmezett MSVC-s toolchain a legegyszerűbb. A GNU-s (`x86_64-pc-windows-gnu`) toolchainhez teljes MinGW kell (például MSYS2-ből), mert a `clap` színes kimenete mögötti `windows-sys` csomag fordításához a `dlltool` mellé assembler (`as`) is kell.

## Fordítás

```bash
cargo build --release
```

A bináris: `target/release/blog-check` (Windowson `blog-check.exe`).

## Futtatás

```bash
blog-check --dir content/blog/hu --quiet
```

A `--quiet` (`-q`) csak a hibás fájlokat írja ki, a `--help` megmutatja az összes kapcsolót. A `--dir` alapértéke `content/blog/hu`.

Minta a kimenetből:

```text
❌ content/blog/hu/301-es-atiranyitas-php-header-segitsegevel.md
   - A description 73 karakter (110–160 kell).
❌ content/blog/hu/systemd-timer-cron-helyett.md
   - A title túl hosszú: 64 karakter (max. 60).
   - A description 188 karakter (110–160 kell).

Ellenőrizve: 141 fájl, hibák száma: 49
```

## Tesztek

```bash
cargo test
```

A tesztek ideiglenes fájlokon nézik a hibátlan cikket, a Windowsos CRLF-sorvéget, a hiányzó front mattert, a hibás mezőket, a h1-et és a törött linkeket, és azt, hogy az ékezetes betűk karakterként számítanak, nem bájtként.
