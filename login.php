<?php
require_once __DIR__ . '/includes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$registrationNumber = trim((string) ($_POST['registration_number'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

$_SESSION['login_old'] = [
    'registration_number' => $registrationNumber,
];

if (!verify_csrf()) {
    flash_set('error', 'Your form expired', 'Please try signing in again.');
    redirect('index.php');
}

if ($registrationNumber === '' || $password === '') {
    flash_set('error', 'Missing sign-in details', 'Enter both your registration number and password.');
    redirect('index.php');
}

$ipBinary = auth_client_ip();

if (auth_is_throttled($conn, 'login', $registrationNumber, $ipBinary)) {
    flash_set(
        'error',
        'Too many sign-in attempts',
        'For security, wait ' . UNIEVENT_AUTH_WINDOW_MINUTES . ' minutes before trying again.'
    );
    redirect('index.php');
}

$stmt = $conn->prepare(
    'SELECT id, student_name, registration_number, email, course, year_of_study, password_hash
     FROM students
     WHERE registration_number = ?
     LIMIT 1'
);
$stmt->bind_param('s', $registrationNumber);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$result->free();
$stmt->close();

$storedHash = is_array($student) ? (string) ($student['password_hash'] ?? '') : '';
$passwordValid = password_verify(
    $password,
    $storedHash !== '' ? $storedHash : UNIEVENT_DUMMY_PASSWORD_HASH
);

if (!$student || $storedHash === '' || !$passwordValid) {
    record_auth_failure($conn, 'login', $registrationNumber, $ipBinary);

    flash_set(
        'error',
        'We could not sign you in',
        'Incorrect registration number or password. If you created your profile before passwords were introduced, set your password first.'
    );
    redirect('index.php');
}

$studentId = (int) $student['id'];

if (password_needs_rehash($storedHash, password_hash_algorithm())) {
    $newHash = hash_password($password);
    $update = $conn->prepare('UPDATE students SET password_hash = ? WHERE id = ?');
    $update->bind_param('si', $newHash, $studentId);
    $update->execute();
    $update->close();
}

clear_auth_failures($conn, 'login', $registrationNumber);

unset($_SESSION['login_old'], $_SESSION['csrf_token']);
session_regenerate_id(true);
$_SESSION['student_id'] = $studentId;

flash_set(
    'success',
    'Welcome back, ' . student_first_name($student['student_name']) . '.',
    'You are signed in.'
);

redirect('dashboard.php');
