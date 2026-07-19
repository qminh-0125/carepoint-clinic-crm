<?php

final class PatientService
{
    private array $statuses = ['new', 'contacted', 'scheduled', 'closed'];
    private array $genders = ['male', 'female', 'other'];

    public function __construct(private PatientRepository $patients)
    {
    }

    public function list(array $query): array
    {
        $keyword = trim($query['q'] ?? '');
        $status = in_array($query['status'] ?? '', $this->statuses, true) ? $query['status'] : '';
        $sort = in_array($query['sort'] ?? '', ['id', 'full_name', 'email', 'status', 'created_at'], true)
            ? $query['sort']
            : 'created_at';
        $direction = strtolower($query['direction'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $page = max(1, (int) ($query['page'] ?? 1));
        $limit = 8;

        $totalItems = $this->patients->countAll($keyword, $status);
        $totalPages = max(1, (int) ceil($totalItems / $limit));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $limit;

        return [
            'items' => $this->patients->getPaginated($keyword, $status, $sort, $direction, $limit, $offset),
            'q' => $keyword,
            'status' => $status,
            'sort' => $sort,
            'direction' => $direction,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'statuses' => $this->statuses,
        ];
    }

    public function findForEdit(int $id): ?array
    {
        return $this->patients->findById($id);
    }

    public function create(array $input): array
    {
        [$data, $errors] = $this->validate($input);

        if ($errors) {
            return ['success' => false, 'errors' => $errors, 'old' => $data];
        }

        try {
            $this->patients->create($data);
            return ['success' => true, 'errors' => [], 'old' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['email' => 'Email bệnh nhân đã tồn tại.'], 'old' => $data];
        }
    }

    public function createFromPublicForm(array $input): array
    {
        $input['gender'] = 'other';
        $input['status'] = 'new';
        $input['date_of_birth'] = $input['date_of_birth'] ?? '';

        return $this->create($input);
    }

    public function update(int $id, array $input): array
    {
        if ($id <= 0 || !$this->patients->findById($id)) {
            return ['success' => false, 'errors' => ['general' => 'Bệnh nhân không tồn tại.'], 'old' => $input];
        }

        [$data, $errors] = $this->validate($input);
        if ($errors) {
            return ['success' => false, 'errors' => $errors, 'old' => $data];
        }

        try {
            $this->patients->update($id, $data);
            return ['success' => true, 'errors' => [], 'old' => []];
        } catch (DuplicateRecordException $e) {
            return ['success' => false, 'errors' => ['email' => 'Email bệnh nhân đã tồn tại.'], 'old' => $data];
        }
    }

    public function updateStatus(int $id, string $status): array
    {
        if ($id <= 0 || !$this->patients->findById($id)) {
            return ['success' => false, 'errors' => ['general' => 'Bệnh nhân không tồn tại.'], 'old' => ['status' => $status]];
        }

        if (!in_array($status, $this->statuses, true)) {
            return ['success' => false, 'errors' => ['status' => 'Trạng thái không hợp lệ.'], 'old' => ['status' => $status]];
        }

        $this->patients->updateStatus($id, $status);

        return ['success' => true, 'errors' => [], 'old' => []];
    }

    public function delete(int $id): array
    {
        if ($id <= 0) {
            return ['success' => false, 'errors' => ['general' => 'ID không hợp lệ.']];
        }

        $this->patients->delete($id);
        return ['success' => true, 'errors' => []];
    }

    public function dashboardStats(): array
    {
        return [
            'new' => $this->patients->countByStatus('new'),
            'contacted' => $this->patients->countByStatus('contacted'),
            'scheduled' => $this->patients->countByStatus('scheduled'),
            'today' => $this->patients->countToday(),
        ];
    }

    public function formOptions(): array
    {
        return ['statuses' => $this->statuses, 'genders' => $this->genders];
    }

    private function validate(array $input): array
    {
        $data = [
            'full_name' => trim($input['full_name'] ?? ''),
            'email' => trim($input['email'] ?? ''),
            'phone' => trim($input['phone'] ?? ''),
            'date_of_birth' => trim($input['date_of_birth'] ?? ''),
            'gender' => trim($input['gender'] ?? 'other'),
            'status' => trim($input['status'] ?? 'new'),
            'note' => trim($input['note'] ?? ''),
        ];
        $errors = [];

        if ($data['full_name'] === '') {
            $errors['full_name'] = 'Vui lòng nhập họ tên.';
        } elseif (mb_strlen($data['full_name']) > 120) {
            $errors['full_name'] = 'Họ tên tối đa 120 ký tự.';
        }

        if ($data['email'] === '' || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không hợp lệ.';
        }

        if ($data['phone'] === '' || !preg_match('/^[0-9+\\-\\s]{8,30}$/', $data['phone'])) {
            $errors['phone'] = 'Số điện thoại không hợp lệ.';
        }

        if ($data['date_of_birth'] !== '' && !$this->validDate($data['date_of_birth'])) {
            $errors['date_of_birth'] = 'Ngày sinh không hợp lệ.';
        }

        if (!in_array($data['gender'], $this->genders, true)) {
            $data['gender'] = 'other';
        }

        if (!in_array($data['status'], $this->statuses, true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        if (mb_strlen($data['note']) > 500) {
            $errors['note'] = 'Ghi chú tối đa 500 ký tự.';
        }

        $data['date_of_birth'] = $data['date_of_birth'] === '' ? null : $data['date_of_birth'];
        $data['note'] = $data['note'] === '' ? null : $data['note'];

        return [$data, $errors];
    }

    private function validDate(string $date): bool
    {
        $value = DateTime::createFromFormat('Y-m-d', $date);

        return $value && $value->format('Y-m-d') === $date;
    }
}
