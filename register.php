<?php
include 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $studentName = $_POST['student_name'];
    if (empty($studentName)) {
        echo "Student name is required.";
        exit;
    }
    $course = $_POST['course'];
    $yearOfStudy = $_POST['year_of_study'];
    $eventCategory = $_POST['event_category'];
    $registrationNumber = $_POST['registration_number'];
    $email = $_POST['email'];
    $checksql = "SELECT * FROM registrations WHERE registration_number = ?";
    $checkstmt = $conn->prepare($checksql);
    $checkstmt->bind_param("s", $registrationNumber);
    $checkstmt->execute();
    $checkresult = $checkstmt->get_result();
    if ($checkresult->num_rows > 0) {
        echo "Registration number already exists. Please use a different registration number.";
        exit;
    }
    $checkresult->close();
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }
    $sql = "INSERT INTO registrations (student_name, registration_number, email, course, year_of_study, event_category) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $studentName, $registrationNumber, $email, $course, $yearOfStudy, $eventCategory);
    if ($stmt->execute()) {
        echo "registration successful!";
    } else {
        echo "registration failed: " . $stmt->error;
    }
    $stmt->close();    

    echo "Student Name: " . $studentName . "<br>";
    echo "Course: " . $course . "<br>";
    echo "Year of Study: " . $yearOfStudy . "<br>";
    echo "Event Category: " . $eventCategory . "<br>";
    echo "Registration Number: " . $registrationNumber . "<br>";
    echo "Email: " . $email;

}

?>