<?php

class Auth {

    private static function ensureSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function admin() {
        self::ensureSession();
        if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "admin") {
            die("Unauthorized access.");
        }
    }

    public static function organizer() {
        self::ensureSession();
        if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "organizer") {
            die("Unauthorized access.");
        }
    }

    public static function user() {
        self::ensureSession();
        if (!isset($_SESSION["user_role"]) || $_SESSION["user_role"] !== "user") {
            die("Unauthorized access.");
        }
    }
}
