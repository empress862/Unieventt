<?php
require_once __DIR__ . '/includes.php';

if (current_student($conn) !== null) {
    redirect('dashboard.php');
}

$flash = flash_get();
$oldLogin = $_SESSION['login_old'] ?? [];
unset($_SESSION['login_old']);

$eventCount = 0;
$countResult = $conn->query('SELECT COUNT(*) AS total FROM events');
if ($countResult) {
    $eventCount = (int) $countResult->fetch_assoc()['total'];
    $countResult->free();
}

$upcomingEvents = [];
$eventResult = $conn->query(
    'SELECT id, title, category, event_date, start_time, venue
     FROM events
     ORDER BY event_date ASC, start_time ASC
     LIMIT 3'
);
if ($eventResult) {
    while ($row = $eventResult->fetch_assoc()) {
        $upcomingEvents[] = $row;
    }
    $eventResult->free();
}

page_start(
    'Student sign in',
    'Sign in to browse university events, manage reservations, and access your tickets.',
    [
        ['label' => 'Create profile', 'href' => 'register.php', 'primary' => true],
        ['label' => 'Admin', 'href' => 'admin.php'],
    ]
);
?>
<main class="container auth-main" id="main-content">
    <?php render_flash($flash); ?>

    <section class="auth-layout">
        <div class="auth-copy">
            <span class="eyebrow">Student access</span>
            <h1>University event portal</h1>
            <p class="hero-lead">Sign in to view event details, manage reservations and access your tickets.</p>
            <img class="auth-hero-image" src="assets/events/campus.svg" alt="" aria-hidden="true" decoding="async">

            <?php if ($upcomingEvents): ?>
                <div class="event-ribbon" aria-label="A preview of upcoming events">
                    <div class="event-ribbon-head">
                        <span>Upcoming events</span>
                        <span class="event-ribbon-count"><?= $eventCount ?> <?= $eventCount === 1 ? 'event' : 'events' ?></span>
                    </div>
                    <?php foreach ($upcomingEvents as $event): ?>
                        <div class="ribbon-event">
                            <img class="ribbon-image" src="assets/events/<?= e(event_artwork_key($event['category'])) ?>.svg" alt="" aria-hidden="true" loading="lazy" decoding="async">
                            <span class="ribbon-date" aria-hidden="true">
                                <strong><?= e(format_event_date($event['event_date'], 'd')) ?></strong>
                                <span><?= e(strtoupper(format_event_date($event['event_date'], 'M'))) ?></span>
                            </span>
                            <span class="ribbon-body">
                                <strong><?= e($event['title']) ?></strong>
                                <small><?= e($event['category']) ?> &middot; <?= e($event['venue']) ?> &middot; <?= e(format_time($event['start_time'])) ?></small>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="auth-panel">
            <div class="form-card auth-card">
                <div class="form-card-header">
                    <span class="form-step">Student sign in</span>
                    <h2>Sign in</h2>
                    <p>Enter your registration number and password.</p>
                </div>

                <form action="login.php" method="post">
                    <?= csrf_field() ?>

                    <div class="field">
                        <label for="registration_number">Registration number</label>
                        <input class="control" type="text" id="registration_number" name="registration_number" value="<?= e($oldLogin['registration_number'] ?? '') ?>" placeholder="e.g. J15-343-2023" autocomplete="username" spellcheck="false" required>
                    </div>

                    <?php
                    render_password_field(
                        'password',
                        'password',
                        'Password',
                        'current-password'
                    );
                    ?>

                    <button class="btn btn-primary btn-block" type="submit">
                        Sign in
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m13 6 6 6-6 6"></path>
                        </svg>
                    </button>

                    <p class="form-note">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        Passwords are hashed, and repeated failed attempts are rate limited.
                    </p>

                    <p class="auth-admin-link">Existing profile needs a password? <a href="set_password.php">Set password</a></p>
                </form>

                <div class="auth-divider"><span>New student?</span></div>

                <a class="btn btn-ghost btn-block" href="register.php">Create student account</a>
            </div>

            <p class="auth-admin-link">Event organiser? <a href="admin.php">Open the admin panel</a></p>
        </div>
    </section>
</main>
<?php page_end(); ?>
