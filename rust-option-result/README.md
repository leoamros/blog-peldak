# Option és Result a Rustban

Három kis példa: hogyan kezeli a Rust a hiányzó értéket `null` nélkül, és a hibát kivétel nélkül. Csak a standard könyvtárat használja, nincs függősége.

A cikk, amihez a kód tartozik: „Option és Result a Rustban: nincs null és nincs kivétel” (2027. január 18.)

## Mi kell hozzá?

Rust 1.85 vagy újabb (a 2024-es edition miatt), a `rustup`-pal telepítve.

## A példák

| Példa | Mit mutat |
| --- | --- |
| `option` | `Option<T>` a `null` helyett: `unwrap_or` (mint PHP-ban a `??`), `match` és `if let` |
| `result` | `Result<T, E>` saját hibatípussal, a `?` operátor és a `map_err` egy konfigurációs fájl beolvasásánál |
| `unwrap` | `.unwrap()` és `.expect()`: mikor áll le a program, és mit ír ki |

A `result` a mappában lévő `port.txt` (benne `8080`) és `rossz-port.txt` (benne `nyolcvan`) fájlt olvassa, a `nincs-ilyen.txt` szándékosan hiányzik. A mappából indítsd.

## Futtatás

```bash
cargo run --example option
```

```text
Kategória: Általános
Kategória: Rust
Megtalálva: CSS és HTML
```

```bash
cargo run --example result
```

```text
port.txt: a port 8080
nincs-ilyen.txt: nem olvasható (The system cannot find the file specified. (os error 2))
rossz-port.txt: nem szám (invalid digit found in string)
```

A hiányzó fájl üzenete a rendszertől jön, ez Windowson készült; Linuxon `No such file or directory (os error 2)`.

```bash
cargo run --example unwrap
```

```text
Alapértelmezett port: 8080

thread 'main' (12056) panicked at examples\unwrap.rs:12:23:
a portnak itt már meg kell lennie
note: run with `RUST_BACKTRACE=1` environment variable to display a backtrace
```

Ez a példa szándékosan panickal áll le (kilépési kód: 101; a zárójeles szám a szál azonosítója, futásonként más): így látod, hogy az `.expect()` a saját üzenetedet írja ki.

## Eltérések a cikktől

- A `result` példában a `main` és a hívó `match` az enyém. Ha a hibát csak `{:?}`-tel íratod ki, a fordító figyelmeztet: `field 0 is never read`, mert a `#[derive(Debug)]` nem számít olvasásnak. A `match` mindkét hibaváltozat belsejét felhasználja, így nincs figyelmeztetés.
- A cikk az `.expect()`-et a `regex` csomaggal mutatja be. Hogy ne kelljen függőség, az `unwrap` példa egy beégetett szám beolvasásán mutatja meg ugyanezt.

## Tesztek

```bash
cargo test
```

A tesztek nézik az ismert és az ismeretlen kategóriát, a jó, a hiányzó és a nem számot tartalmazó konfigurációs fájlt (melyik hibaváltozat jön vissza), és hogy az `.unwrap()` és az `.expect()` panickal áll le. Eredmény: 7 teszt, mind zöld.
