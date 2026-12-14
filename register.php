<?php
include 'db_connect.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function render_result($type, $title, $message, array $details = [], $footnote = '')
{
    $isSuccess = $type === 'success';
    $eyebrow = $isSuccess ? 'Registration confirmed' : 'Registration not completed';
    $icon = $isSuccess
        ? '<path d="M20 6 9 17l-5-5"></path>'
        : '<circle cx="12" cy="12" r="9"></circle><path d="M12 8v5"></path><path d="M12 17h.01"></path>';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> | UniEvent</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="index.html" aria-label="UniEvent home">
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
            <nav class="site-nav" aria-label="Main navigation">
                <a class="nav-link" href="index.html">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5"></path>
                        <path d="m11 18-6-6 6-6"></path>
                    </svg>
                    Registration form
                </a>
            </nav>
        </div>
    </header>

    <main class="container result-main">
        <section class="result-card result-card--<?= $isSuccess ? 'success' : 'error' ?>" role="<?= $isSuccess ? 'status' : 'alert' ?>" aria-live="<?= $isSuccess ? 'polite' : 'assertive' ?>">
            <div class="result-badge" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <?= $icon ?>
                </svg>
            </div>
            <span class="eyebrow <?= $isSuccess ? 'eyebrow--success' : 'eyebrow--error' ?>"><?= e($eyebrow) ?></span>
            <h1><?= e($title) ?></h1>
            <p class="result-lead"><?= e($message) ?></p>

            <?php if ($details): ?>
                <dl class="detail-grid">
                    <?php foreach ($details as $label => $value): ?>
                        <div class="detail-item">
                            <dt><?= e($label) ?></dt>
                            <dd><?= e($value) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            <?php endif; ?>

            <div class="result-actions">
                <?php if ($isSuccess): ?>
                    <a class="btn btn-primary" href="index.html">Register another student</a>
                    <a class="btn btn-ghost" href="admin.php">View registrations</a>
                <?php else: ?>
                    <a class="btn btn-primary" href="index.html">Back to registration</a>
                    <a class="btn btn-ghost" href="admin.php">View registrations</a>
                <?php endif; ?>
            </div>

            <?php if ($footnote !== ''): ?>
                <p class="result-footnote"><?= e($footnote) ?></p>
            <?php endif; ?>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span>&copy; 2026 UniEvent. All rights reserved.</span>
            <span>University Event Registration System</span>
        </div>
    </footer>
</body>
</html>
    <?php
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$studentName = trim((string) ($_POST['student_name'] ?? ''));
$course = trim((string) ($_POST['course'] ?? ''));
$yearOfStudy = trim((string) ($_POST['year_of_study'] ?? ''));
$eventCategory = trim((string) ($_POST['event_category'] ?? ''));
$registrationNumber = trim((string) ($_POST['registration_number'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));

if ($studentName === '') {
    render_result(
        'error',
        'Missing student name',
        'Please enter your full name so we know who is registering.',
        [],
        'No changes were saved. You can return to the form and try again.'
    );
}

if ($registrationNumber === '') {
    render_result(
        'error',
        'Missing registration number',
        'Please enter your university registration number and try again.',
        [],
        'No changes were saved. You can return to the form and try again.'
    );
}

if ($course === '' || $yearOfStudy === '' || $eventCategory === '') {
    render_result(
        'error',
        'Missing registration details',
        'Please select your course, year of study and event category, then try again.',
        [],
        'No changes were saved. You can return to the form and try again.'
    );
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    render_result(
        'error',
        'Check your email address',
        'That email address does not look right. Use a valid address such as name@university.ac.ke.',
        [],
        'No changes were saved. You can return to the form and try again.'
    );
}

$checksql = "SELECT id FROM registrations WHERE registration_number = ?";
$checkstmt = $conn->prepare($checksql);
$checkstmt->bind_param("s", $registrationNumber);
$checkstmt->execute();
$checkresult = $checkstmt->get_result();
if ($checkresult->num_rows > 0) {
    $checkresult->close();
    $checkstmt->close();
    render_result(
        'error',
        'Registration number already used',
        'The registration number ' . $registrationNumber . ' is already registered. If this is a mistake, contact the events office or use a different number.',
        ['Registration number' => $registrationNumber],
        'No changes were saved.'
    );
}
$checkresult->close();
$checkstmt->close();

$sql = "INSERT INTO registrations (student_name, registration_number, email, course, year_of_study, event_category) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $studentName, $registrationNumber, $email, $course, $yearOfStudy, $eventCategory);

try {
    $stmt->execute();
} catch (mysqli_sql_exception $exception) {
    $stmt->close();

    if ($exception->getCode() === 1062) {
        render_result(
            'error',
            'Registration number already used',
            'The registration number ' . $registrationNumber . ' is already registered. Please use a different number.',
            ['Registration number' => $registrationNumber],
            'No changes were saved.'
        );
    }

    error_log('UniEvent registration failed: ' . $exception->getMessage());
    render_result(
        'error',
        'We could not save your registration',
        'Something went wrong on our side. Please try again in a moment.',
        [],
        'No changes were saved.'
    );
}

$registrationId = $conn->insert_id;
$stmt->close();

$yearLabel = ctype_digit($yearOfStudy) ? 'Year ' . $yearOfStudy : $yearOfStudy;
$details = [
    'Student name' => $studentName,
    'Registration number' => $registrationNumber,
    'Email address' => $email,
    'Course' => $course,
    'Year of study' => $yearLabel,
    'Event category' => $eventCategory,
    'Reference' => sprintf('UE-%05d', $registrationId),
];

render_result(
    'success',
    'Registration complete',
    'Your place has been saved. Keep the details below for your records.',
    $details,
    'A record of this registration has been saved by the events office.'
);
?>
