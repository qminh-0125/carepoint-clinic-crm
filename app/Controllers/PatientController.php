<?php

final class PatientController
{
    public function __construct(private PatientService $patients)
    {
    }

    public function index(): void
    {
        require_login();
        $data = $this->patients->list($_GET);
        $data['title'] = 'Quản lý bệnh nhân';

        render('patients/index', $data);
    }

    public function create(): void
    {
        require_login();

        render('patients/create', [
            'title' => 'Thêm bệnh nhân',
            'errors' => [],
            'old' => [],
            ...$this->patients->formOptions(),
        ]);
    }

    public function store(): void
    {
        require_login();
        verify_csrf();

        $result = $this->patients->create($_POST);
        if ($result['success']) {
            flash('success', 'Đã thêm bệnh nhân.');
            redirect('/patients');
        }

        render('patients/create', [
            'title' => 'Thêm bệnh nhân',
            'errors' => $result['errors'],
            'old' => $result['old'],
            ...$this->patients->formOptions(),
        ]);
    }

    public function edit(): void
    {
        require_login();
        $patient = $this->patients->findForEdit((int) ($_GET['id'] ?? 0));

        if (!$patient) {
            render('errors/404', ['title' => 'Không tìm thấy bệnh nhân'], 404);
            return;
        }

        render('patients/edit', [
            'title' => 'Sửa bệnh nhân',
            'patient' => $patient,
            'errors' => [],
            'old' => $patient,
            'statusOnly' => !is_admin(),
            ...$this->patients->formOptions(),
        ]);
    }

    public function update(): void
    {
        require_login();
        verify_csrf();

        $id = (int) ($_POST['id'] ?? 0);
        $result = is_admin()
            ? $this->patients->update($id, $_POST)
            : $this->patients->updateStatus($id, trim($_POST['status'] ?? ''));
        if ($result['success']) {
            flash('success', 'Đã cập nhật bệnh nhân.');
            redirect('/patients');
        }

        render('patients/edit', [
            'title' => 'Sửa bệnh nhân',
            'patient' => ['id' => $id],
            'errors' => $result['errors'],
            'old' => $result['old'],
            'statusOnly' => !is_admin(),
            ...$this->patients->formOptions(),
        ]);
    }

    public function delete(): void
    {
        require_admin();
        verify_csrf();

        $result = $this->patients->delete((int) ($_POST['id'] ?? 0));
        flash($result['success'] ? 'success' : 'error', $result['success'] ? 'Đã xóa bệnh nhân.' : 'Không thể xóa bệnh nhân.');
        redirect('/patients');
    }
}
