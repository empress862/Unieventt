<?php
require_once __DIR__ . '/includes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

if (!verify_csrf()) {
    flash_set('error', 'Your form expired', 'Please try signing in again.');
    redirect('index.php');
}

$registrationNumber = trim((string) ($_POST['registration_number'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));

$_SESSION['login_old'] = [
    'registration_number' => $registrationNumber,
    'email' => $email,
];

if ($registrationNumber === '' || $email === '') {
    flash_set('error', 'Missing sign-in details', 'Enter both your registration number and email address.');
    redirect('index.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash_set('error', 'Check your email address', 'Enter the email address linked to your student profile.');
    redirect('index.php');
}

$stmt = $conn->prepare(
    'SELECT id, student_name, registration_number, email, course, year_of_study
     FROM students
     WHERE registration_number = ? AND email = ?
     LIMIT 1'
);
$stmt->bind_param('ss', $registrationNumber, $email);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
$result->free();
$stmt->close();

if (!$student) {
    flash_set(
        'error',
        'We could not find that profile',
        'Check your registration number and email, or create a student profile if you are new.'
    );
    redirect('index.php');
}

unset($_SESSION['login_old']);
session_regenerate_id(true);
$_SESSION['student_id'] = (int) $student['id'];

flash_set(
    'success',
    'Welcome back, ' . student_first_name($student['student_name']) . '.',
    'Browse the event lineup and reserve your next campus experience.'
);

redirect('dashboard.php');
