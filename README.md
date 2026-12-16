# UniEvent

UniEvent is a university event portal where students create a profile, sign in, browse the campus event lineup, reserve a place, and download an entry ticket. Reservations are clash-aware: a student can only hold one event at a time when events overlap.

## Live Browser Demo

The full PHP/MySQL portal lives in this repository, but Vercel serves static files only. A browser-local version of the same experience is deployed for quick review:

- **Live demo:** <https://unievent-five.vercel.app>
- **Demo Student:** `DEMO/001/2026` / `Campus#Student2026`
- **Demo Leader:** `DEMO/002/2026` / `Campus#Leader2026`

The demo runs entirely in the browser and saves its state in `localStorage` under `unievent-demo-v1`. It contains fictional student records only. Passwords are salted and hashed with PBKDF2-SHA256 using the browser's Web Crypto API before being saved; this is a client-side demonstration of password sign-in, not production authentication. Any profile, reservation, or ticket created there stays on that device and never reaches the PHP app or a database. Use **Reset demo** in the dashboard sidebar or **Reset demo data** on the admin page to restore the seeded accounts, events, and reservations.

Older demo state from before passwords were added is reset automatically on first load, with a security-upgrade notice.

Because Vercel cannot execute PHP, the deployment publishes only the static demo, the shared design system, and a root redirect. `vercel.json` sends `/` to `/demo/`, and `.vercelignore` keeps PHP sources, `lib/`, `database.sql`, and local documentation out of the deployment. Host the PHP app on PHP-capable hosting for the real, database-backed portal.

## Features

- Student profile creation with server-side validation, duplicate detection, and password confirmation.
- Password sign-in using registration number and password, with secure hashing and generic error messages.
- Password policy requiring 12 to 200 characters, at least one letter and one number, and rejection of common password substrings. Argon2id is used when available; bcrypt-only servers enforce its 72-byte input limit.
- Sign-in throttling after repeated failed attempts, plus password rehashing when PHP's default algorithm changes.
- Dashboard listing every university event with date, time, venue, category, and live availability.
- Five seeded mock events, including two that deliberately overlap.
- Server-side clash prevention: overlapping events cannot both be reserved.
- Instant ticket generation with a unique ticket code and ownership checks.
- Native PDF ticket download plus a print-friendly ticket page.
- Admin overview of student profiles, the event lineup, reservation counts, and issued tickets.
- Responsive purple/orange design for desktop and mobile.
- Original local SVG artwork for event categories; no external image service is required.
- CSRF protection, prepared SQL statements, escaped output, security headers, and session hardening.

## Student Flow

1. Open the portal and choose **Create your student profile**.
2. Enter your name, registration number, email, course, year of study, and a password (at least 12 characters with a letter and a number). Confirm the password, then create the profile.
3. Once signed in, browse all events on the dashboard.
4. Select **Reserve spot** on an event. If it overlaps an event you already booked, the reservation is blocked and the clash is explained.
5. After a successful reservation, view the ticket and choose **Download PDF ticket** or **Print ticket**.

A student who returns later signs in again with the same registration number and password. Passwords are stored only as one-way hashes; UniEvent does not store or display the original password.

### Existing Profiles Without a Password

Profiles created before password sign-in was introduced keep their data but have no password hash. Those students must open **Set your password** on the sign-in page (`set_password.php`), verify their registration number and email address, and choose a password once. After that they sign in normally with their password, and their existing reservations and tickets remain intact.

## Mock Events

`database.sql` seeds five events using dates relative to the day it is imported:

| Event | Category | Schedule |
| --- | --- | --- |
| Tech Innovators Summit | Technology | Day 7, 09:00-12:00 |
| Entrepreneurship Bootcamp | Career | Day 7, 10:30-13:30 |
| Campus Sports Day | Sports | Day 14, 08:00-14:00 |
| Career & Internship Fair | Career | Day 21, 10:00-15:00 |
| Cultural Night | Entertainment | Day 28, 18:00-22:00 |

The first two events overlap on purpose, so the one-event-at-a-time rule can be tested immediately.

## Requirements

- PHP 8.1 or newer with the `mysqli` extension.
- MySQL 5.7+/8.0+ or MariaDB 10.4+.
- A web server such as Apache (XAMPP) or the PHP built-in server.

## Installation

1. Copy the `UniEvent` folder into your web root (for example `htdocs`).
2. Create a database connection file:
   - Copy `db_connect.example.php` to `db_connect.php`.
   - For local development, the default connection uses `127.0.0.1`, `root`, an empty password, and the `university_events` database. Override these with `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, `DB_DATABASE`, and `DB_SSL_MODE` as needed.
   - On your PHP host, set `DATABASE_URL` to the MySQL service URI in the host's secret environment-variable settings. Do not commit credentials or paste them into source files. A MySQL URL uses TLS by default; `ssl-mode=REQUIRED` explicitly requires encrypted transport. Set `DB_SSL_CA` to your provider's CA certificate file to also verify the server certificate.
3. Import `database.sql` with phpMyAdmin or the MySQL command line:
   - Create/select the target database first. For the Aiven service, use the `defaultdb` database from its service URI.
   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS university_events CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
   mysql -u root -p university_events < database.sql
   ```
   For Aiven, import into the already-selected `defaultdb` instead of `university_events`. The script creates the tables and mock events in the selected database. It is safe to import more than once. On an existing installation it adds the `password_hash` column and `auth_attempts` table without deleting student profiles.
4. Start Apache and MySQL, then open:
   ```text
   http://localhost/UniEvent/
   ```

Alternatively, run the PHP built-in server from the project folder:

```bash
php -S 127.0.0.1:8000
```

Then open `http://127.0.0.1:8000/` for the PHP portal or `http://127.0.0.1:8000/demo/` for the static demo. The PHP built-in server prioritizes `index.php` when a directory is requested, so the root keeps loading the database-backed portal.

## Connect the PHP App to Aiven MySQL

1. **Rotate any password shared in chat or committed to a file.** In Aiven, open the MySQL service and reset the `avnadmin` password (or create a separate database user). Use the new password for all steps below.
2. In the Aiven service's **Overview** or **Connection information**, note the host, port, username, and database name. Use the database name shown in the service URI, usually `defaultdb`. Keep the URI private.
3. **Allow network access.** In the Aiven service's networking settings, allow the public IP of the computer or PHP host that will connect. Prefer a specific IP or trusted network over allowing access from everywhere.
4. **Import the schema into `defaultdb`.** In MySQL Workbench, create a connection using Aiven's host, port, username, and new password; set the default schema to `defaultdb`, and set the SSL mode to **Require**. To verify the server certificate as well, download Aiven's CA certificate and configure Workbench to use it. Open `database.sql` in that connection and execute it. The script creates the app's tables in the selected database; it does not create or switch databases.

   Alternatively, from Windows Command Prompt (with the MySQL client installed), run this from the project folder, replacing the placeholders with values from Aiven:
   ```text
   mysql --host=YOUR_HOST --port=YOUR_PORT --user=YOUR_USER --password --ssl-mode=REQUIRED defaultdb < database.sql
   ```
   `--password` prompts for the password; do not put the password in the command.
5. **Configure the PHP runtime.** Set `DATABASE_URL` to the new Aiven service URI in the PHP host's secret/environment-variable settings. The URI should select `defaultdb` and include `ssl-mode=REQUIRED`. Alternatively, set `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, `DB_DATABASE=defaultdb`, and `DB_SSL_MODE=REQUIRED` individually. Set `DB_SSL_CA` to the downloaded CA certificate path if you want PHP to verify the server certificate. Restart the PHP/web process after changing environment variables.
6. Open the PHP app. If it reports a database connection failure, check the PHP host logs, confirm the values and `defaultdb` schema, and ensure the PHP host's outbound IP is allowed by Aiven.

Vercel only serves this repository's static demo; it does not run the PHP/MySQL app. To use Aiven from the real portal, deploy the PHP app on a PHP-capable host and configure the database secret there.

## Static Demo and Vercel Deployment

The Vercel project is connected to the `main` branch of the GitHub repository and redeploys automatically on every push. The static demo mirrors the main portal flow without PHP or MySQL:

- Sign in with either demo account and its password, click a demo account card to fill the form, or create a new browser-local profile with a password.
- New demo profiles are validated with the same 12-character password policy. Passwords are salted and hashed with PBKDF2-SHA256 (210,000 iterations) through Web Crypto before being stored in `localStorage`; plain-text passwords are never saved. Sign-in compares derived hashes in constant time. Because the code and data live in the browser, this demonstrates secure password handling but cannot provide real server-side access control.
- Browse the five upcoming events; Tech Innovators Summit and Entrepreneurship Bootcamp overlap on purpose.
- Reserve events with the same one-event-at-a-time clash blocking as the PHP portal.
- View a ticket, print it, or download a self-contained PDF generated in JavaScript.
- Open the read-only admin overview with totals, the event lineup, current reservation counts, and recent reservations.
- Reset the demo to restore the seeded accounts, events, and reservations.

Seeded demo state: Demo Student (`DEMO/001/2026` / `Campus#Student2026`) holds a ticket for Tech Innovators Summit, and Demo Leader (`DEMO/002/2026` / `Campus#Leader2026`) holds one for Campus Sports Day. Signing in as Demo Student therefore shows Entrepreneurship Bootcamp locked by a clash straight away.

To test the Vercel routing locally, run the PHP built-in server from the project folder and open `http://127.0.0.1:8000/index.html`; that fallback page redirects to `./demo/`. Vercel itself applies the redirects in `vercel.json`.

## Project Structure

```text
UniEvent/
|-- index.php              Student sign-in page
|-- login.php              Sign-in handler with password verification and throttling
|-- register.php           Student profile creation
|-- set_password.php       One-time password setup for older profiles
|-- dashboard.php          Event lineup, clash states, and ticket sidebar
|-- enroll.php             Reservation and clash enforcement
|-- ticket.php             Ticket preview, print view, and PDF download
|-- admin.php              Admin overview
|-- logout.php             Session sign-out
|-- includes.php           Shared session, auth, CSRF, formatting, and layout
|-- assets/events/         Original category illustrations for event cards
|-- lib/ticket_pdf.php     Self-contained PDF ticket generator
|-- database.sql           Schema, mock events, and legacy data migration
|-- style.css              Portal design system and responsive/print styles
|-- script.js              Enrollment dialog, password visibility, and print action
|-- db_connect.example.php Database connection template
|-- demo/
|   |-- index.html         Static demo shell
|   |-- app.js             Demo state, PBKDF2 password flow, routing, clash logic, and PDF generator
|   `-- demo.css           Demo-only UI additions
|-- index.html             Root redirect fallback for static hosting
|-- vercel.json            Vercel redirects from / and /demo to /demo/
`-- .vercelignore          Excludes PHP sources from the static deployment
```

## Database Notes

Import `database.sql` into the database configured by `DATABASE_URL` (or `DB_DATABASE`). The portal uses four tables:

- `students` - one row per student profile, including the `password_hash` column (NULL only for older profiles that have not set a password yet).
- `events` - the published event lineup.
- `event_registrations` - reservations, unique per student and event, each with a ticket code.
- `auth_attempts` - failed sign-in and password-setup attempts used for rate limiting.

If an older installation has a `registrations` table, `database.sql` copies those student profiles into `students` without deleting the legacy table or its data. Migrated and other older profiles keep their reservations, receive a NULL `password_hash`, and set a password once through `set_password.php` before signing in.

## Security and Production Notes

This project is a university practical/demo build. Before using it in production:

- Add authentication for the admin area. `admin.php` is currently public.
- Implement a verified account-recovery flow (for example, email-based password reset) and verify that email addresses belong to the student. The one-time password setup page relies on matching a registration number and email already on file.
- Serve the site over HTTPS and review session/cookie settings for your host. Secure cookies and HSTS are enabled automatically when PHP detects HTTPS.
- Review rate-limit thresholds for your environment. The portal allows 8 failed attempts per registration number or IP address in a 15-minute window for sign-in and password setup.
- Add audit logging and monitoring for sign-in and reservation attempts.
- Change the seeded demo accounts immediately or remove them before handling real student records.
- Keep the public static demo separate from real student data. It runs entirely in the browser and does not authenticate against the PHP portal; its PBKDF2 password checks are a client-side demonstration, not server-enforced security.

## Technologies

- PHP (mysqli, sessions)
- MySQL / MariaDB
- HTML5, CSS3, JavaScript
- Native PDF generation (no external PDF library)
- Static browser demo using `localStorage` and Web Crypto PBKDF2-SHA256, deployed on Vercel
