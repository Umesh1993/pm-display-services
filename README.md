# PM Display Services: website and admin panel

Laravel 12, MySQL 8, Blade, Tailwind CSS. Compiled CSS and JS are already in `public/build`.

**Status:** PHP files pass a syntax check. The app has not been run or tested end to end, because
Composer packages could not be downloaded where it was built. Run the tests below first.

## Requirements
PHP 8.2+ (8.3 recommended) with mbstring, xml, curl, mysql, gd (with WebP), exif, zip · Composer 2 · MySQL 8

## Local setup
```bash
composer install
cp .env.example .env              # set DB_USERNAME, DB_PASSWORD, APP_URL, ADMIN_EMAIL, ADMIN_PASSWORD
php artisan key:generate
mysql -u root -p -e "CREATE DATABASE pm_display CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan migrate --seed        # prints the admin password if ADMIN_PASSWORD is empty
php artisan storage:link
php artisan serve
```
Website: http://localhost:8000 · Admin: http://localhost:8000/admin/login

For local testing set `APP_URL=http://localhost:8000` so uploaded images load.

## Tests (use SQLite in memory, needs the pdo_sqlite extension)
```bash
php artisan test
```

## First things to do in the admin panel
1. Website Settings: logo, favicon, phone, WhatsApp, email, address, map.
2. Projects: add a project, save, then drag in photos.
3. Gallery: bulk upload photos and tick "Show in home gallery preview".
4. Home Banner: add a wide photo or a short muted video.
5. Videos, Testimonials (only real customer reviews), Social Media, SEO Settings.

## Production
- `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://yourdomain.com`, real `MAIL_*` settings.
- `composer install --no-dev --optimize-autoloader && php artisan migrate --force && php artisan db:seed --force && php artisan storage:link && php artisan optimize`
- Run a queue worker (enquiry emails): `php artisan queue:work` under Supervisor.
- AWS S3 and CloudFront: `MEDIA_DISK=s3`, `AWS_BUCKET`, `AWS_DEFAULT_REGION`, `AWS_URL=https://<cloudfront-domain>`.
  Keep the bucket private and let CloudFront read it with Origin Access Control. Test one upload before going live.
- Uploads: set PHP `upload_max_filesize=100M`, `post_max_size=120M` and Nginx `client_max_body_size 120M`.
- Larger videos are better added as YouTube links. Uploaded videos are not compressed.
- Set PHP `memory_limit=256M` for large photos.
- Back up the database and `storage/app`.

## API
Base `/api/v1`. Public: `public/{home,about,categories,services,projects,projects/{slug},gallery,videos,testimonials,contact}`,
`POST public/enquiries`. Admin: `POST auth/login` returns a token; send `Authorization: Bearer <token>` to
`admin/dashboard`, `admin/enquiries`, `admin/{module}`. Update is `POST admin/{module}/{id}`.

## Where things live
- `config/admin.php`: every admin module and its fields
- `app/Services`, `app/Repositories`: business logic
- `resources/views/site`: public pages · `resources/css/app.css`: design

## Not included
Online booking and payment, a second language, automatic video compression, two-factor login, password reset by email.
