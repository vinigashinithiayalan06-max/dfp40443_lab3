
<?php

use function Dfp40443\load_users;

require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/helpers.php';

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// Validate input
$email = (string) filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = (string) filter_input(INPUT_POST, 'password');

// Load users
try {
    $users = load_users(__DIR__ . '/users.php');

} catch (\RuntimeException $ex) {

    error_log($ex->getMessage());

    header('Location: login.php?error=system');
    exit;
}

// Verify login details
$user = $users[$email] ?? null;

if ($user && password_verify($password, $user['hash'])) {

    session_regenerate_id(true);

    $_SESSION['authenticated'] = true;
    $_SESSION['name'] = $user['name'];
    $_SESSION['last_activity'] = time();

    header('Location: dashboard.php');
    exit;
}

// Invalid login
header('Location: login.php?error=invalid');
exit;
