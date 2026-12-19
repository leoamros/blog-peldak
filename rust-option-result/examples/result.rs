//! Kivételek helyett Result<T, E>, és a ? operátor.
//! A cikk kódja változatlanul; a main és a tesztek az enyémek.

use std::fs;
use std::num::ParseIntError;

#[derive(Debug)]
enum ConfigError {
    Io(std::io::Error),
    Parse(ParseIntError),
}

fn read_port_from_file(path: &str) -> Result<u16, ConfigError> {
    // Ha a fájl nem létezik, itt azonnal visszatér Err(ConfigError::Io)-val
    let content = fs::read_to_string(path).map_err(ConfigError::Io)?;

    // Ha nem szám van benne, itt visszatér Err(ConfigError::Parse)-szal
    let port: u16 = content.trim().parse().map_err(ConfigError::Parse)?;

    Ok(port)
}

fn main() {
    for path in ["port.txt", "nincs-ilyen.txt", "rossz-port.txt"] {
        // A hívó match-csel kezeli mindhárom esetet. Ez olvassa a hibák belsejét is;
        // ha csak {:?}-tel írnánk ki, a fordító „field `0` is never read” figyelmeztetést adna.
        match read_port_from_file(path) {
            Ok(port) => println!("{path}: a port {port}"),
            Err(ConfigError::Io(e)) => println!("{path}: nem olvasható ({e})"),
            Err(ConfigError::Parse(e)) => println!("{path}: nem szám ({e})"),
        }
    }
}

#[cfg(test)]
mod tests {
    use super::*;

    fn path(name: &str) -> String {
        format!("{}/{name}", env!("CARGO_MANIFEST_DIR"))
    }

    #[test]
    fn jo_fajlbol_ok() {
        assert_eq!(read_port_from_file(&path("port.txt")).unwrap(), 8080);
    }

    #[test]
    fn hianyzo_fajlra_io_hiba() {
        let err = read_port_from_file(&path("nincs-ilyen.txt")).unwrap_err();
        assert!(matches!(err, ConfigError::Io(e) if e.kind() == std::io::ErrorKind::NotFound));
    }

    #[test]
    fn nem_szamra_parse_hiba() {
        let err = read_port_from_file(&path("rossz-port.txt")).unwrap_err();
        assert!(matches!(err, ConfigError::Parse(_)));
    }
}
