
<?php
use function Dfp40443\alert;

require_once __DIR__ . '/helpers.php';

$messages = [
    'invalid' => 'E-mel atau kata laluan salah.',
    'login'   => 'Sila log masuk dahulu.',
    'timeout' => 'Sesi telah tamat. Sila log masuk semula.',
    'system'  => 'Ralat sistem. Sila cuba sebentar lagi.',
];

$error = (string) filter_input(INPUT_GET, 'error');

$title = 'Log Masuk';

require __DIR__ . '/header.php';
?>

<h1 class="h3 mb-3">Log Masuk</h1>

<?= isset($messages[$error]) ? alert($messages[$error]) : '' ?>

<form method="post" action="login_action.php">

    <label for="email" class="form-label">E-mel</label>

    <input type="email"
           id="email"
           name="email"
           class="form-control mb-3"
           required>

    <label for="password" class="form-label">Kata laluan</label>

    <input type="password"
           id="password"
           name="password"
           class="form-control mb-3"
           required>

    <button type="submit" class="btn btn-primary w-100">
        Log Masuk
    </button>

</form>

<?php require __DIR__ . '/footer.php'; ?>
