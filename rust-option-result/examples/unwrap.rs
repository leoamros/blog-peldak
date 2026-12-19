//! Mikor szabad .unwrap()-ot használni?
//! A cikk itt a `regex` csomagot említi; hogy ne kelljen függőség,
//! ugyanezt egy beégetett, biztosan helyes szám beolvasásával mutatom.

fn main() {
    // A programozó garantálja: a "8080" mindig érvényes u16.
    let default_port: u16 = "8080".parse().expect("érvényes port");
    println!("Alapértelmezett port: {default_port}");

    // Ha mégsem az, a program leáll, és az expect üzenetét írja ki:
    let broken: Option<u16> = None;
    let port = broken.expect("a portnak itt már meg kell lennie");
    println!("Ide nem jutunk el: {port}");
}

#[cfg(test)]
mod tests {
    #[test]
    #[should_panic(expected = "érvényes port")]
    fn expect_az_uzenetevel_all_le() {
        let _: u16 = "nyolcvan".parse().expect("érvényes port");
    }

    #[test]
    #[should_panic]
    fn unwrap_none_ra_panic() {
        let nothing: Option<&str> = None;
        nothing.unwrap();
    }
}
