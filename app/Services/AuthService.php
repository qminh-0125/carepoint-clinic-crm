<?php

final class AuthService
{
    public function __construct(private UserRepository $users)
    {
    }

    public function login(array $input): array
    {
        $email = trim($input['email'] ?? '');
        $password = (string) ($input['password'] ?? '');
        $errors = [];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không hợp lệ.';
        }

        if ($password === '') {
            $errors['password'] = 'Vui lòng nhập mật khẩu.';
        }

        if ($errors) {
            return ['success' => false, 'errors' => $errors, 'user' => null];
        }

        $user = $this->users->findActiveByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            log_app_error('Login failed: ' . $email);
            return [
                'success' => false,
                'errors' => ['general' => 'Email hoặc mật khẩu không đúng.'],
                'user' => null,
            ];
        }

        return ['success' => true, 'errors' => [], 'user' => $user];
    }
}
