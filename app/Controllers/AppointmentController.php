<?php

final class AppointmentController
{
    public function __construct(private AppointmentService $appointments)
    {
    }

    public function index(): void
    {
        require_login();
        $data = $this->appointments->list($_GET);
        $data['title'] = 'Quản lý lịch hẹn';

        render('appointments/index', $data);
    }

    public function create(): void
    {
        require_login();

        render('appointments/create', [
            'title' => 'Thêm lịch hẹn',
            'errors' => [],
            'old' => [
                'appointment_code' => 'APT-' . date('Ymd') . '-' . random_int(100, 999),
                'appointment_date' => date('Y-m-d'),
                'appointment_time' => '08:30',
            ],
            ...$this->appointments->formOptions(),
        ]);
    }

    public function store(): void
    {
        require_login();
        verify_csrf();

        $result = $this->appointments->create($_POST);
        if ($result['success']) {
            flash('success', 'Đã thêm lịch hẹn.');
            redirect('/appointments');
        }

        render('appointments/create', [
            'title' => 'Thêm lịch hẹn',
            'errors' => $result['errors'],
            'old' => $result['old'],
            ...$this->appointments->formOptions(),
        ]);
    }

    public function edit(): void
    {
        require_login();
        $appointment = $this->appointments->findForEdit((int) ($_GET['id'] ?? 0));

        if (!$appointment) {
            render('errors/404', ['title' => 'Không tìm thấy lịch hẹn'], 404);
            return;
        }

        render('appointments/edit', [
            'title' => 'Sửa lịch hẹn',
            'appointment' => $appointment,
            'errors' => [],
            'old' => $appointment,
            'statusOnly' => !is_admin(),
            ...$this->appointments->formOptions(),
        ]);
    }

    public function update(): void
    {
        require_login();
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);
        $result = is_admin()
            ? $this->appointments->update($id, $_POST)
            : $this->appointments->updateStatus($id, trim($_POST['status'] ?? ''));
        if ($result['success']) {
            flash('success', 'Đã cập nhật lịch hẹn.');
            redirect('/appointments');
        }

        render('appointments/edit', [
            'title' => 'Sửa lịch hẹn',
            'appointment' => ['id' => $id],
            'errors' => $result['errors'],
            'old' => $result['old'],
            'statusOnly' => !is_admin(),
            ...$this->appointments->formOptions(),
        ]);
    }

    public function delete(): void
    {
        require_admin();
        verify_csrf();

        $result = $this->appointments->delete((int) ($_POST['id'] ?? 0));
        flash($result['success'] ? 'success' : 'error', $result['success'] ? 'Đã xóa lịch hẹn.' : 'Không thể xóa lịch hẹn.');
        redirect('/appointments');
    }
}
