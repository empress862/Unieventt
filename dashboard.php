<?php
require_once __DIR__ . '/includes.php';

$student = require_student($conn);
$flash = flash_get();

$events = [];
$eventResult = $conn->query('SELECT * FROM events ORDER BY event_date ASC, start_time ASC');
if ($eventResult) {
    while ($row = $eventResult->fetch_assoc()) {
        $events[] = $row;
    }
    $eventResult->free();
}

$registrations = [];
$stmt = $conn->prepare(
    'SELECT er.ticket_code, er.registered_at, e.*
     FROM event_registrations er
     INNER JOIN events e ON e.id = er.event_id
     WHERE er.student_id = ?
     ORDER BY e.event_date ASC, e.start_time ASC'
);
$stmt->bind_param('i', $student['id']);
$stmt->execute();
$registrationResult = $stmt->get_result();
while ($row = $registrationResult->fetch_assoc()) {
    $registrations[] = $row;
}
$registrationResult->free();
$stmt->close();

$registrationsByEvent = [];
foreach ($registrations as $registration) {
    $registrationsByEvent[(int) $registration['id']] = $registration;
}

$conflicts = [];
foreach ($events as $event) {
    if (isset($registrationsByEvent[(int) $event['id']])) {
        continue;
    }

    foreach ($registrations as $registration) {
        if (events_overlap($event, $registration)) {
            $conflicts[(int) $event['id']] = $registration;
            break;
        }
    }
}

$now = time();
$upcomingEvents = array_values(array_filter(
    $events,
    static function (array $event) use ($now): bool {
        $end = strtotime($event['event_date'] . ' ' . $event['end_time']);
        return $end !== false && $end >= $now;
    }
));

$nextRegistration = null;
foreach ($registrations as $registration) {
    $end = strtotime($registration['event_date'] . ' ' . $registration['end_time']);
    if ($end !== false && $end >= $now) {
        $nextRegistration = $registration;
        break;
    }
}

$firstName = student_first_name($student['student_name']);
$initial = strtoupper(substr($firstName, 0, 1));

page_start(
    'Events',
    'Browse upcoming university events, manage reservations, and access your tickets.',
    [
        ['label' => 'My tickets', 'href' => 'dashboard.php#my-tickets'],
        ['label' => 'Admin', 'href' => 'admin.php'],
        ['label' => 'Log out', 'href' => 'logout.php'],
    ],
    'dashboard.php',
    'portal-page'
);
?>
<main class="container portal-main" id="main-content">
    <?php render_flash($flash); ?>

    <section class="portal-welcome">
        <div class="welcome-copy">
            <span class="eyebrow">Student portal</span>
            <h1>Upcoming events</h1>
            <p class="page-subtitle">Browse university events and manage your reservations and tickets.</p>
        </div>

        <div class="student-chip">
            <span class="student-avatar" aria-hidden="true"><?= e($initial) ?></span>
            <span class="student-chip-copy">
                <strong><?= e($student['student_name']) ?></strong>
                <small><?= e($student['registration_number']) ?> &middot; <?= e(format_year_of_study($student['year_of_study'])) ?></small>
            </span>
        </div>
    </section>

    <section class="stats-grid" aria-label="Your portal summary">
        <article class="stat-card">
            <span class="stat-icon stat-icon--purple" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                    <path d="M16 2v4"></path>
                    <path d="M8 2v4"></path>
                    <path d="M3 10h18"></path>
                </svg>
            </span>
            <span class="stat-copy">
                <span class="stat-value"><?= count($upcomingEvents) ?></span>
                <span class="stat-label">Upcoming <?= count($upcomingEvents) === 1 ? 'event' : 'events' ?></span>
                <span class="stat-detail">Available to students</span>
            </span>
        </article>

        <article class="stat-card">
            <span class="stat-icon stat-icon--orange" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 7V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path>
                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>
                    <path d="M8 12h8"></path>
                    <path d="M12 8v8"></path>
                </svg>
            </span>
            <span class="stat-copy">
                <span class="stat-value"><?= count($registrations) ?></span>
                <span class="stat-label"><?= count($registrations) === 1 ? 'Ticket' : 'Tickets' ?> in hand</span>
                <span class="stat-detail">View or download anytime</span>
            </span>
        </article>

        <article class="stat-card">
            <span class="stat-icon stat-icon--green" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2v4"></path>
                    <path d="m16.2 7.8 2.9-2.9"></path>
                    <path d="M18 12h4"></path>
                    <path d="M12 22a7 7 0 0 0 7-7c0-4-7-11-7-11S5 11 5 15a7 7 0 0 0 7 7Z"></path>
                </svg>
            </span>
            <span class="stat-copy">
                <span class="stat-value"><?= $nextRegistration ? e(format_event_date($nextRegistration['event_date'], 'j M')) : '&mdash;' ?></span>
                <span class="stat-label">Next event</span>
                <span class="stat-detail"><?= $nextRegistration ? e($nextRegistration['title']) : 'Reserve your first event' ?></span>
            </span>
        </article>
    </section>

    <div class="portal-layout">
        <section class="events-section" aria-labelledby="events-heading">
            <div class="section-head">
                <div>
                    <h2 id="events-heading">All events at your university</h2>
                    <p>Reserve a spot in seconds. Only one event can be attended at a time.</p>
                </div>
                <span class="count-pill"><?= count($events) ?> <?= count($events) === 1 ? 'event' : 'events' ?></span>
            </div>

            <?php if ($events): ?>
                <div class="event-grid">
                    <?php foreach ($events as $event): ?>
                        <?php
                        $eventId = (int) $event['id'];
                        $registration = $registrationsByEvent[$eventId] ?? null;
                        $conflict = $conflicts[$eventId] ?? null;
                        $eventEnd = strtotime($event['event_date'] . ' ' . $event['end_time']);
                        $isPast = $eventEnd !== false && $eventEnd < $now;
                        $artwork = event_artwork_key($event['category']);
                        $cardClasses = ['event-card'];
                        if ($registration) {
                            $cardClasses[] = 'is-registered';
                        }
                        if ($conflict) {
                            $cardClasses[] = 'is-clash';
                        }
                        if ($isPast) {
                            $cardClasses[] = 'is-past';
                        }
                        ?>
                        <article class="<?= e(implode(' ', $cardClasses)) ?>" aria-labelledby="event-title-<?= $eventId ?>">
                            <img class="event-card-image" src="assets/events/<?= e($artwork) ?>.svg" alt="" aria-hidden="true" loading="lazy" decoding="async">
                            <div class="event-card-top">
                                <div class="date-badge" aria-label="<?= e(format_event_date($event['event_date'], 'l, j F Y')) ?>">
                                    <span class="date-day"><?= e(format_event_date($event['event_date'], 'd')) ?></span>
                                    <span class="date-month"><?= e(strtoupper(format_event_date($event['event_date'], 'M'))) ?></span>
                                    <span class="date-weekday"><?= e(format_event_date($event['event_date'], 'D')) ?></span>
                                </div>
                                <span class="tag <?= e(category_class($event['category'])) ?>"><?= e($event['category']) ?></span>
                            </div>

                            <h3 id="event-title-<?= $eventId ?>"><?= e($event['title']) ?></h3>
                            <p class="event-description"><?= e($event['description']) ?></p>

                            <ul class="event-meta">
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                        <path d="M16 2v4"></path>
                                        <path d="M8 2v4"></path>
                                        <path d="M3 10h18"></path>
                                    </svg>
                                    <span><?= e(format_event_date($event['event_date'], 'D, j M Y')) ?></span>
                                </li>
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 7v5l3 2"></path>
                                    </svg>
                                    <span><?= e(format_event_time($event['start_time'], $event['end_time'])) ?></span>
                                </li>
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path>
                                        <circle cx="12" cy="10" r="3"></circle>
                                    </svg>
                                    <span><?= e($event['venue']) ?></span>
                                </li>
                            </ul>

                            <div class="event-footer">
                                <?php if ($registration): ?>
                                    <span class="status-badge status-badge--going">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20 6 9 17l-5-5"></path>
                                        </svg>
                                        <?= $isPast ? 'Registered' : "You're going" ?>
                                    </span>
                                    <a class="btn btn-ghost btn-sm" href="ticket.php?code=<?= e(rawurlencode($registration['ticket_code'])) ?>">
                                        View ticket
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14"></path>
                                            <path d="m13 6 6 6-6 6"></path>
                                        </svg>
                                    </a>
                                <?php elseif ($isPast): ?>
                                    <span class="status-badge status-badge--past">Event has ended</span>
                                <?php elseif ($conflict): ?>
                                    <div class="event-clash">
                                        <span class="status-badge status-badge--clash">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 9v4"></path>
                                                <path d="M12 17h.01"></path>
                                                <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"></path>
                                            </svg>
                                            Time clash
                                        </span>
                                        <p>Overlaps with <strong><?= e($conflict['title']) ?></strong> (<?= e(format_event_time($conflict['start_time'], $conflict['end_time'])) ?>).</p>
                                    </div>
                                <?php else: ?>
                                    <form class="js-enroll-form" action="enroll.php" method="post" data-event-title="<?= e($event['title']) ?>" data-event-when="<?= e(format_event_date($event['event_date'], 'D, j M Y') . ' at ' . format_event_time($event['start_time'], $event['end_time']) . ' - ' . $event['venue']) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="event_id" value="<?= $eventId ?>">
                                        <button class="btn btn-primary btn-sm" type="submit">
                                            Reserve spot
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M5 12h14"></path>
                                                <path d="m13 6 6 6-6 6"></path>
                                            </svg>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="table-card">
                    <div class="empty-state">
                        <span class="empty-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 5h16v14H4z"></path>
                                <path d="M4 9h16"></path>
                                <path d="M8 13h8"></path>
                            </svg>
                        </span>
                        <h3>No events published yet</h3>
                        <p>The events office has not added anything to the lineup. Check back soon.</p>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <aside class="portal-sidebar" id="my-tickets" aria-labelledby="my-tickets-heading">
            <section class="sidebar-card">
                <div class="sidebar-head">
                    <h2 id="my-tickets-heading">My tickets</h2>
                    <span class="count-pill"><?= count($registrations) ?></span>
                </div>

                <?php if ($registrations): ?>
                    <div class="mini-ticket-list">
                        <?php foreach ($registrations as $registration): ?>
                            <a class="mini-ticket" href="ticket.php?code=<?= e(rawurlencode($registration['ticket_code'])) ?>">
                                <span class="mini-date" aria-hidden="true">
                                    <strong><?= e(format_event_date($registration['event_date'], 'd')) ?></strong>
                                    <span><?= e(strtoupper(format_event_date($registration['event_date'], 'M'))) ?></span>
                                </span>
                                <span class="mini-body">
                                    <strong><?= e($registration['title']) ?></strong>
                                    <small><?= e(format_time($registration['start_time'])) ?> &middot; <?= e($registration['venue']) ?></small>
                                    <span class="mini-code"><?= e($registration['ticket_code']) ?></span>
                                </span>
                                <svg class="mini-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14"></path>
                                    <path d="m13 6 6 6-6 6"></path>
                                </svg>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="mini-empty">
                        <span class="empty-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 7V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path>
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>
                                <path d="M8 12h8"></path>
                            </svg>
                        </span>
                        <strong>No tickets yet</strong>
                        <p>Reserve an event and your entry pass will appear here.</p>
                    </div>
                <?php endif; ?>
            </section>

            <section class="sidebar-card sidebar-card--soft">
                <span class="sidebar-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                </span>
                <h2>One event at a time</h2>
                <p>Reservations for events that overlap cannot be held at the same time.</p>
            </section>
        </aside>
    </div>
</main>

<dialog class="confirm-dialog" id="enrollDialog" aria-labelledby="enrollDialogTitle" aria-describedby="enrollDialogDescription">
    <div class="dialog-body">
        <span class="dialog-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                <path d="M16 2v4"></path>
                <path d="M8 2v4"></path>
                <path d="M3 10h18"></path>
                <path d="m9 16 2 2 4-4"></path>
            </svg>
        </span>
        <h2 id="enrollDialogTitle">Reserve your spot?</h2>
        <p id="enrollDialogDescription">Please check the event details below. Your ticket will be generated immediately after you confirm.</p>
        <div class="dialog-event" id="enrollDialogEvent"></div>
        <div class="dialog-actions">
            <button class="btn btn-ghost" type="button" id="cancelEnroll">Not yet</button>
            <button class="btn btn-primary" type="button" id="confirmEnroll">Reserve spot</button>
        </div>
    </div>
</dialog>
<?php page_end(); ?>
