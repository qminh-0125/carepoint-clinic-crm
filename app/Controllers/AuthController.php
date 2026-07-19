<?php

final class AuthController
{
    public function __construct(private ?AuthService $auth = null)
    {
    }

    public function login(): void
    {
        if (is_logged_in()) {
            redirect('/dashboard');
        }

        render('auth/login', ['title' => 'Đăng nhập', 'errors' => [], 'old' => []]);
    }

    public function handleLogin(): void
    {
        verify_csrf();

        if (!$this->auth) {
            throw new RuntimeException('Auth service is not ready.');
        }

        $result = $this->auth->login($_POST);
        if ($result['success']) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_name'] = $result['user']['name'];
            $_SESSION['user_role'] = $result['user']['role'];
            $_SESSION['last_activity'] = time();
            flash('success', 'Đăng nhập thành công.');
            redirect('/dashboard');
        }

        render('auth/login', [
            'title' => 'Đăng nhập',
            'errors' => $result['errors'],
            'old' => ['email' => trim($_POST['email'] ?? '')],
        ]);
    }

    public function logout(): void
    {
        verify_csrf();

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
        session_start();
        session_regenerate_id(true);
        flash('success', 'Đã đăng xuất.');
        redirect('/login');
    }
}
