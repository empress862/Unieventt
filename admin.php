<?php
include 'db_connect.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$sql = "SELECT * FROM registrations ORDER BY created_at DESC, id DESC";
$result = $conn->query($sql);
$totalRegistrations = $result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admin overview of student event registrations at UniEvent.">
    <title>Registered Students | UniEvent Admin</title>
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
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 5v14"></path>
                        <path d="M5 12h14"></path>
                    </svg>
                    New registration
                </a>
            </nav>
        </div>
    </header>

    <main class="container admin-main">
        <div class="admin-heading">
            <div class="admin-intro">
                <span class="eyebrow">Admin overview</span>
                <h1>Registered students</h1>
                <p class="page-subtitle">Every registration submitted through UniEvent, in one place. Newest entries appear first.</p>
            </div>
            <div class="stat-card">
                <span class="stat-value"><?= $totalRegistrations ?></span>
                <span class="stat-label">Total <?= $totalRegistrations === 1 ? 'registration' : 'registrations' ?></span>
            </div>
        </div>

        <section class="table-card" aria-label="Student registrations">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Student name</th>
                            <th scope="col">Registration number</th>
                            <th scope="col">Email</th>
                            <th scope="col">Course</th>
                            <th scope="col">Year of study</th>
                            <th scope="col">Event category</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($totalRegistrations > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td class="cell-name" data-label="Student name"><?= e($row["student_name"]) ?></td>
                                    <td data-label="Registration number"><span class="reg-code"><?= e($row["registration_number"]) ?></span></td>
                                    <td class="cell-email" data-label="Email"><?= e($row["email"]) ?></td>
                                    <td data-label="Course"><?= e($row["course"]) ?></td>
                                    <td data-label="Year of study"><?= e($row["year_of_study"]) ?></td>
                                    <td data-label="Event category"><span class="pill"><?= e($row["event_category"]) ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr class="empty-row">
                                <td colspan="6" class="empty-cell">
                                    <div class="empty-state">
                                        <span class="empty-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 5h16v14H4z"></path>
                                                <path d="M4 9h16"></path>
                                                <path d="M8 13h8"></path>
                                            </svg>
                                        </span>
                                        <h3>No registrations yet</h3>
                                        <p>Student registrations will appear here as soon as they sign up for an event.</p>
                                        <a class="btn btn-primary btn-sm" href="index.html">Open registration form</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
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
