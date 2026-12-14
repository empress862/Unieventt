<?php
require_once __DIR__ . '/includes.php';

$student = current_student($conn);

$totalStudents = 0;
$totalEvents = 0;
$totalTickets = 0;

$result = $conn->query('SELECT COUNT(*) AS total FROM students');
if ($result) {
    $totalStudents = (int) $result->fetch_assoc()['total'];
    $result->free();
}

$result = $conn->query('SELECT COUNT(*) AS total FROM events');
if ($result) {
    $totalEvents = (int) $result->fetch_assoc()['total'];
    $result->free();
}

$events = [];
$result = $conn->query(
    'SELECT e.*, COUNT(er.id) AS registrations
     FROM events e
     LEFT JOIN event_registrations er ON er.event_id = e.id
     GROUP BY e.id
     ORDER BY e.event_date ASC, e.start_time ASC'
);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
    $result->free();
}

$reservations = [];
$result = $conn->query(
    'SELECT
         er.ticket_code,
         er.registered_at,
         s.student_name,
         s.registration_number,
         s.email,
         e.title,
         e.category,
         e.event_date,
         e.start_time,
         e.end_time,
         e.venue
     FROM event_registrations er
     INNER JOIN students s ON s.id = er.student_id
     INNER JOIN events e ON e.id = er.event_id
     ORDER BY er.registered_at DESC, er.id DESC'
);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }
    $result->free();
}

$totalTickets = count($reservations);

$navLinks = $student
    ? [
        ['label' => 'My dashboard', 'href' => 'dashboard.php'],
        ['label' => 'Log out', 'href' => 'logout.php'],
    ]
    : [
        ['label' => 'Student sign in', 'href' => 'index.php', 'primary' => true],
    ];

page_start(
    'Admin overview',
    'An overview of students, the university event lineup, and issued UniEvent tickets.',
    $navLinks,
    $student ? 'dashboard.php' : 'index.php',
    'admin-page'
);
?>
<main class="container admin-main" id="main-content">
    <div class="admin-heading">
        <div class="admin-intro">
            <span class="eyebrow">Admin overview</span>
            <h1>Event operations at a glance.</h1>
            <p class="page-subtitle">Students, events and issued tickets across the UniEvent portal, all in one place.</p>
        </div>
        <div class="admin-heading-actions">
            <a class="btn btn-ghost btn-sm" href="<?= $student ? 'dashboard.php' : 'index.php' ?>">
                <?= $student ? 'Open student portal' : 'Open sign in' ?>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"></path>
                    <path d="m13 6 6 6-6 6"></path>
                </svg>
            </a>
        </div>
    </div>

    <section class="stats-grid admin-stats" aria-label="Portal totals">
        <article class="stat-card">
            <span class="stat-icon stat-icon--purple" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </span>
            <span class="stat-copy">
                <span class="stat-value"><?= $totalStudents ?></span>
                <span class="stat-label">Student <?= $totalStudents === 1 ? 'profile' : 'profiles' ?></span>
                <span class="stat-detail">Registered in the portal</span>
            </span>
        </article>

        <article class="stat-card">
            <span class="stat-icon stat-icon--orange" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                    <path d="M16 2v4"></path>
                    <path d="M8 2v4"></path>
                    <path d="M3 10h18"></path>
                </svg>
            </span>
            <span class="stat-copy">
                <span class="stat-value"><?= $totalEvents ?></span>
                <span class="stat-label"><?= $totalEvents === 1 ? 'Event' : 'Events' ?> published</span>
                <span class="stat-detail">In the current lineup</span>
            </span>
        </article>

        <article class="stat-card">
            <span class="stat-icon stat-icon--green" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 7V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path>
                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>
                    <path d="M8 12h8"></path>
                    <path d="M12 8v8"></path>
                </svg>
            </span>
            <span class="stat-copy">
                <span class="stat-value"><?= $totalTickets ?></span>
                <span class="stat-label"><?= $totalTickets === 1 ? 'Ticket' : 'Tickets' ?> issued</span>
                <span class="stat-detail">Across all events</span>
            </span>
        </article>
    </section>

    <section class="admin-section" aria-labelledby="lineup-heading">
        <div class="section-head">
            <div>
                <h2 id="lineup-heading">Event lineup</h2>
                <p>Every event published to students, with its current reservation count.</p>
            </div>
            <span class="count-pill"><?= $totalEvents ?> <?= $totalEvents === 1 ? 'event' : 'events' ?></span>
        </div>

        <div class="table-card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Event</th>
                            <th scope="col">Category</th>
                            <th scope="col">Schedule</th>
                            <th scope="col">Venue</th>
                            <th scope="col">Attending</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($events): ?>
                            <?php foreach ($events as $event): ?>
                                <tr>
                                    <td class="cell-name" data-label="Event"><?= e($event['title']) ?></td>
                                    <td data-label="Category"><span class="tag <?= e(category_class($event['category'])) ?>"><?= e($event['category']) ?></span></td>
                                    <td data-label="Schedule">
                                        <span class="cell-stack">
                                            <strong><?= e(format_event_date($event['event_date'], 'D, j M Y')) ?></strong>
                                            <small><?= e(format_event_time($event['start_time'], $event['end_time'])) ?></small>
                                        </span>
                                    </td>
                                    <td data-label="Venue"><?= e($event['venue']) ?></td>
                                    <td data-label="Attending">
                                        <span class="count-badge"><?= (int) $event['registrations'] ?> <?= (int) $event['registrations'] === 1 ? 'student' : 'students' ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr class="empty-row">
                                <td colspan="5" class="empty-cell">
                                    <div class="empty-state">
                                        <span class="empty-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 5h16v14H4z"></path>
                                                <path d="M4 9h16"></path>
                                                <path d="M8 13h8"></path>
                                            </svg>
                                        </span>
                                        <h3>No events published</h3>
                                        <p>Add events to the database and they will appear in the lineup.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="admin-section" aria-labelledby="reservations-heading">
        <div class="section-head">
            <div>
                <h2 id="reservations-heading">Recent reservations</h2>
                <p>The latest tickets issued to students, newest first.</p>
            </div>
            <span class="count-pill"><?= $totalTickets ?> <?= $totalTickets === 1 ? 'ticket' : 'tickets' ?></span>
        </div>

        <div class="table-card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Student</th>
                            <th scope="col">Registration number</th>
                            <th scope="col">Event</th>
                            <th scope="col">Ticket code</th>
                            <th scope="col">Reserved</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($reservations): ?>
                            <?php foreach ($reservations as $reservation): ?>
                                <tr>
                                    <td class="cell-name" data-label="Student">
                                        <span class="cell-stack">
                                            <strong><?= e($reservation['student_name']) ?></strong>
                                            <small><?= e($reservation['email']) ?></small>
                                        </span>
                                    </td>
                                    <td data-label="Registration number"><span class="reg-code"><?= e($reservation['registration_number']) ?></span></td>
                                    <td data-label="Event">
                                        <span class="cell-stack">
                                            <strong><?= e($reservation['title']) ?></strong>
                                            <small><?= e(format_event_date($reservation['event_date'], 'D, j M Y')) ?> &middot; <?= e(format_time($reservation['start_time'])) ?></small>
                                        </span>
                                    </td>
                                    <td data-label="Ticket code"><span class="reg-code"><?= e($reservation['ticket_code']) ?></span></td>
                                    <td data-label="Reserved"><?= e(format_registered_at($reservation['registered_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr class="empty-row">
                                <td colspan="5" class="empty-cell">
                                    <div class="empty-state">
                                        <span class="empty-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 7V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path>
                                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>
                                                <path d="M8 12h8"></path>
                                            </svg>
                                        </span>
                                        <h3>No reservations yet</h3>
                                        <p>Tickets will appear here as soon as students reserve an event.</p>
                                        <a class="btn btn-primary btn-sm" href="<?= $student ? 'dashboard.php' : 'index.php' ?>">Open the student portal</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>
<?php page_end(); ?>
