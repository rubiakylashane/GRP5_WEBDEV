# Ukay Ukay – PHP Frontend

Ang frontend ng E_Commerce_Ukay_Repo, ginawang PHP.

## Ano ang nagbago
- Lahat ng `.html` pages ay `.php` na (`index.php`, `login.php`, `checkout.php`, ...).
- Lahat ng link papunta sa `*.html` ay ginawang `*.php` (sa pages at sa `js/app.js`).
- May `includes/config.php` na naka-require sa taas ng bawat page.
- May `public/proxy.php` na nagpapasa ng `/api/*` at product images papunta sa Java backend, para gumana ang `app.js` nang walang binabago.

## Paano i-run
1. I-run muna ang Java backend (nasa orihinal na repo, folder na `backend`):
   `./mvnw spring-boot:run`  → tatakbo sa http://localhost:8080 (kailangan ng MySQL, database `group6_ecommerce`)
2. I-run ang PHP frontend (kailangan ng PHP 8+ na may cURL extension):
   ```
   php -S localhost:8000 -t public public/router.php
   ```
3. Buksan ang http://localhost:8000

Kung iba ang address ng backend:
`JAVA_BACKEND_URL=http://localhost:9090 php -S localhost:8000 -t public public/router.php`

## Sa XAMPP / Apache
Ilagay ang `public/` bilang document root (virtual host) o i-copy ang laman nito sa `htdocs/`, at ang `includes/` sa isang level sa itaas. Naka-enable dapat ang `mod_rewrite` at `curl`.
Dapat nasa ROOT ng domain ang site (hal. `http://localhost/`, hindi `http://localhost/ukay/`) dahil absolute ang mga path na `/css/...`, `/js/...`, `/api/...`.

## Mahalaga
- Naka-JavaScript pa rin ang logic (login/JWT, cart, orders) at Java backend pa rin ang database/API. Wala pang PHP backend.
- Kung gusto mong PHP + MySQL na rin ang backend, hiwalay na trabaho iyon.
