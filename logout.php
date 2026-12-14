<?php
require_once __DIR__ . '/includes.php';

unset($_SESSION['student_id'], $_SESSION['login_old']);
session_regenerate_id(true);

flash_set('success', 'Signed out', 'You have been signed out. See you at the next campus event.');

redirect('index.php');
