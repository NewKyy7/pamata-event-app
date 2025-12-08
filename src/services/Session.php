<?php
class SessionService {
    public static function start() {
        if(session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($user) {
        self::start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['full_name'];
    }

    public static function logout() {
        self::start();
        session_unset();
        session_destroy();
    }

    public static function check() {
        self::start();
        return isset($_SESSION['user_id']);
    }
}
