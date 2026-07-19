<?php

final class PublicPatientController
{
    public function __construct(private ?PatientService $patients = null)
    {
    }

    public function create(): void
    {
        render('public-patients/create', [
            'title' => 'Đăng ký tư vấn khám',
            'errors' => [],
            'old' => [],
        ]);
    }

    public function store(): void
    {
        verify_csrf();

        if (!$this->patients) {
            throw new RuntimeException('Patient service is not ready.');
        }

        if (trim($_POST['website'] ?? '') !== '') {
            render('public-patients/create', [
                'title' => 'Đăng ký tư vấn khám',
                'errors' => ['general' => 'Yêu cầu không hợp lệ.'],
                'old' => $_POST,
            ]);
            return;
        }

        $lastPost = (int) ($_SESSION['public_patient_last_post'] ?? 0);
        if ($lastPost > 0 && time() - $lastPost < 5) {
            render('public-patients/create', [
                'title' => 'Đăng ký tư vấn khám',
                'errors' => ['general' => 'Bạn gửi quá nhanh, vui lòng thử lại sau vài giây.'],
                'old' => $_POST,
            ]);
            return;
        }

        $_SESSION['public_patient_last_post'] = time();
        $result = $this->patients->createFromPublicForm($_POST);

        if ($result['success']) {
            flash('success', 'Đã gửi thông tin tư vấn thành công.');
            redirect('/public-patients/create?success=1');
        }

        render('public-patients/create', [
            'title' => 'Đăng ký tư vấn khám',
            'errors' => $result['errors'],
            'old' => $result['old'],
        ]);
    }
}
