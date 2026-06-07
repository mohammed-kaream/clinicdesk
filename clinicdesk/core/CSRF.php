<?php
class CSRF {
    // توليد التوكن وتخزينه في الـ session
    public static function generateToken(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $token = bin2hex(random_bytes(32));
        $_SESSION["csrf_token"] = $token;
        return $token;
    }

    // التحقق من التوكن المرسل مع الفورم
    public static function validateToken(string $token): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
    }
}
