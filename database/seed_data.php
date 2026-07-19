<?php

$config = require __DIR__ . '/../config/database.php';

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    $config['host'],
    $config['database'],
    $config['charset']
);

$db = new PDO($dsn, $config['username'], $config['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

$names = ['An', 'Bình', 'Chi', 'Dũng', 'Hà', 'Khang', 'Linh', 'Minh', 'Ngân', 'Phúc'];
$statuses = ['new', 'contacted', 'scheduled', 'closed'];
$genders = ['male', 'female', 'other'];
$departments = ['general', 'dental', 'cardiology', 'dermatology', 'pediatrics'];
$appointmentStatuses = ['pending', 'confirmed', 'done', 'cancelled'];

$db->beginTransaction();

try {
    $patientSql = "INSERT IGNORE INTO patients
        (full_name, email, phone, date_of_birth, gender, status, note)
        VALUES
        (:full_name, :email, :phone, :date_of_birth, :gender, :status, :note)";
    $patientStmt = $db->prepare($patientSql);

    $findPatient = $db->prepare('SELECT id FROM patients WHERE email = :email LIMIT 1');

    $appointmentSql = "INSERT IGNORE INTO appointments
        (patient_id, appointment_code, patient_name, patient_email, patient_phone,
         appointment_date, appointment_time, department, status, note)
        VALUES
        (:patient_id, :appointment_code, :patient_name, :patient_email, :patient_phone,
         :appointment_date, :appointment_time, :department, :status, :note)";
    $appointmentStmt = $db->prepare($appointmentSql);

    for ($i = 1; $i <= 150; $i++) {
        $name = 'Bệnh nhân ' . $names[$i % count($names)] . ' ' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
        $email = 'lab6.seed.' . str_pad((string) $i, 3, '0', STR_PAD_LEFT) . '@example.com';
        $phone = '0912' . str_pad((string) $i, 6, '0', STR_PAD_LEFT);

        $patientStmt->execute([
            'full_name' => $name,
            'email' => $email,
            'phone' => $phone,
            'date_of_birth' => sprintf('199%d-%02d-%02d', $i % 10, ($i % 12) + 1, ($i % 27) + 1),
            'gender' => $genders[$i % count($genders)],
            'status' => $statuses[$i % count($statuses)],
            'note' => 'Dữ liệu seed thêm để test phân trang.',
        ]);

        $findPatient->execute(['email' => $email]);
        $patientId = (int) $findPatient->fetchColumn();
        $date = new DateTime('2026-08-01');
        $date->modify('+' . ($i % 45) . ' days');

        $appointmentStmt->execute([
            'patient_id' => $patientId ?: null,
            'appointment_code' => 'APT-SEED-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT),
            'patient_name' => $name,
            'patient_email' => $email,
            'patient_phone' => $phone,
            'appointment_date' => $date->format('Y-m-d'),
            'appointment_time' => sprintf('%02d:%02d:00', 8 + ($i % 8), ($i % 2) * 30),
            'department' => $departments[$i % count($departments)],
            'status' => $appointmentStatuses[$i % count($appointmentStatuses)],
            'note' => 'Lịch hẹn seed thêm.',
        ]);
    }

    $db->commit();
    echo "Đã tạo dữ liệu seed thêm.\n";
} catch (Throwable $e) {
    $db->rollBack();
    echo "Lỗi seed data: " . $e->getMessage() . "\n";
    exit(1);
}
