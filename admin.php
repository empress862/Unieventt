<?php
include 'db_connect.php';
?>
<?php
$sql = "SELECT * FROM registrations";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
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
                echo "<td>" . $row["student_name"] . "</td>";
                echo "<td>" . $row["registration_number"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["course"] . "</td>";
                echo "<td>" . $row["year_of_study"] . "</td>";
                echo "<td>" . $row["event_category"] . "</td>";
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