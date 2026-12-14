# UniEvent

UniEvent is a university event portal where students create a profile, sign in, browse the campus event lineup, reserve a place, and download an entry ticket. Reservations are clash-aware: a student can only hold one event at a time when events overlap.

## Live Browser Demo

The full PHP/MySQL portal lives in this repository, but Vercel serves static files only. A browser-local version of the same experience is deployed for quick review:

- **Live demo:** <https://unievent-five.vercel.app>
- **Demo Student:** `DEMO/001/2026` / `demo.student@university.ac.ke`
- **Demo Leader:** `DEMO/002/2026` / `demo.leader@university.ac.ke`

The demo runs entirely in the browser and saves its state in `localStorage` under `unievent-demo-v1`. It contains fictional student records only. Any profile, reservation, or ticket created there stays on that device and never reaches the PHP app or a database. Use **Reset demo** in the dashboard sidebar or **Reset demo data** on the admin page to restore the seeded accounts, events, and reservations.

Because Vercel cannot execute PHP, the deployment publishes only the static demo, the shared design system, and a root redirect. `vercel.json` sends `/` to `/demo/`, and `.vercelignore` keeps PHP sources, `lib/`, `database.sql`, and local documentation out of the deployment. Host the PHP app on PHP-capable hosting for the real, database-backed portal.

## Features

- Student profile creation with server-side validation and duplicate detection.
- Passwordless student sign-in using registration number and email.
- Dashboard listing every university event with date, time, venue, category, and live availability.
- Five seeded mock events, including two that deliberately overlap.
- Server-side clash prevention: overlapping events cannot both be reserved.
- Instant ticket generation with a unique ticket code and ownership checks.
- Native PDF ticket download plus a print-friendly ticket page.
- Admin overview of student profiles, the event lineup, reservation counts, and issued tickets.
- Responsive purple/orange design for desktop and mobile.
- CSRF protection, prepared SQL statements, escaped output, and session hardening.

## Student Flow

1. Open the portal and choose **Create your student profile**.
2. Enter your name, registration number, email, course, and year of study.
3. Once signed in, browse all events on the dashboard.
4. Select **Reserve spot** on an event. If it overlaps an event you already booked, the reservation is blocked and the clash is explained.
5. After a successful reservation, view the ticket and choose **Download PDF ticket** or **Print ticket**.

A student who returns later can sign in again with the same registration number and email.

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
   - Set your database host, username, password, and database name.
3. Import `database.sql` with phpMyAdmin or the MySQL command line:
   ```bash
   mysql -u root -p < database.sql
   ```
   The script creates the `university_events` database, tables, and mock events. It is safe to import more than once.
4. Start Apache and MySQL, then open:
   ```text
   http://localhost/UniEvent/
   ```

Alternatively, run the PHP built-in server from the project folder:

```bash
php -S 127.0.0.1:8000
```

Then open `http://127.0.0.1:8000/` for the PHP portal or `http://127.0.0.1:8000/demo/` for the static demo. The PHP built-in server prioritizes `index.php` when a directory is requested, so the root keeps loading the database-backed portal.

## Static Demo and Vercel Deployment

The Vercel project is connected to the `main` branch of the GitHub repository and redeploys automatically on every push. The static demo mirrors the main portal flow without PHP or MySQL:

- Sign in with either demo account, use one-click demo sign-in, or create a new browser-local profile.
- Browse the five upcoming events; Tech Innovators Summit and Entrepreneurship Bootcamp overlap on purpose.
- Reserve events with the same one-event-at-a-time clash blocking as the PHP portal.
- View a ticket, print it, or download a self-contained PDF generated in JavaScript.
- Open the read-only admin overview with totals, the event lineup, current reservation counts, and recent reservations.
- Reset the demo to restore the seeded accounts, events, and reservations.

Seeded demo state: Demo Student holds a ticket for Tech Innovators Summit, and Demo Leader holds one for Campus Sports Day. Signing in as Demo Student therefore shows Entrepreneurship Bootcamp locked by a clash straight away.

To test the Vercel routing locally, run the PHP built-in server from the project folder and open `http://127.0.0.1:8000/index.html`; that fallback page redirects to `./demo/`. Vercel itself applies the redirects in `vercel.json`.

## Project Structure

```text
UniEvent/
|-- index.php              Student sign-in page
|-- login.php              Sign-in handler
|-- register.php           Student profile creation
|-- dashboard.php          Event lineup, clash states, and ticket sidebar
|-- enroll.php             Reservation and clash enforcement
|-- ticket.php             Ticket preview, print view, and PDF download
|-- admin.php              Admin overview
|-- logout.php             Session sign-out
|-- includes.php           Shared session, auth, CSRF, formatting, and layout
|-- lib/ticket_pdf.php     Self-contained PDF ticket generator
|-- database.sql           Schema, mock events, and legacy data migration
|-- style.css              Portal design system and responsive/print styles
|-- script.js              Enrollment dialog and print action
|-- db_connect.example.php Database connection template
|-- demo/
|   |-- index.html         Static demo shell
|   |-- app.js             Demo state, routing, clash logic, and PDF generator
|   `-- demo.css           Demo-only UI additions
|-- index.html             Root redirect fallback for static hosting
|-- vercel.json            Vercel redirects from / and /demo to /demo/
`-- .vercelignore          Excludes PHP sources from the static deployment
```

## Database Notes

The portal uses three tables:

- `students` - one row per student profile.
- `events` - the published event lineup.
- `event_registrations` - reservations, unique per student and event, each with a ticket code.

If an older installation has a `registrations` table, `database.sql` copies those student profiles into `students` without deleting the legacy table or its data. Existing profiles can sign in with the same registration number and email.

## Security and Production Notes

This project is a university practical/demo build. Before using it in production:

- Add authentication for the admin area. `admin.php` is currently public.
- Replace passwordless sign-in with a verified authentication method (password hashing, university SSO, or email magic links).
- Serve the site over HTTPS and review session/cookie settings for your host.
- Add rate limiting and audit logging for sign-in and reservation attempts.
- Consider verification that the email address belongs to the student.
- Keep the public static demo separate from real student data. It runs entirely in the browser and does not authenticate against the PHP portal.

## Technologies

- PHP (mysqli, sessions)
- MySQL / MariaDB
- HTML5, CSS3, JavaScript
- Native PDF generation (no external PDF library)
- Static browser demo using `localStorage`, deployed on Vercel
