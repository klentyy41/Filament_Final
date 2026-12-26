# Campus Events

Campus Events is a Filament 5 app for campus staff to schedule events, manage venues, and track registrations and check-ins.

| Assignment requirement | Implementation |
| --- | --- |
| At least 4 resources | Users, Venues, Events, and Registrations |
| Resource for the users table | Users manages staff accounts in Laravel's `users` table |
| At least 4 input types | Text Input, Textarea, Select, Radio, Toggle, Date Picker, and Date & Time Picker |
| At least 5 columns | Users has 6, Venues has 6, Events has 7, and Registrations has 6 |
| Resource relationships | Each event belongs to a venue and a staff organizer. Each registration belongs to an event. |

## Run locally

Use PHP 8.2 or newer with Composer and the Laravel extensions, including `intl`, `zip`, and PDO SQLite. On this computer, XAMPP provides PHP at `C:\xampp\php\php.exe`. Add its directory to your PowerShell session with `$env:Path = 'C:/xampp/php;' + $env:Path`.

For a fresh checkout, run the following commands. If Composer reports a missing extension, enable it in the `php.ini` used by your PHP CLI.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File
php artisan migrate
```

Create a staff account and start the app.

```powershell
php artisan make:filament-user
php artisan serve
```

Open [Campus Events](http://127.0.0.1:8000/admin). All Users accounts are staff accounts. Use Registrations for attendee records.

## Class demo

1. Create a venue with a room and capacity.
2. Create an event and select the venue and organizer.
3. Add a registration for the event, then edit it to check the attendee in.
4. Open Users to show the organizer's event count.

Run the test suite with `php artisan test`.
