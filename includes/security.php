<?php
// Security functions
function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function secure_redirect($url) {
    header('Location: ' . $url);
    exit();
}

function log_error($message, $file = 'error.log') {
    error_log(date('[Y-m-d H:i:s] ') . $message . PHP_EOL, 3, $file);
}
?>