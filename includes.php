<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    $isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $isSecure,
    ]);

    session_start();
}

require_once __DIR__ . '/db_connect.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

date_default_timezone_set('Africa/Nairobi');

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $location): never
{
    header('Location: ' . $location);
    exit;
}

function current_student(mysqli $conn): ?array
{
    static $cachedStudent = null;

    if (empty($_SESSION['student_id'])) {
        return null;
    }

    $studentId = (int) $_SESSION['student_id'];

    if (is_array($cachedStudent) && (int) $cachedStudent['id'] === $studentId) {
        return $cachedStudent;
    }

    $stmt = $conn->prepare(
        'SELECT id, student_name, registration_number, email, course, year_of_study
         FROM students
         WHERE id = ?
         LIMIT 1'
    );
    $stmt->bind_param('i', $studentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $result->free();
    $stmt->close();

    if (!$student) {
        unset($_SESSION['student_id']);
        return null;
    }

    $cachedStudent = $student;

    return $cachedStudent;
}

function require_student(mysqli $conn): array
{
    $student = current_student($conn);

    if ($student === null) {
        flash_set(
            'info',
            'Please sign in',
            'Sign in with your registration number and email to browse events and open your tickets.'
        );
        redirect('index.php');
    }

    return $student;
}

function student_first_name(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));

    return $parts && $parts[0] !== '' ? $parts[0] : $name;
}

function flash_set(string $type, string $title, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'title' => $title,
        'message' => $message,
    ];
}

function flash_get(): ?array
{
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function render_flash(?array $flash): void
{
    if (!$flash) {
        return;
    }

    $type = in_array($flash['type'] ?? '', ['success', 'error', 'info'], true)
        ? $flash['type']
        : 'info';

    $icons = [
        'success' => '<path d="M20 6 9 17l-5-5"></path>',
        'error' => '<circle cx="12" cy="12" r="9"></circle><path d="M12 8v5"></path><path d="M12 17h.01"></path>',
        'info' => '<circle cx="12" cy="12" r="9"></circle><path d="M12 11v5"></path><path d="M12 8h.01"></path>',
    ];
    ?>
    <div class="flash flash--<?= e($type) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
        <span class="flash-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <?= $icons[$type] ?>
            </svg>
        </span>
        <span class="flash-copy">
            <strong><?= e($flash['title'] ?? '') ?></strong>
            <span><?= e($flash['message'] ?? '') ?></span>
        </span>
    </div>
    <?php
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $submitted = (string) ($_POST['csrf_token'] ?? '');
    $stored = (string) ($_SESSION['csrf_token'] ?? '');

    return $stored !== '' && hash_equals($stored, $submitted);
}

function format_event_date(?string $date, string $format = 'D, j M Y'): string
{
    $timestamp = strtotime((string) $date);

    return $timestamp !== false ? date($format, $timestamp) : (string) $date;
}

function format_time(?string $time): string
{
    $timestamp = strtotime((string) $time);

    return $timestamp !== false ? date('g:i A', $timestamp) : (string) $time;
}

function format_event_time(?string $startTime, ?string $endTime): string
{
    return format_time($startTime) . ' - ' . format_time($endTime);
}

function format_year_of_study(mixed $year): string
{
    $year = trim((string) $year);

    return ctype_digit($year) ? 'Year ' . $year : $year;
}

function format_registered_at(?string $dateTime): string
{
    return format_event_date($dateTime, 'j M Y, g:i A');
}

function category_class(string $category): string
{
    $classes = [
        'academic' => 'tag--academic',
        'technology' => 'tag--technology',
        'career' => 'tag--career',
        'sports' => 'tag--sports',
        'entertainment' => 'tag--entertainment',
    ];

    return $classes[strtolower(trim($category))] ?? 'tag--neutral';
}

function generate_ticket_code(): string
{
    return 'UE-' . strtoupper(bin2hex(random_bytes(5)));
}

function events_overlap(array $first, array $second): bool
{
    return $first['event_date'] === $second['event_date']
        && $first['start_time'] < $second['end_time']
        && $first['end_time'] > $second['start_time'];
}

function find_schedule_conflict(mysqli $conn, int $studentId, array $event): ?array
{
    $sql = 'SELECT e.id, e.title, e.category, e.event_date, e.start_time, e.end_time, e.venue
            FROM event_registrations er
            INNER JOIN events e ON e.id = er.event_id
            WHERE er.student_id = ?
              AND e.id <> ?
              AND e.event_date = ?
              AND e.start_time < ?
              AND e.end_time > ?
            ORDER BY e.start_time
            LIMIT 1';

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        'iisss',
        $studentId,
        $event['id'],
        $event['event_date'],
        $event['end_time'],
        $event['start_time']
    );
    $stmt->execute();
    $result = $stmt->get_result();
    $conflict = $result->fetch_assoc();
    $result->free();
    $stmt->close();

    return $conflict ?: null;
}

function page_start(
    string $title,
    string $description,
    array $navLinks = [],
    string $brandHref = 'index.php',
    string $bodyClass = ''
): void {
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($description) ?>">
    <meta name="theme-color" content="#6a0dad">
    <title><?= e($title) ?> | UniEvent</title>
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body class="<?= e($bodyClass) ?>">
    <a class="skip-link" href="#main-content">Skip to content</a>

    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="<?= e($brandHref) ?>" aria-label="UniEvent home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10 12 5 2 10l10 5 10-5Z"></path>
                        <path d="M6 12.5V16c0 1.66 2.69 3 6 3s6-1.34 6-3v-3.5"></path>
                        <path d="M22 10v6"></path>
                    </svg>
                </span>
                <span class="brand-copy">
                    <span class="brand-name">UniEvent</span>
                    <span class="brand-tagline">Campus events, simplified</span>
                </span>
            </a>

            <?php if ($navLinks): ?>
                <nav class="site-nav" aria-label="Main navigation">
                    <?php foreach ($navLinks as $link): ?>
                        <?php
                        $classes = ['nav-link'];
                        if (!empty($link['primary'])) {
                            $classes[] = 'nav-link--primary';
                        }
                        if (!empty($link['active'])) {
                            $classes[] = 'is-active';
                        }
                        ?>
                        <a class="<?= e(implode(' ', $classes)) ?>" href="<?= e($link['href'] ?? '#') ?>"><?= e($link['label'] ?? '') ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </div>
    </header>
    <?php
}

function page_end(): void
{
    ?>
    <footer class="site-footer">
        <div class="container footer-inner">
            <span>&copy; <?= date('Y') ?> UniEvent. All rights reserved.</span>
            <span>University Event Registration System</span>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
    <?php
}
