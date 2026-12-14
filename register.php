<?php
require_once __DIR__ . '/includes.php';

if (current_student($conn) !== null) {
    redirect('dashboard.php');
}

const UNIEVENT_COURSES = [
    'BBIT',
    'BIT',
    'Computer Science',
    'Information Technology',
    'Business Management',
    'Engineering',
];

$values = [
    'student_name' => '',
    'registration_number' => '',
    'email' => '',
    'course' => '',
    'year_of_study' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $_) {
        $values[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if (!verify_csrf()) {
        $errors['form'] = 'Your form expired. Please submit it again.';
    }

    $name = $values['student_name'];
    if ($name === '') {
        $errors['student_name'] = 'Enter your full name.';
    } elseif (strlen($name) < 2 || strlen($name) > 100) {
        $errors['student_name'] = 'Your name must be between 2 and 100 characters.';
    } elseif (!preg_match("/^[\p{L}\p{M}' .-]+$/u", $name)) {
        $errors['student_name'] = 'Use letters, spaces, apostrophes, hyphens or full stops only.';
    }

    $registrationNumber = $values['registration_number'];
    if ($registrationNumber === '') {
        $errors['registration_number'] = 'Enter your university registration number.';
    } elseif (!preg_match('/^[A-Za-z0-9][A-Za-z0-9\-\/. _]{2,29}$/', $registrationNumber)) {
        $errors['registration_number'] = 'Use 3 to 30 letters, numbers, spaces, full stops, slashes, hyphens or underscores.';
    }

    $email = $values['email'];
    if ($email === '') {
        $errors['email'] = 'Enter your email address.';
    } elseif (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address, for example name@university.ac.ke.';
    }

    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

    if ($password === '') {
        $errors['password'] = 'Choose a password for your profile.';
    } else {
        $passwordError = password_policy_error($password);
        if ($passwordError !== null) {
            $errors['password'] = $passwordError;
        }
    }

    if ($passwordConfirm === '') {
        $errors['password_confirm'] = 'Confirm your password.';
    } elseif ($password !== $passwordConfirm) {
        $errors['password_confirm'] = 'The two passwords do not match.';
    }

    if (!in_array($values['course'], UNIEVENT_COURSES, true)) {
        $errors['course'] = 'Select your course.';
    }

    if (!in_array($values['year_of_study'], ['1', '2', '3', '4', '5', '6'], true)) {
        $errors['year_of_study'] = 'Select your year of study.';
    }

    if (!isset($errors['registration_number'])) {
        $stmt = $conn->prepare('SELECT id FROM students WHERE registration_number = ? LIMIT 1');
        $stmt->bind_param('s', $registrationNumber);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->fetch_assoc()) {
            $errors['registration_number'] = 'That registration number already has a profile. Sign in instead.';
        }
        $result->free();
        $stmt->close();
    }

    if (!isset($errors['email'])) {
        $stmt = $conn->prepare('SELECT id FROM students WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->fetch_assoc()) {
            $errors['email'] = 'That email is already linked to a profile. Sign in instead.';
        }
        $result->free();
        $stmt->close();
    }

    if (!$errors) {
        $yearOfStudy = (int) $values['year_of_study'];
        $passwordHash = hash_password($password);

        $stmt = $conn->prepare(
            'INSERT INTO students (student_name, registration_number, email, password_hash, course, year_of_study)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'sssssi',
            $values['student_name'],
            $values['registration_number'],
            $values['email'],
            $passwordHash,
            $values['course'],
            $yearOfStudy
        );

        try {
            $stmt->execute();
            $studentId = $conn->insert_id;
            $stmt->close();

            unset($_SESSION['csrf_token']);
            session_regenerate_id(true);
            $_SESSION['student_id'] = $studentId;

            flash_set(
                'success',
                'Your profile is ready, ' . student_first_name($values['student_name']) . '.',
                'Your student account has been created.'
            );

            redirect('dashboard.php');
        } catch (mysqli_sql_exception $exception) {
            $stmt->close();

            if ($exception->getCode() === 1062) {
                $errors['registration_number'] = 'That registration number or email is already in use. Sign in instead.';
            } else {
                error_log('UniEvent profile creation failed: ' . $exception->getMessage());
                $errors['form'] = 'We could not create your profile right now. Please try again.';
            }
        }
    }
}

page_start(
    'Create student profile',
    'Create your UniEvent student profile to browse university events, reserve a place, and download entry tickets.',
    [
        ['label' => 'Sign in', 'href' => 'index.php', 'primary' => true],
        ['label' => 'Admin', 'href' => 'admin.php'],
    ]
);
?>
<main class="container auth-main" id="main-content">
    <section class="auth-layout">
        <div class="auth-copy">
            <span class="eyebrow">Student account</span>
            <h1>Create your student account</h1>
            <p class="hero-lead">Register to browse university events, make reservations and access your tickets.</p>

            <ul class="feature-list">
                <li>
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </span>
                    <span class="feature-text">
                        <strong>Account security</strong>
                        <small>Passwords are hashed and never stored as plain text.</small>
                    </span>
                </li>
                <li>
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                            <path d="M3 10h18"></path>
                            <path d="m9 16 2 2 4-4"></path>
                        </svg>
                    </span>
                    <span class="feature-text">
                        <strong>Schedule management</strong>
                        <small>Overlapping event reservations are prevented.</small>
                    </span>
                </li>
                <li>
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 7V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path>
                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"></path>
                            <path d="M8 12h8"></path>
                            <path d="M12 8v8"></path>
                        </svg>
                    </span>
                    <span class="feature-text">
                        <strong>Digital tickets</strong>
                        <small>View and download tickets for your reservations.</small>
                    </span>
                </li>
            </ul>
        </div>

        <div class="auth-panel">
            <div class="form-card auth-card">
                <div class="form-card-header">
                    <span class="form-step">Student registration</span>
                    <h2>Create your profile</h2>
                    <p>Complete all fields to create your account.</p>
                </div>

                <?php if ($errors): ?>
                    <div class="form-alert" role="alert">
                        <span class="form-alert-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 8v5"></path>
                                <path d="M12 17h.01"></path>
                            </svg>
                        </span>
                        <div>
                            <strong>Please check the form</strong>
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="register.php" method="post">
                    <?= csrf_field() ?>

                    <div class="field">
                        <label for="student_name">Full name</label>
                        <input class="control<?= isset($errors['student_name']) ? ' control--error' : '' ?>" type="text" id="student_name" name="student_name" value="<?= e($values['student_name']) ?>" placeholder="e.g. Jane Wanjiku" autocomplete="name" maxlength="100" required<?= isset($errors['student_name']) ? ' aria-invalid="true" aria-describedby="student_name-error"' : '' ?>>
                        <?php if (isset($errors['student_name'])): ?>
                            <p class="field-error" id="student_name-error"><?= e($errors['student_name']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="registration_number">Registration number</label>
                        <input class="control<?= isset($errors['registration_number']) ? ' control--error' : '' ?>" type="text" id="registration_number" name="registration_number" value="<?= e($values['registration_number']) ?>" placeholder="e.g. BBIT/001/2024" autocomplete="username" spellcheck="false" maxlength="30" required<?= isset($errors['registration_number']) ? ' aria-invalid="true" aria-describedby="registration_number-error"' : '' ?>>
                        <?php if (isset($errors['registration_number'])): ?>
                            <p class="field-error" id="registration_number-error"><?= e($errors['registration_number']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="field">
                        <label for="email">Email address</label>
                        <input class="control<?= isset($errors['email']) ? ' control--error' : '' ?>" type="email" id="email" name="email" value="<?= e($values['email']) ?>" placeholder="you@university.ac.ke" autocomplete="email" maxlength="100" required<?= isset($errors['email']) ? ' aria-invalid="true" aria-describedby="email-error"' : '' ?>>
                        <?php if (isset($errors['email'])): ?>
                            <p class="field-error" id="email-error"><?= e($errors['email']) ?></p>
                        <?php endif; ?>
                    </div>

                    <?php
                    render_password_field(
                        'password',
                        'password',
                        'Password',
                        'new-password',
                        $errors['password'] ?? null,
                        'At least 12 characters, including a letter and a number.'
                    );
                    render_password_field(
                        'password_confirm',
                        'password_confirm',
                        'Confirm password',
                        'new-password',
                        $errors['password_confirm'] ?? null
                    );
                    ?>

                    <div class="field-row">
                        <div class="field">
                            <label for="course">Course</label>
                            <select class="control<?= isset($errors['course']) ? ' control--error' : '' ?>" id="course" name="course" required<?= isset($errors['course']) ? ' aria-invalid="true" aria-describedby="course-error"' : '' ?>>
                                <option value="" disabled <?= $values['course'] === '' ? 'selected' : '' ?>>Select course</option>
                                <?php foreach (UNIEVENT_COURSES as $course): ?>
                                    <option value="<?= e($course) ?>" <?= $values['course'] === $course ? 'selected' : '' ?>><?= e($course) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['course'])): ?>
                                <p class="field-error" id="course-error"><?= e($errors['course']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="field">
                            <label for="year_of_study">Year of study</label>
                            <select class="control<?= isset($errors['year_of_study']) ? ' control--error' : '' ?>" id="year_of_study" name="year_of_study" required<?= isset($errors['year_of_study']) ? ' aria-invalid="true" aria-describedby="year_of_study-error"' : '' ?>>
                                <option value="" disabled <?= $values['year_of_study'] === '' ? 'selected' : '' ?>>Select year</option>
                                <?php foreach (['1', '2', '3', '4', '5', '6'] as $year): ?>
                                    <option value="<?= e($year) ?>" <?= $values['year_of_study'] === $year ? 'selected' : '' ?>>Year <?= e($year) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['year_of_study'])): ?>
                                <p class="field-error" id="year_of_study-error"><?= e($errors['year_of_study']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button class="btn btn-primary btn-block" type="submit">
                        Create account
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
                        Use your registration number and password to sign in at any time.
                    </p>
                </form>

                <div class="auth-divider"><span>Already registered?</span></div>

                <a class="btn btn-ghost btn-block" href="index.php">Sign in instead</a>
            </div>
        </div>
    </section>
</main>
<?php page_end(); ?>
