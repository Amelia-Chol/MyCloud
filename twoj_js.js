function myLoadHeader() {
    $(document).ready(function() {
        $('#myHeader').load("header.php");

        $.post("zapisz_goscia.php", {
            ekran: screen.width + "x" + screen.height,
            okno: window.innerWidth + "x" + window.innerHeight,
            kolory: screen.colorDepth,
            cookies: navigator.cookieEnabled ? "TAK" : "NIE",
            java: (typeof navigator.javaEnabled === "function" && navigator.javaEnabled()) ? "TAK" : "NIE",
            jezyk: navigator.language || navigator.userLanguage || "brak"
        }, function(odpowiedz) {
            if (odpowiedz.trim() === "OK" && window.location.pathname.includes("goscie.php")) {
                location.reload();
            }
        });
    });
}