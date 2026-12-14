<?php
require_once __DIR__ . '/includes.php';

$student = require_student($conn);

$ticketCode = trim((string) ($_GET['code'] ?? ''));
$isNew = isset($_GET['new']) && $_GET['new'] === '1';

$stmt = $conn->prepare(
    'SELECT
         er.ticket_code,
         er.registered_at,
         e.*,
         s.student_name,
         s.registration_number,
         s.email,
         s.course,
         s.year_of_study
     FROM event_registrations er
     INNER JOIN events e ON e.id = er.event_id
     INNER JOIN students s ON s.id = er.student_id
     WHERE er.ticket_code = ? AND er.student_id = ?
     LIMIT 1'
);
$stmt->bind_param('si', $ticketCode, $student['id']);
$stmt->execute();
$result = $stmt->get_result();
$ticket = $result->fetch_assoc();
$result->free();
$stmt->close();

if (!$ticket) {
    http_response_code(404);
    page_start(
        'Ticket not found',
        'The requested UniEvent ticket could not be found.',
        [
            ['label' => 'My dashboard', 'href' => 'dashboard.php'],
            ['label' => 'Log out', 'href' => 'logout.php'],
        ],
        'dashboard.php'
    );
    ?>
    <main class="container ticket-main" id="main-content">
        <div class="table-card">
            <div class="empty-state">
                <span class="empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 7V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path>
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>
                        <path d="M8 12h8"></path>
                    </svg>
                </span>
                <h3>Ticket not found</h3>
                <p>That ticket does not exist, or it belongs to a different student profile.</p>
                <a class="btn btn-primary btn-sm" href="dashboard.php">Back to your dashboard</a>
            </div>
        </div>
    </main>
    <?php
    page_end();
    exit;
}

if (isset($_GET['download']) && $_GET['download'] === 'pdf') {
    require_once __DIR__ . '/lib/ticket_pdf.php';

    $pdf = build_ticket_pdf($ticket);
    $filenameBase = preg_replace('/[^A-Za-z0-9]+/', '-', $ticket['title']);
    $filenameBase = trim(is_string($filenameBase) ? $filenameBase : 'UniEvent', '-');
    $filename = 'UniEvent-' . ($filenameBase !== '' ? $filenameBase : 'Ticket') . '-' . $ticket['ticket_code'] . '.pdf';

    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . strlen($pdf));
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');
    echo $pdf;
    exit;
}

$flash = $isNew
    ? [
        'type' => 'success',
        'title' => 'You are registered for ' . $ticket['title'] . '.',
        'message' => 'Your ticket is ready. Download the PDF or print it before the event.',
    ]
    : flash_get();

page_start(
    'Your ticket',
    'View and download your UniEvent entry ticket.',
    [
        ['label' => 'My dashboard', 'href' => 'dashboard.php'],
        ['label' => 'Log out', 'href' => 'logout.php'],
    ],
    'dashboard.php',
    'ticket-page'
);
?>
<main class="container ticket-main" id="main-content">
    <?php render_flash($flash); ?>

    <div class="ticket-page-head">
        <div>
            <span class="eyebrow">Entry pass</span>
            <h1><?= $isNew ? 'Your ticket is ready.' : 'Your entry ticket.' ?></h1>
            <p class="page-subtitle">Keep this page or download the PDF. Present the ticket at the entrance together with your student ID.</p>
        </div>
        <a class="btn btn-ghost btn-sm" href="dashboard.php">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m11 18-6-6 6-6"></path>
            </svg>
            Back to events
        </a>
    </div>

    <article class="ticket" aria-label="Entry ticket for <?= e($ticket['title']) ?>">
        <div class="ticket-body">
            <div class="ticket-brand">
                <span class="brand-mark brand-mark--small" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10 12 5 2 10l10 5 10-5Z"></path>
                        <path d="M6 12.5V16c0 1.66 2.69 3 6 3s6-1.34 6-3v-3.5"></path>
                        <path d="M22 10v6"></path>
                    </svg>
                </span>
                <span class="ticket-brand-copy">
                    <strong>UniEvent</strong>
                    <small>Official student entry ticket</small>
                </span>
                <span class="ticket-status">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                    Confirmed
                </span>
            </div>

            <div class="ticket-event-head">
                <span class="tag <?= e(category_class($ticket['category'])) ?>"><?= e($ticket['category']) ?></span>
                <h2><?= e($ticket['title']) ?></h2>
                <p><?= e($ticket['description']) ?></p>
            </div>

            <div class="ticket-primary">
                <div class="ticket-primary-item">
                    <span>Date</span>
                    <strong><?= e(format_event_date($ticket['event_date'], 'D, j M Y')) ?></strong>
                </div>
                <div class="ticket-primary-item">
                    <span>Time</span>
                    <strong><?= e(format_event_time($ticket['start_time'], $ticket['end_time'])) ?></strong>
                </div>
                <div class="ticket-primary-item ticket-primary-item--wide">
                    <span>Venue</span>
                    <strong><?= e($ticket['venue']) ?></strong>
                </div>
            </div>

            <dl class="ticket-detail-grid">
                <div>
                    <dt>Attendee</dt>
                    <dd><?= e($ticket['student_name']) ?></dd>
                </div>
                <div>
                    <dt>Registration number</dt>
                    <dd><?= e($ticket['registration_number']) ?></dd>
                </div>
                <div>
                    <dt>Course</dt>
                    <dd><?= e($ticket['course']) ?></dd>
                </div>
                <div>
                    <dt>Year of study</dt>
                    <dd><?= e(format_year_of_study($ticket['year_of_study'])) ?></dd>
                </div>
            </dl>

            <p class="ticket-issued">Booked on <?= e(format_registered_at($ticket['registered_at'])) ?></p>
        </div>

        <div class="ticket-stub">
            <span class="ticket-stub-top">Admit one</span>
            <span class="ticket-stub-code-label">Entry code</span>
            <strong class="ticket-code"><?= e($ticket['ticket_code']) ?></strong>
            <div class="ticket-barcode" aria-hidden="true"></div>
            <span class="ticket-stub-note">Present this ticket at the entrance. Valid for one entry.</span>
            <span class="ticket-stub-brand">unievent</span>
        </div>
    </article>

    <div class="ticket-actions">
        <a class="btn btn-primary" href="ticket.php?code=<?= e(rawurlencode($ticket['ticket_code'])) ?>&amp;download=pdf">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3v12"></path>
                <path d="m7 10 5 5 5-5"></path>
                <path d="M5 21h14"></path>
            </svg>
            Download PDF ticket
        </a>
        <button class="btn btn-ghost" type="button" id="printTicket">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 9V2h12v7"></path>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            Print ticket
        </button>
        <a class="btn btn-ghost" href="dashboard.php">Back to dashboard</a>
    </div>

    <p class="ticket-help">This ticket is linked to <?= e($ticket['registration_number']) ?>. You can view or download it anytime from your student dashboard.</p>
</main>
<?php page_end(); ?>
