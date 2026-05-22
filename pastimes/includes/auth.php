<?php
/*
 * Authentication endpoints handled inside login.php / register.php.
 * This file exists to centralise the verify_password logic if needed
 * by future protected pages.
 */

require_once __DIR__ . '/functions.php';

function attempt_login($email, $password) {
    $user = find_user_by_email($email);
    if (!$user) return false;

    if (password_verify($password, $user['password'])) {
        // Don't keep the password hash in the session
        unset($user['password']);
        $_SESSION['user'] = $user;
        return true;
    }
    return false;
}

function logout_user() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
