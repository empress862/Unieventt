<?php
require_once __DIR__ . '/includes.php';

if (current_student($conn) !== null) {
    redirect('dashboard.php');
}

$flash = flash_get();
$values = [
    'registration_number' => '',
    'email' => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['registration_number'] = trim((string) ($_POST['registration_number'] ?? ''));
    $values['email'] = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

    if (!verify_csrf()) {
        $errors['form'] = 'Your form expired. Please submit it again.';
    }

    if ($values['registration_number'] === '') {
        $errors['registration_number'] = 'Enter your university registration number.';
    }

    if ($values['email'] === '') {
        $errors['email'] = 'Enter the email address linked to your profile.';
    } elseif (strlen($values['email']) > 100 || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    $passwordError = password_policy_error($password);
    if ($password === '') {
        $errors['password'] = 'Choose a password for your profile.';
    } elseif ($passwordError !== null) {
        $errors['password'] = $passwordError;
    }

    if ($passwordConfirm === '') {
        $errors['password_confirm'] = 'Confirm your new password.';
    } elseif ($password !== $passwordConfirm) {
        $errors['password_confirm'] = 'The two passwords do not match.';
    }

    $ipBinary = auth_client_ip();

    if (!$errors && auth_is_throttled($conn, 'password_setup', $values['registration_number'], $ipBinary)) {
        $errors['form'] = 'Too many attempts. Wait ' . UNIEVENT_AUTH_WINDOW_MINUTES . ' minutes before trying again.';
    }

    if (!$errors) {
        $stmt = $conn->prepare(
            'SELECT id, student_name, password_hash
             FROM students
             WHERE registration_number = ? AND email = ?
             LIMIT 1'
        );
        $stmt->bind_param('ss', $values['registration_number'], $values['email']);
        $stmt->execute();
        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
        $result->free();
        $stmt->close();

        if (!$student) {
            record_auth_failure($conn, 'password_setup', $values['registration_number'], $ipBinary);
            $errors['form'] = 'We could not verify that profile. Check your registration number and email.';
        } elseif (!empty($student['password_hash'])) {
            record_auth_failure($conn, 'password_setup', $values['registration_number'], $ipBinary);
            $errors['form'] = 'That profile already has a password. Sign in instead.';
        } else {
            $passwordHash = hash_password($password);
            $studentId = (int) $student['id'];
            $update = $conn->prepare('UPDATE students SET password_hash = ? WHERE id = ?');
            $update->bind_param('si', $passwordHash, $studentId);
            $update->execute();
            $update->close();

            clear_auth_failures($conn, 'password_setup', $values['registration_number']);

            unset($_SESSION['csrf_token']);
            session_regenerate_id(true);
            $_SESSION['student_id'] = $studentId;

            flash_set(
                'success',
                'Your password is set, ' . student_first_name($student['student_name']) . '.',
                'You are signed in. Use your registration number and new password next time.'
            );

            redirect('dashboard.php');
        }
    }
}

page_start(
    'Set your password',
    'Set a password for your existing UniEvent student profile.',
    [
        ['label' => 'Sign in', 'href' => 'index.php', 'primary' => true],
        ['label' => 'Create profile', 'href' => 'register.php'],
    ]
);
?>
<main class="container auth-main" id="main-content">
    <?php render_flash($flash); ?>

    <section class="auth-layout">
        <div class="auth-copy">
            <span class="eyebrow">Existing account</span>
            <h1>Set a password for your account</h1>
            <p class="hero-lead">If your account predates password sign-in, verify your details and choose a password.</p>

            <ul class="feature-list">
                <li>
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </span>
                    <span class="feature-text">
                        <strong>Existing reservations retained</strong>
                        <small>Existing profiles keep their reservations and tickets.</small>
                    </span>
                </li>
                <li>
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                    </span>
                    <span class="feature-text">
                        <strong>Secure password storage</strong>
                        <small>Your password is stored as a hash, not plain text.</small>
                    </span>
                </li>
                <li>
                    <span class="feature-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"></path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                    </span>
                    <span class="feature-text">
                        <strong>Sign-in protection</strong>
                        <small>Repeated failed attempts are rate limited.</small>
                    </span>
                </li>
            </ul>
        </div>

        <div class="auth-panel">
            <div class="form-card auth-card">
                <div class="form-card-header">
                    <span class="form-step">Existing student</span>
                    <h2>Set your password</h2>
                    <p>Verify your profile, then choose a password with at least 12 characters.</p>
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

                <form action="set_password.php" method="post">
                    <?= csrf_field() ?>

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
                        'New password',
                        'new-password',
                        $errors['password'] ?? null,
                        'At least 12 characters, including a letter and a number.'
                    );
                    render_password_field(
                        'password_confirm',
                        'password_confirm',
                        'Confirm new password',
                        'new-password',
                        $errors['password_confirm'] ?? null
                    );
                    ?>

                    <button class="btn btn-primary btn-block" type="submit">
                        Save password and sign in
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
                        Already have a password? Sign in normally.
                    </p>
                </form>

                <div class="auth-divider"><span>Back to your account</span></div>

                <a class="btn btn-ghost btn-block" href="index.php">Sign in instead</a>
            </div>
        </div>
    </section>
</main>
<?php page_end(); ?>
