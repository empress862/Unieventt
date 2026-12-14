<?php
include 'db_connect.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$sql = "SELECT * FROM registrations";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <h1>Admin Panel</h1>
    <h2>Registered Students</h2>
    <div class="table-container">
    <table border="1">
        <tr>
            <th>Student Name</th>
            <th>Registration Number</th>
            <th>Email</th>
            <th>Course</th>
            <th>Year of Study</th>
            <th>Event Category</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . e($row["student_name"]) . "</td>";
                echo "<td>" . e($row["registration_number"]) . "</td>";
                echo "<td>" . e($row["email"]) . "</td>";
                echo "<td>" . e($row["course"]) . "</td>";
                echo "<td>" . e($row["year_of_study"]) . "</td>";
                echo "<td>" . e($row["event_category"]) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No registrations found.</td></tr>";
        }
        ?>
    </table>
    </div>
</body>
</html>
