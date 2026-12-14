<?php
require_once __DIR__ . '/includes.php';

unset($_SESSION['student_id'], $_SESSION['login_old'], $_SESSION['csrf_token']);
session_regenerate_id(true);

flash_set('success', 'Signed out', 'You have been signed out.');

redirect('index.php');
