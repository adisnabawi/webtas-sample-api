# WEBTAS Sample API

Attendance API for the WEBTAS mobile app. Staff sign in, record **time in / time out** with their GPS position and an optional photo, browse their history, and download it as a PDF. The built mobile client ([webtas-app](https://github.com/adisnabawi/webtas-app), Framework7 + Vue) is bundled in [`public/mobile`](public/mobile); rebuild it there with `npm run deploy` in that project. The landing page at `/` links to the app and the API docs.

![Landing page](docs/screenshots/landing.png)

| Sign in | Home | History |
| :---: | :---: | :---: |
| ![Sign in](docs/screenshots/mobile-login.png) | ![Home](docs/screenshots/mobile-home.png) | ![History](docs/screenshots/mobile-history.png) |

Interactive API docs at `/docs/api` let you call each endpoint from the browser:

![API docs](docs/screenshots/api-docs.png)

## Stack

- PHP 8.4+ (tested on 8.6)
- Laravel 13
- MySQL (any database Laravel supports works)
- [Scramble](https://scramble.dedoc.co) for OpenAPI docs, generated from the code
- [mPDF](https://mpdf.github.io) for the PDF report
- PHP_CodeSniffer (PSR-12) for formatting

## Getting started

```bash
composer install
cp .env.example .env            # then set DB_* and GOOGLE_API_KEY
php artisan key:generate
php artisan migrate
php artisan db:seed             # optional: demo@example.com / password
php artisan storage:link        # serves uploaded attendance photos
php artisan serve
```

Open:

- `http://localhost:8000` for the landing page
- `http://localhost:8000/mobile/index.html` for the mobile client
- `http://localhost:8000/docs/api` for the API docs

The bundled mobile build calls the API on the same origin (`/api/`), so it works wherever this app is served without any configuration.

### Environment

Besides the standard Laravel keys, the app reads:

| Key | Purpose |
| --- | --- |
| `GOOGLE_API_KEY` | Google Maps Embed + Geocoding, used by `/maps` and `/api/places`. Restrict it by referrer/IP in the Google Cloud console. |
| `CORS_ALLOWED_ORIGINS` | Comma-separated origins allowed to call `/api/*`. Defaults to `*`. |
| `API_DOCS_PUBLIC` | Docs at `/docs/api` are on by default. Set to `false` to hide them outside `APP_ENV=local`; the landing page then hides its docs links. |
| `APP_TIMEZONE` | Defaults to `Asia/Kuala_Lumpur`. |

## API

Base URL: `/api`. Full request and response schemas are in the [API docs](#api-docs).

| Method | Path | Description |
| --- | --- | --- |
| `POST` | `/login` | Sign in with `email` and `password`. Returns the user and an API token in `data.token`. |
| `POST` | `/logout` | Revoke the token. |
| `GET` | `/profile` | Signed-in user. |
| `POST` | `/timein` | Record time in. If a record of the same `type` is open today, record time out instead. |
| `GET` | `/history` | Attendance history. Filters: `type`, `q`, `month` (Malay month name), `year`, `limit` (max 100). |
| `POST` | `/upload/image` | Attach an image to one of your own records (`id`, `image`). |
| `GET` | `/report/download` | Last 50 records as a PDF. |
| `GET` | `/report/{token}` | Sample staff report. Filter: `type` (1–4). |
| `GET` | `/kedatangan/{token}` | Sample attendance settings and the previous record. |
| `GET` | `/places?location=lat,lng` | Reverse geocode through Google. |

Send the token in an `Authorization: Bearer` header, as the mobile client does. A token in the URL ends up in server, proxy and browser logs.

For version 1 clients, the token can still be passed as the last path segment instead: `GET /logout/{token}`, `/profile/{token}`, `/history/{token}`, `/report/download/{token}`, and `POST /timein/{token}`. `/upload/image` and `/places` also accept it as a `token` field.

### API docs

The OpenAPI document is generated from the routes, validation rules and controller docblocks:

- UI with **Send API Request**: `/docs/api`
- Raw OpenAPI JSON: `/docs/api.json`
- Static file: `php artisan scramble:export`

To check that every endpoint documents cleanly, run `php artisan scramble:analyze`.

## Security notes

- API tokens are 64 random characters. Only their SHA-256 hash is stored, and they are hidden from every response except login.
- Login is rate-limited to 10 attempts a minute. Other endpoints are limited to 60 requests a minute.
- Every input is validated. Users can only attach images to their own records.
- Uploaded images get random file names and must be JPEG, PNG or GIF, up to 10 MB.
- Secrets are read through `config()`, never `env()`, so `php artisan config:cache` is safe in production.
- In production, set `APP_ENV=production` and `APP_DEBUG=false`.

> Upgrading from the Laravel 7 version: the `2026_12_05_000000_hash_user_tokens_and_add_indexes` migration revokes all existing tokens, so every user signs in once again.

## Development

```bash
composer test      # PHPUnit feature tests (in-memory SQLite, does not touch your database)
composer lint      # phpcs: report PSR-12 violations
composer format    # phpcbf: fix them automatically
```

`vendor/bin/phpcs` and `vendor/bin/phpcbf` pick up [`phpcs.xml`](phpcs.xml), so you can also run them directly or from your editor.

## License

MIT
