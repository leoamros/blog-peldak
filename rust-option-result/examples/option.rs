//! A milliárd dolláros hiba: null helyett Option<T>
//! A cikk kódja változatlanul, alul a tesztek.

fn find_category_name(slug: &str) -> Option<&'static str> {
    match slug {
        "php" => Some("PHP és Laravel"),
        "css" => Some("CSS és HTML"),
        "rust" => Some("Rust"),
        _ => None,
    }
}

fn main() {
    // 1. Alapértelmezett érték, ha None (mint PHP-ban a ?? operátor):
    let name = find_category_name("go").unwrap_or("Általános");
    println!("Kategória: {name}");

    // 2. Mintaillesztés (match) mindkét ágra:
    match find_category_name("rust") {
        Some(title) => println!("Kategória: {title}"),
        None => println!("Ismeretlen kategória"),
    }

    // 3. Csak akkor csinálunk valamit, ha van érték (if let):
    if let Some(title) = find_category_name("css") {
        println!("Megtalálva: {title}");
    }
}

#[cfg(test)]
mod tests {
    use super::*;

    #[test]
    fn ismert_slugra_some() {
        assert_eq!(find_category_name("php"), Some("PHP és Laravel"));
        assert_eq!(find_category_name("rust"), Some("Rust"));
    }

    #[test]
    fn ismeretlen_slugra_none_es_alapertek() {
        assert_eq!(find_category_name("go"), None);
        assert_eq!(find_category_name("go").unwrap_or("Általános"), "Általános");
    }
}
