use clap::Parser;
use regex::Regex;
use std::collections::HashSet;
use std::fs;
use std::path::{Path, PathBuf};
use std::process::ExitCode;
use std::sync::LazyLock;

#[derive(Parser, Debug)]
#[command(name = "blog-check", about = "Markdown cikkek és belső linkek ellenőrzése")]
struct Args {
    /// A cikkeket tartalmazó mappa útvonala
    #[arg(short, long, default_value = "content/blog/hu")]
    dir: PathBuf,

    /// Csak a hibákat írja ki, a hibátlan fájlokat ne
    #[arg(short, long)]
    quiet: bool,
}

/// Belső link: [szöveg](/slug) vagy hivatkozás-definíció: [név]: /slug "cím"
static LINK_RE: LazyLock<Regex> = LazyLock::new(|| {
    Regex::new(r"\](?:\(|:[ \t]*)/([a-z0-9-]+)(?:[\s)#]|$)").expect("érvényes regex")
});
static DATE_RE: LazyLock<Regex> =
    LazyLock::new(|| Regex::new(r"^\d{4}-\d{2}-\d{2}$").expect("érvényes regex"));

fn main() -> ExitCode {
    let args = Args::parse();

    let entries = match fs::read_dir(&args.dir) {
        Ok(entries) => entries,
        Err(err) => {
            eprintln!("Hiba: nem olvasható a mappa ({}): {err}", args.dir.display());
            return ExitCode::FAILURE;
        }
    };

    // 1. A cikkek listája és a létező slugok
    let mut files: Vec<PathBuf> = entries
        .filter_map(Result::ok)
        .map(|entry| entry.path())
        .filter(|path| path.extension().is_some_and(|ext| ext == "md"))
        .collect();
    files.sort();

    let valid_slugs: HashSet<String> = files
        .iter()
        .filter_map(|path| path.file_stem()?.to_str().map(str::to_string))
        .collect();

    // 2. Fájlok ellenőrzése
    let mut total_errors = 0;

    for file in &files {
        let errors = check_file(file, &valid_slugs);
        if !errors.is_empty() {
            total_errors += errors.len();
            println!("❌ {}", file.display());
            for err in errors {
                println!("   - {err}");
            }
        } else if !args.quiet {
            println!("✅ {}", file.display());
        }
    }

    println!("\nEllenőrizve: {} fájl, hibák száma: {total_errors}", files.len());

    if total_errors > 0 {
        ExitCode::FAILURE
    } else {
        ExitCode::SUCCESS
    }
}

fn check_file(path: &Path, valid_slugs: &HashSet<String>) -> Vec<String> {
    let mut errors = Vec::new();
    let Ok(content) = fs::read_to_string(path) else {
        errors.push("Nem olvasható a fájl.".to_string());
        return errors;
    };

    // A front matter a fájl elején, két --- sor között áll
    let Some((front_matter, body)) = content
        .strip_prefix("---")
        .and_then(|rest| rest.split_once("\n---"))
    else {
        errors.push("Hiányzik a front matter.".to_string());
        return errors;
    };

    // Egy mező értéke idézőjelek nélkül, pl. title: 'Cím' -> Cím
    let field = |key: &str| {
        front_matter.lines().find_map(|line| {
            let value = line.strip_prefix(key)?.strip_prefix(':')?.trim();
            Some(value.trim_matches(|c: char| c == '\'' || c == '"'))
        })
    };

    match field("title").map(|title| title.chars().count()) {
        None => errors.push("Hiányzik a title.".to_string()),
        Some(len) if len > 60 => errors.push(format!("A title túl hosszú: {len} karakter (max. 60).")),
        Some(_) => {}
    }

    match field("description").map(|desc| desc.chars().count()) {
        None => errors.push("Hiányzik a description.".to_string()),
        Some(len) if !(110..=160).contains(&len) => {
            errors.push(format!("A description {len} karakter (110–160 kell)."));
        }
        Some(_) => {}
    }

    if !field("date").is_some_and(|date| DATE_RE.is_match(date)) {
        errors.push("Hiányzik a date, vagy nem ÉÉÉÉ-HH-NN alakú.".to_string());
    }

    // h1 és belső hivatkozások a törzsben; a kódblokkok sorai nem számítanak
    let mut in_code_block = false;
    let mut has_h1 = false;
    for line in body.lines() {
        if line.starts_with("```") {
            in_code_block = !in_code_block;
            continue;
        }
        if in_code_block {
            continue;
        }
        has_h1 |= line.starts_with("# ");
        for caps in LINK_RE.captures_iter(line) {
            let slug = &caps[1];
            if !valid_slugs.contains(slug) {
                errors.push(format!("Törött belső hivatkozás: /{slug}"));
            }
        }
    }
    if has_h1 {
        errors.push("A törzsben h1 (# ) címsor van.".to_string());
    }

    errors
}

#[cfg(test)]
mod tests {
    use super::*;

    /// Ideiglenes fájlba írja a tartalmat, és lefuttatja rá a check_file-t.
    fn check(name: &str, content: &str) -> Vec<String> {
        let path = std::env::temp_dir().join(format!("blog-check-{name}.md"));
        fs::write(&path, content).unwrap();
        let slugs: HashSet<String> = ["letezo-cikk".to_string()].into();
        let errors = check_file(&path, &slugs);
        fs::remove_file(&path).ok();
        errors
    }

    const DESC: &str = "Ez egy elég hosszú leírás, amely ékezetes betűkkel együtt is a megengedett száztíz és százhatvan karakter közé esik, pont.";

    #[test]
    fn hibatlan_cikk() {
        let md = format!(
            "---\ntitle: 'Cím'\ndescription: '{DESC}'\ndate: '2027-01-20'\n---\n\nLásd [ezt](/letezo-cikk) és [kat](/category/php).\n\n```bash\n# megjegyzés\n// [név]: /slug \"cím\"\n```\n"
        );
        assert_eq!(check("ok", &md), Vec::<String>::new());
    }

    #[test]
    fn crlf_sorvegek() {
        let md = format!("---\r\ntitle: 'Cím'\r\ndescription: '{DESC}'\r\ndate: '2027-01-20'\r\n---\r\n\r\nSzöveg.\r\n");
        assert_eq!(check("crlf", &md), Vec::<String>::new());
    }

    #[test]
    fn hianyzo_front_matter() {
        assert_eq!(check("nofm", "# Cím\n"), vec!["Hiányzik a front matter."]);
    }

    #[test]
    fn hibas_mezok_h1_es_torott_link() {
        let md = "---\ntitle: 'Ez a cím bizony sokkal hosszabb a megengedett hatvan karakternél'\ndescription: 'Rövid'\ndate: '2027-1-20'\n---\n\n# Főcím\n\n[x](/nincs-ilyen) és\n\n[ref]: /masik-hianyzo \"cím\"\n";
        let errors = check("bad", md);
        assert!(errors[0].starts_with("A title túl hosszú"));
        assert_eq!(errors[1], "A description 5 karakter (110–160 kell).");
        assert!(errors[2].starts_with("Hiányzik a date"));
        assert_eq!(errors[3], "Törött belső hivatkozás: /nincs-ilyen");
        assert_eq!(errors[4], "Törött belső hivatkozás: /masik-hianyzo");
        assert!(errors[5].contains("h1"));
        assert_eq!(errors.len(), 6);
    }

    #[test]
    fn ekezetes_hossz_karakterben() {
        // 60 db „ő”: 120 bájt, de csak 60 karakter, tehát még jó
        let title = "ő".repeat(60);
        let md = format!("---\ntitle: '{title}'\ndescription: '{DESC}'\ndate: '2027-01-20'\n---\n");
        assert_eq!(check("utf8", &md), Vec::<String>::new());
    }
}
