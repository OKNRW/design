# Login

Anmeldefeld für WordPress auf einer eigenen Seite.

- Weiße Karte mit zwei Feldern, „Angemeldet bleiben“, Button „Anmelden“ und Link „Passwort vergessen“.
- Die Fehlermeldung steht über den Feldern und nennt nicht, welche der beiden Angaben falsch war.
- Wer schon angemeldet ist, sieht statt des Formulars den Namen, den Weg ins Dashboard und „Abmelden“.
- Das Formular sendet an `wp-login.php`; der bisherige Zugang bleibt erhalten. Ohne JavaScript bedienbar.
- Auf der Website als Shortcode `[ok_login]` (`wordpress/oknrw-child/inc/anmeldung.php`), mit `ziel="/intern/"` für ein anderes Ziel nach der Anmeldung.

Tokens: `bg-base`, `border-subtle`, `radius-lg`, `text-success`, `space-4` bis `space-8`.

Klassen: `ok-login`, `ok-login__aktionen`, `ok-login__status`; dazu `ok-field`, `ok-label`, `ok-input`, `ok-choice`, `ok-btn`, `ok-link`, `ok-alert`.
