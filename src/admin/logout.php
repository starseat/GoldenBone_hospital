<?php
require __DIR__ . '/../inc/bootstrap.php';

if (is_post() && csrf_ok()) {
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', ['expires' => 1, 'path' => $p['path'], 'httponly' => true, 'samesite' => 'Lax', 'secure' => $p['secure']]);
    session_destroy();
}
header('Location: ../index.php');
