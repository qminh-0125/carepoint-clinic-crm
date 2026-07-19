<?php

final class PatientRepository
{
    public function __construct(private PDO $db)
    {
    }

    public function countAll(string $keyword = '', string $status = ''): int
    {
        $filter = $this->buildFilter($keyword, $status);
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM patients ' . $filter['where']);
        $stmt->execute($filter['params']);

        return (int) $stmt->fetchColumn();
    }

    public function getPaginated(
        string $keyword,
        string $status,
        string $sort,
        string $direction,
        int $limit,
        int $offset
    ): array {
        $sortMap = [
            'id' => 'id',
            'full_name' => 'full_name',
            'email' => 'email',
            'status' => 'status',
            'created_at' => 'created_at',
        ];
        $sortColumn = $sortMap[$sort] ?? 'created_at';
        $direction = strtoupper($direction) === 'ASC' ? 'ASC' : 'DESC';
        $filter = $this->buildFilter($keyword, $status);

        $sql = "SELECT id, full_name, email, phone, gender, status, created_at
                FROM patients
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
        $stmt = $this->db->prepare('SELECT * FROM patients WHERE id = :id AND deleted_at IS NULL LIMIT 1');
        $stmt->execute(['id' => $id]);
        $patient = $stmt->fetch();

        return $patient ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM patients WHERE email = :email AND deleted_at IS NULL LIMIT 1');
        $stmt->execute(['email' => $email]);
        $patient = $stmt->fetch();

        return $patient ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO patients
                (full_name, email, phone, date_of_birth, gender, status, note)
                VALUES
                (:full_name, :email, :phone, :date_of_birth, :gender, :status, :note)";
        $stmt = $this->db->prepare($sql);

        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException('Email bệnh nhân đã tồn tại.');
            }
            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE patients
                SET full_name = :full_name,
                    email = :email,
                    phone = :phone,
                    date_of_birth = :date_of_birth,
                    gender = :gender,
                    status = :status,
                    note = :note
                WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->db->prepare($sql);
        $data['id'] = $id;

        try {
            return $stmt->execute($data);
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062) {
                throw new DuplicateRecordException('Email bệnh nhân đã tồn tại.');
            }
            throw $e;
        }
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE patients SET status = :status WHERE id = :id AND deleted_at IS NULL'
        );

        return $stmt->execute(['id' => $id, 'status' => $status]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE patients SET deleted_at = NOW() WHERE id = :id AND deleted_at IS NULL');

        return $stmt->execute(['id' => $id]);
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM patients WHERE status = :status AND deleted_at IS NULL');
        $stmt->execute(['status' => $status]);

        return (int) $stmt->fetchColumn();
    }

    public function countToday(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM patients WHERE DATE(created_at) = CURDATE() AND deleted_at IS NULL');

        return (int) $stmt->fetchColumn();
    }

    private function buildFilter(string $keyword, string $status): array
    {
        $where = ['deleted_at IS NULL'];
        $params = [];

        if ($keyword !== '') {
            $where[] = '(full_name LIKE :keyword_name OR email LIKE :keyword_email OR phone LIKE :keyword_phone)';
            $params['keyword_name'] = '%' . $keyword . '%';
            $params['keyword_email'] = '%' . $keyword . '%';
            $params['keyword_phone'] = '%' . $keyword . '%';
        }

        if ($status !== '') {
            $where[] = 'status = :status';
            $params['status'] = $status;
        }

        return [
            'where' => 'WHERE ' . implode(' AND ', $where),
            'params' => $params,
        ];
    }
}
