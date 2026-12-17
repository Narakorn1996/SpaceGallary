# The Space — CodeIgniter 4

Serve only `public/` at the root of a dedicated host. Never expose the repository root, prototype directories or writable storage. The PHP development server is for local use only.

## Local Docker on Windows

The existing Apache host also serves [the project under php8.local](http://php8.local/SpaceGallary/public/). The local host and script path select the matching base URL in `app/Config/App.php`. Apache's worker account must have write access to the project's `writable/` runtime directories. Recheck ownership if the bind mount is recreated. Keep non-public project files inaccessible from the web.

Run from the repository root using the local PHP 8.3 image `docker-apache-php8:latest` and the official `composer:2` image. The optional `-Image` parameter selects another compatible PHP CLI image with intl, mbstring and curl.

```powershell
.\CI4.bat install
.\CI4.bat test
.\CI4.bat serve
```

Open http://localhost:8080/ or http://localhost:8080/backend/login. Stop with Ctrl+C. Refresh after editing views or assets. Restart the separate static demo to export updated copies.

## Native PHP

Use PHP 8.3 with intl, mbstring, curl and Composer 2. Run `composer install`, `composer test` and `php spark serve`. Run tests in a disposable checkout without real credentials, sessions or customer data. Docker test uses a separate temporary copy.

## Back Office

Copy `env` to `.env` only if the latter does not exist. Configure `app.baseURL` with a trailing slash, `SPACE_ADMIN_USER` and `SPACE_ADMIN_HASH`. Use a password hash from PHP's `password_hash` with PASSWORD_DEFAULT. Quote the hash in single quotes. Keep the password and hash private. The login stays locked when either setting is missing.

To generate a hash locally in an interactive terminal with input hidden, run the following command, type the password, then press Enter.

```powershell
.\CI4.bat hash
```

The session filter protects all 14 backend pages and demo settings. Login and logout require CSRF tokens. This single administrator account is for the transition. Multi-user roles, database persistence, uploads and live transactions remain separate work. Use HTTPS and secure cookies before deployment.

## Source layout

The application root, `frontend/index.html` and `index.html` call `Home::index()` directly and render `app/Views/storefront/index.php`. The homepage uses the CI4 base URL for relative assets and links. Static exports use `./` for the base.

- `app/Config/SitePages.php` lists allowed pages. `app/Config/Routes.php` maps existing HTML URLs to the controller. Auto-routing stays off.
- Edit `app/Views/storefront/`, `app/Views/backend/`, `app/Views/components/` and `public/assets/` directly. These are versioned sources. Composer never regenerates them. The optional static demo and UAT exporters reject dynamic PHP except the known logout include, which is omitted from static output.
- Login, logout, controllers and filters live directly in `app/`. Legacy directories, the prototype PHP API and the placeholder Shopify client are excluded from the web root.
- Browser data is origin-specific. A different host or port starts with separate localStorage and IndexedDB data. No existing customer or demo data is migrated automatically.
