function browserDetect() {
    let userAgent = navigator.userAgent;

    if (userAgent.match(
            /UBrowser|firefox|fxios|opr|UCBrowser|VivoBrowser|MiuiBrowser|Vivaldi|Yowser|YaBrowser|SamsungBrowser|DuckDuckGo|HeyTapBrowser|RealmeBrowser/i
        )) {
        alert(
            "Untuk mengakses aplikasi ini harus menggunakan aplikasi google chrome atau update versi dari google chrome!"
        );
        location.reload();
    }
}

$(document).ready(function() {
    browserDetect();
});
