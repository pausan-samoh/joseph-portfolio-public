# Joseph: King of Dreams

A Laravel portfolio demo of a theatre website with an interactive seat map. It includes a bilingual club timeline, a character guide, four seating sections, and a sample SQLite dataset. You can select available seats in the browser to preview the interaction.

## Run locally

Requires PHP 8.2 or later with PDO SQLite and Composer. Run these commands from this repository.

```sh
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

Open `http://127.0.0.1:8000`. From the home page, open the seat map, choose zone E or F, and select either the VIP or Standard section.

## Code tour

| Location | What to review |
| --- | --- |
| `routes/web.php` | Page routes and named seat section routes |
| `app/Http/Controllers/SeatController.php` | Laravel controller methods that load the pages and read the seat data |
| `resources/views/` | Blade templates, language controls, seat map interactions, and available and sold states |
| `database/` | Seat schema and repeatable demo data for both zones |

Run the framework tests with `php artisan test`.

This demo uses sample seat availability and CSS styling. Seat selection is a browser preview with no saved reservations or payment flow. The original theatre website was built for the English Drama Club at Walailak University.
