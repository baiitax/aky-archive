# Kano Archive

Kano Archive (AKY Archive) is a PHP website for presenting information about
Kano State, government projects, news, public activities, and related media. It
includes a public-facing archive and a separate administration area for managing
site content.

## Features

### Public site

- Homepage with featured and recent projects, news, press releases, council
  meetings, and governor visitations.
- Project tracker, category listings, project details, and project updates.
- News articles, press releases, council meetings, and governor visitation
  listings and detail pages.
- Governor and video galleries, weekly recap, and meeting downloads.
- Kano State background, local government areas, economy, culture, and tourism
  information.
- Search, sitemap, contact form, article likes, and gallery loading endpoints.

### Administration

The admin interface is under `/admin/`. It provides a login flow and pages for
managing news, projects, press releases, council meetings, visitations, galleries,
videos, users, contact messages, and analytics. Most management actions are
implemented in `admin/App/actions/`.

An administrator account is required to use protected pages. User records and
password hashes are deliberately not included in the sanitized SQL export; create
or restore administrator accounts through a trusted, private database setup
process.

## Technology

- PHP with the `mysqli` extension and PHP sessions.
- MySQL-compatible database. The SQL export was generated from MySQL 8 and uses
  MySQL 8 collations.
- Apache is suitable for the supplied XAMPP-style layout.
- Front-end styles, scripts, fonts, and vendor libraries are stored in `assets/`
  and `admin/assets/`. There is no root-level Composer/npm manifest or
  application build step; third-party front-end libraries are already present.

## Repository layout

| Path | Purpose |
| --- | --- |
| `index.php` and other root PHP files | Public pages and request endpoints |
| `admin/` | Login, protected admin pages, actions, and admin assets |
| `include/`, `includes/`, `init/` | Shared public templates, helpers, and database connections |
| `forms/` | Public form handlers, including contact submission |
| `sections/` | Reusable public page sections |
| `assets/` | Public CSS, JavaScript, images, and vendor libraries |
| `uploads/` | Runtime media uploaded through the admin; not tracked by Git |
| `akyarchi_kano.sanitized.sql` | Shareable, incomplete database export |

## Page and endpoint reference

The public pages are implemented as PHP files in the repository root:

| Area | Pages |
| --- | --- |
| Home and information | `index.php`, `about-kano.php`, `historical-background.php`, `local-government-areas.php`, `economy-and-investment.php`, `culture-and-tourism.php` |
| Governor | `meet-the-governor.php`, `governor-daily-routine.php`, `weekly-recap.php` |
| Projects | `project-tracker.php`, `projects-by-category.php`, `project-details.php`, `project-updates.php` |
| News | `news.php`, `news-details.php`, `like_article.php` |
| Public announcements | `press-releases.php`, `press-release-details.php` |
| Council | `council-meetings.php`, `council-meeting-details.php`, `council-demo.php`, `download-meeting.php` |
| Galleries and visitations | `governors-gallery.php`, `video-gallery.php`, `governor-visitations.php`, `visitation-details.php`, `view-image.php`, `load-more-gallery.php` |
| Contact and discovery | `Contact.php`, `search.php`, `sitemap.php` |

The site also has `404.php` and `500.php` error pages. The contact form handler
is `forms/contact.php`. Public pages share templates and helpers under `include/`
and connect to the database through the files under `init/` and `includes/`.

The admin login/entry flow starts at `admin/index.php` and
`admin/index-2.php`; authenticated pages and content-management actions are
under `admin/App/`. The admin includes forms for adding, editing, listing, and
viewing supported content, plus profile, user, message, settings, and analytics
pages. Access to these features depends on a complete database and valid admin
account.

## Local setup

1. Install PHP, Apache, and MySQL. Enable PHP's `mysqli` extension.
2. Put the repository in the web server's `htdocs/kanoarchieve` directory (for
   example, `C:\xampp\htdocs\kanoarchieve`).
3. Create the database and import a **complete, trusted database backup**. See
   [Database setup](#database-setup) before using the sanitized export.
4. Set the database environment variables for the PHP/Apache process:

   | Variable | Purpose |
   | --- | --- |
   | `DB_HOST` | MySQL server host |
   | `DB_USER` | MySQL account |
   | `DB_PASS` | MySQL account password |
   | `DB_NAME` | Database name |

   All connection files read these variables. If they are unset, legacy local
   defaults are used; depending on the entry point, the default database name is
   either `kano_archieve` or `akyarchi_kano`. Set `DB_NAME` explicitly so every
   part of the application uses the same database. Do not put production
   credentials in source control or a publicly served file.
5. Ensure the web server can write to `uploads/` and its subdirectories. The
   application creates upload subdirectories when needed.
6. Open `http://localhost/kanoarchieve/`. The admin entry point is
   `http://localhost/kanoarchieve/admin/`.

The shared public header currently constructs asset URLs using the
`/kanoarchieve/` path. If you deploy the application at a different URL path or
the web root, update that base URL in `include/header.php`.

## Database setup

The repository includes `akyarchi_kano.sanitized.sql`, which contains schema and
selected public content for these tables:

- `council_meetings`
- `governors_gallery`
- `governor_visitations`
- `ministries`
- `news_articles`
- `page_views`
- `page_visits`
- `press_releases`
- `projects`
- `video_gallery`

This export intentionally omits the `users`, `password_resets`,
`contact_messages`, `comments`, and `settings` tables, and omits the foreign-key
constraint that references `users`. Consequently, importing this file alone is
**not sufficient for a complete working installation**: admin authentication,
contact message handling, and any other code paths that use omitted tables need
those tables and appropriate data from a trusted private backup or a separately
prepared schema.

For a local database named `akyarchi_kano`, the sanitized export can be imported
through phpMyAdmin's **Import** page or with the MySQL client. For the latter,
create the database first, then run:

```sh
mysql -u root -p -e "CREATE DATABASE akyarchi_kano CHARACTER SET utf8mb4;"
mysql -u root -p akyarchi_kano < akyarchi_kano.sanitized.sql
```

These commands import only the sanitized, partial export. Do not import or
publish a private production dump to make the missing tables available.

## Media and uploads

Admin uploads are stored under `uploads/`; common categories include galleries,
meetings, news, press, projects, thumbnails, videos, and visitations. Uploads are
ignored by Git and are not included in the sanitized SQL file. Back up and deploy
media separately, and make sure the web server has write permission for the
upload directories. PHP's upload limits (`upload_max_filesize` and
`post_max_size`) must be large enough for the files you intend to accept.

## Deployment and operations

- Serve the site over HTTPS and use a dedicated database account with only the
  required privileges; do not use MySQL's `root` account in production.
- Supply database credentials through the hosting environment or a protected
  server configuration, never through a committed `.env` file.
- Restore the complete database and upload directory from trusted backups when
  migrating the site. The repository's sanitized export is not a full backup.
- Keep backups of the database and uploaded media, and do not expose database
  dumps, environment files, or uploaded administrative data through the web
  server.
- Confirm that the PHP version, MySQL version, upload limits, and filesystem
  permissions match the hosting environment before going live.

## Development notes

This repository has no automated test or build command configured. For a quick
PHP syntax check on Windows, run `php -l path\to\file.php` for each changed PHP
file. Changes to database-backed behavior should be checked against a local
database containing the tables required by that feature.

The original local database dump and the `uploads/` directory are intentionally
ignored by Git. `.gitignore` also excludes environment files and common local
artifacts.
