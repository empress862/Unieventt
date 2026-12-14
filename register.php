<?php
include 'db_connect.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $studentName = trim($_POST['student_name'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $yearOfStudy = trim($_POST['year_of_study'] ?? '');
    $eventCategory = trim($_POST['event_category'] ?? '');
    $registrationNumber = trim($_POST['registration_number'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($studentName === '') {
        echo "Student name is required.";
        exit;
    }
    if ($registrationNumber === '') {
        echo "Registration number is required.";
        exit;
    }
    if ($course === '' || $yearOfStudy === '' || $eventCategory === '') {
        echo "Course, year of study and event category are required.";
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    $checksql = "SELECT id FROM registrations WHERE registration_number = ?";
    $checkstmt = $conn->prepare($checksql);
    $checkstmt->bind_param("s", $registrationNumber);
    $checkstmt->execute();
    $checkresult = $checkstmt->get_result();
    if ($checkresult->num_rows > 0) {
        $checkresult->close();
        $checkstmt->close();
        echo "Registration number already exists. Please use a different registration number.";
        exit;
    }
    $checkresult->close();
    $checkstmt->close();

    $sql = "INSERT INTO registrations (student_name, registration_number, email, course, year_of_study, event_category) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $studentName, $registrationNumber, $email, $course, $yearOfStudy, $eventCategory);
    if (!$stmt->execute()) {
        echo "registration failed: " . $stmt->error;
        $stmt->close();
        exit;
    }
    $stmt->close();

    echo "registration successful!<br><br>";
    echo "Student Name: " . e($studentName) . "<br>";
    echo "Course: " . e($course) . "<br>";
    echo "Year of Study: " . e($yearOfStudy) . "<br>";
    echo "Event Category: " . e($eventCategory) . "<br>";
    echo "Registration Number: " . e($registrationNumber) . "<br>";
    echo "Email: " . e($email);

}

?>
