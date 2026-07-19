<?php

final class AppointmentRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function countAll(
        string $keyword = '',
        string $status = '',
        string $department = '',
        string $dateFrom = '',
        string $dateTo = ''
    ): int
    {
        $filter = $this->buildFilter($keyword, $status, $department, $dateFrom, $dateTo);
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM appointments ' . $filter['where']);
        $stmt->execute($filter['params']);

        return (int) $stmt->fetchColumn();
    }

    public function getPaginated(
        string $keyword,
        string $status,
        string $department,
        string $dateFrom,
        string $dateTo,
        string $sort,
        string $direction,
        int $limit,
        int $offset
    ): array {
        $sortMap = [
            'id' => 'id',
            'appointment_code' => 'appointment_code',
            'patient_name' => 'patient_name',
            'department' => 'department',
            'status' => 'status',
            'appointment_date' => 'appointment_date',
            'created_at' => 'created_at',
        ];
        $sortColumn = $sortMap[$sort] ?? 'appointment_date';
        $direction = strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC';
        $filter = $this->buildFilter($keyword, $status, $department, $dateFrom, $dateTo);

        $sql = "SELECT id, appointment_code, patient_name, patient_email, patient_phone,
                       appointment_date, appointment_time, department, status, created_at
                FROM appointments
                {$filter['where']}
                ORDER BY {$sortColumn} {$direction}
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);

        foreach ($filter['params'] as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM appointments WHERE id = :id AND deleted_at IS NULL LIMIT 1');
        $stmt->execute(['id' => $id]);
        $appointment = $stmt->fetch();

        return $appointment ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO appointments
                (patient_id, appointment_code, patient_name, patient_email, patient_phone,
                 appointment_date, appointment_time, department, status, note)
                VALUES
                (:patient_id, :appointment_code, :patient_name, :patient_email, :patient_phone,
                 :appointment_date, :appointment_time, :department, :status, :note)";
        $stmt = $this->db->prepare($sql);

        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException('Mã lịch hẹn đã tồn tại.');
            }
            throw $e;
        }
    }

    public function transaction(callable $callback): mixed
    {
        $this->db->beginTransaction();

        try {
            $result = $callback();
            $this->db->commit();

            return $result;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE appointments
                SET patient_id = :patient_id,
                    appointment_code = :appointment_code,
                    patient_name = :patient_name,
                    patient_email = :patient_email,
                    patient_phone = :patient_phone,
                    appointment_date = :appointment_date,
                    appointment_time = :appointment_time,
                    department = :department,
                    status = :status,
                    note = :note
                WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $data['id'] = $id;

        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException('Mã lịch hẹn đã tồn tại.');
            }
            throw $e;
        }
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE appointments SET status = :status WHERE id = :id AND deleted_at IS NULL'
        );

        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE appointments SET deleted_at = NOW() WHERE id = :id AND deleted_at IS NULL');

        return $stmt->execute(['id' => $id]);
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM appointments WHERE status = :status AND deleted_at IS NULL');
        $stmt->execute(['status' => $status]);

        return (int) $stmt->fetchColumn();
    }

    public function countToday(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE() AND deleted_at IS NULL');

        return (int) $stmt->fetchColumn();
    }

    public function latestUpcoming(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT appointment_code, patient_name, appointment_date, appointment_time, department, status
             FROM appointments
             WHERE appointment_date >= CURDATE() AND deleted_at IS NULL
             ORDER BY appointment_date ASC, appointment_time ASC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    private function buildFilter(
        string $keyword,
        string $status,
        string $department,
        string $dateFrom,
        string $dateTo
    ): array
    {
        $where = ['deleted_at IS NULL'];
        $params = [];

        if ($keyword !== '') {
            $where[] = '(appointment_code LIKE :keyword_code OR patient_name LIKE :keyword_name OR patient_email LIKE :keyword_email OR patient_phone LIKE :keyword_phone)';
            $params['keyword_code'] = '%' . $keyword . '%';
            $params['keyword_name'] = '%' . $keyword . '%';
            $params['keyword_email'] = '%' . $keyword . '%';
            $params['keyword_phone'] = '%' . $keyword . '%';
        }

        if ($status !== '') {
            $where[] = 'status = :status';
            $params['status'] = $status;
        }

        if ($department !== '') {
            $where[] = 'department = :department';
            $params['department'] = $department;
        }

        if ($dateFrom !== '') {
            $where[] = 'appointment_date >= :date_from';
            $params['date_from'] = $dateFrom;
        }

        if ($dateTo !== '') {
            $where[] = 'appointment_date <= :date_to';
            $params['date_to'] = $dateTo;
        }

        return [
            'where' => 'WHERE ' . implode(' AND ', $where),
            'params' => $params,
        ];
    }
}
