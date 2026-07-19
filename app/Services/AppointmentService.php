<?php

final class AppointmentService
{
    private array $statuses = ['pending', 'confirmed', 'done', 'cancelled'];
    private array $departments = ['general', 'dental', 'cardiology', 'dermatology', 'pediatrics'];

    public function __construct(
        private AppointmentRepository $appointments,
        private PatientRepository $patients
    ) {
    }

    public function list(array $query): array
    {
        $keyword = trim($query['q'] ?? '');
        $status = in_array($query['status'] ?? '', $this->statuses, true) ? $query['status'] : '';
        $department = in_array($query['department'] ?? '', $this->departments, true) ? $query['department'] : '';
        $dateFrom = $this->validDate(trim($query['date_from'] ?? '')) ? trim($query['date_from']) : '';
        $dateTo = $this->validDate(trim($query['date_to'] ?? '')) ? trim($query['date_to']) : '';
        $sort = in_array($query['sort'] ?? '', ['id', 'appointment_code', 'patient_name', 'department', 'status', 'appointment_date', 'created_at'], true)
            ? $query['sort']
            : 'appointment_date';
        $direction = strtolower($query['direction'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
        $page = max(1, (int) ($query['page'] ?? 1));
        $limit = 8;

        $totalItems = $this->appointments->countAll($keyword, $status, $department, $dateFrom, $dateTo);
        $totalPages = max(1, (int) ceil($totalItems / $limit));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $limit;

        return [
            'items' => $this->appointments->getPaginated($keyword, $status, $department, $dateFrom, $dateTo, $sort, $direction, $limit, $offset),
            'q' => $keyword,
            'status' => $status,
            'department' => $department,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'sort' => $sort,
            'direction' => $direction,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'statuses' => $this->statuses,
            'departments' => $this->departments,
        ];
    }

    public function findForEdit(int $id): ?array
    {
        return $this->appointments->findById($id);
    }

    public function create(array $input): array
    {
        [$data, $errors] = $this->validate($input);
        if ($errors) {
            return ['success' => false, 'errors' => $errors, 'old' => $data];
        }

        try {
            $this->appointments->transaction(function () use (&$data): void {
                $data['patient_id'] = $this->resolvePatientId($data['patient_email']);
                $this->appointments->create($data);
            });

            return ['success' => true, 'errors' => [], 'old' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['appointment_code' => 'Mã lịch hẹn đã tồn tại.'], 'old' => $data];
        }
    }

    public function update(int $id, array $input): array
    {
        if ($id <= 0 || !$this->appointments->findById($id)) {
            return ['success' => false, 'errors' => ['general' => 'Lịch hẹn không tồn tại.'], 'old' => $input];
        }

        [$data, $errors] = $this->validate($input);
        if ($errors) {
            return ['success' => false, 'errors' => $errors, 'old' => $data];
        }

        $data['patient_id'] = $this->resolvePatientId($data['patient_email']);

        try {
            $this->appointments->update($id, $data);
            return ['success' => true, 'errors' => [], 'old' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['appointment_code' => 'Mã lịch hẹn đã tồn tại.'], 'old' => $data];
        }
    }

    public function updateStatus(int $id, string $status): array
    {
        if ($id <= 0 || !$this->appointments->findById($id)) {
            return ['success' => false, 'errors' => ['general' => 'Lịch hẹn không tồn tại.'], 'old' => ['status' => $status]];
        }

        if (!in_array($status, $this->statuses, true)) {
            return ['success' => false, 'errors' => ['status' => 'Trạng thái không hợp lệ.'], 'old' => ['status' => $status]];
        }

        $this->appointments->updateStatus($id, $status);

        return ['success' => true, 'errors' => [], 'old' => []];
    }

    public function delete(int $id): array
    {
        if ($id <= 0) {
            return ['success' => false, 'errors' => ['general' => 'ID không hợp lệ.']];
        }

        $this->appointments->delete($id);
        return ['success' => true, 'errors' => []];
    }

    public function dashboardStats(): array
    {
        return [
            'pending' => $this->appointments->countByStatus('pending'),
            'confirmed' => $this->appointments->countByStatus('confirmed'),
            'today' => $this->appointments->countToday(),
            'upcoming' => $this->appointments->latestUpcoming(5),
        ];
    }

    public function formOptions(): array
    {
        return ['statuses' => $this->statuses, 'departments' => $this->departments];
    }

    private function validate(array $input): array
    {
        $time = trim($input['appointment_time'] ?? '');
        if (preg_match('/^\\d{2}:\\d{2}$/', $time)) {
            $time .= ':00';
        }

        $data = [
            'appointment_code' => strtoupper(trim($input['appointment_code'] ?? '')),
            'patient_name' => trim($input['patient_name'] ?? ''),
            'patient_email' => trim($input['patient_email'] ?? ''),
            'patient_phone' => trim($input['patient_phone'] ?? ''),
            'appointment_date' => trim($input['appointment_date'] ?? ''),
            'appointment_time' => $time,
            'department' => trim($input['department'] ?? 'general'),
            'status' => trim($input['status'] ?? 'pending'),
            'note' => trim($input['note'] ?? ''),
        ];
        $errors = [];

        if ($data['appointment_code'] === '' || !preg_match('/^[A-Z0-9\\-]{6,40}$/', $data['appointment_code'])) {
            $errors['appointment_code'] = 'Mã lịch hẹn không hợp lệ.';
        }

        if ($data['patient_name'] === '') {
            $errors['patient_name'] = 'Vui lòng nhập tên bệnh nhân.';
        }

        if ($data['patient_email'] === '' || !filter_var($data['patient_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['patient_email'] = 'Email không hợp lệ.';
        }

        if ($data['patient_phone'] === '' || !preg_match('/^[0-9+\\-\\s]{8,30}$/', $data['patient_phone'])) {
            $errors['patient_phone'] = 'Số điện thoại không hợp lệ.';
        }

        if (!$this->validDate($data['appointment_date'])) {
            $errors['appointment_date'] = 'Ngày hẹn không hợp lệ.';
        }

        if (!preg_match('/^\\d{2}:\\d{2}:\\d{2}$/', $data['appointment_time'])) {
            $errors['appointment_time'] = 'Giờ hẹn không hợp lệ.';
        }

        if (!in_array($data['department'], $this->departments, true)) {
            $errors['department'] = 'Chuyên khoa không hợp lệ.';
        }

        if (!in_array($data['status'], $this->statuses, true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        if (mb_strlen($data['note']) > 500) {
            $errors['note'] = 'Ghi chú tối đa 500 ký tự.';
        }

        $data['note'] = $data['note'] === '' ? null : $data['note'];

        return [$data, $errors];
    }

    private function resolvePatientId(string $email): ?int
    {
        $patient = $this->patients->findByEmail($email);

        return $patient ? (int) $patient['id'] : null;
    }

    private function validDate(string $date): bool
    {
        $value = DateTime::createFromFormat('Y-m-d', $date);

        return $value && $value->format('Y-m-d') === $date;
    }
}
