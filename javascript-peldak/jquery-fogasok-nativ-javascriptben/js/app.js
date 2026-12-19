// A cikk <script src="/js/app.js" defer> sorához: defer-rel a DOM már kész, amikor ez lefut.
naplo("k-defer").log("app.js (defer) lefutott, readyState:", document.readyState, "| #menu megvan:", document.querySelector("#menu") !== null);
