<?php
/* Utilidades de sesión y control de acceso */
class Auth {
    public static function check(): bool {
        return isset($_SESSION['login']) && $_SESSION['login'] === 1;
    }

    public static function userId(): int {
        return (int)($_SESSION['userId'] ?? 0);
    }

    public static function userName(): string {
        return (string)($_SESSION['userName'] ?? '');
    }

    public static function login(User $user): void {
        session_regenerate_id(true); // evita fijación de sesión
        $_SESSION['login']     = 1;
        $_SESSION['userId']    = $user->getId();
        $_SESSION['userName']  = $user->getName();
        $_SESSION['userEmail'] = $user->getEmail();
    }

    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    /** Si no hay sesión, manda al login. */
    public static function requireLogin(): void {
        if (!self::check()) {
            flash('warning', 'Debes iniciar sesión para acceder a esa sección.');
            redirect('login');
        }
    }
}
