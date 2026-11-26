# Dynamic Portfolio

A Laravel 13 portfolio with a responsive public site, an administrator-only dashboard, and a published blog.

## Local setup

Requirements: PHP 8.5 with `pdo_mysql`, Composer, and MySQL. The application serves its CSS and JavaScript from `public/assets`, so Node.js/npm are not required.

1. Create a UTF-8 MySQL database:

   ```sql
   CREATE DATABASE portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match your local MySQL account. The checked-in local `.env` uses `portfolio`, `root`, and a blank password as editable local defaults; do not use those defaults in production.
3. Install dependencies and initialize the application:

   ```sh
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

4. Create the first admin interactively. The password is prompted securely and must be at least 12 characters:

   ```sh
   php artisan admin:create admin@example.com
   ```

5. Start the development server:

   ```sh
   composer run dev
   ```

Administrator registration is intentionally disabled. Sign in at `/admin/login`; non-admin accounts cannot access `/admin/*`.

## Features

- The home page reads site identity, hero/about/contact details, skills, projects, and recent published articles from the database.
- The public site supports Bengali and English. Visitors can switch languages, and first visits follow the browser language; the selection is remembered in the session.
- Admins can enter Bengali and English versions of site settings, projects, skills, and rich-text blog posts. Missing translations fall back to English.
- `php artisan db:seed` adds Joy Dey's supplied profile, project examples, and starter skills, including Bootstrap. It fills missing profile fields and Bengali translations but preserves customized content; edit or remove seeded content from the admin panel.
- The contact form validates and stores messages; submissions are rate limited.
- Administrators can manage settings, projects, skills, contact messages, and blog posts.
- Blog posts support drafts and publication, paginated public listings, UTF-8/Bangla text with a bundled Noto Sans Bengali fallback, Quill headings H1-H6, lists, links, uploaded images with alignment controls, and uploaded PDF links.
- Blog HTML is sanitized server-side before storage and only sanitized content is rendered as HTML. Uploads use randomized public-disk paths and are validated by type and size.
- Admin forms use Laravel CSRF protection, validation, parameterized Eloquent queries, and auth/admin middleware.

## Tests

Run the PHPUnit suite with:

```sh
php artisan test
```

The test environment uses in-memory SQLite and therefore also needs PHP's `pdo_sqlite` extension. The application runtime uses MySQL via `.env`.
