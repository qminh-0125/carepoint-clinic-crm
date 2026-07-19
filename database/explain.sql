USE carepoint_clinic_crm;

EXPLAIN
SELECT id, full_name, email, phone, status, created_at
FROM patients
WHERE status = 'new'
  AND deleted_at IS NULL
ORDER BY created_at DESC
LIMIT 8 OFFSET 0;

EXPLAIN
SELECT id, appointment_code, patient_name, patient_email, appointment_date, status
FROM appointments
WHERE status = 'confirmed'
  AND deleted_at IS NULL
  AND appointment_date BETWEEN '2026-07-20' AND '2026-07-29'
ORDER BY appointment_date ASC
LIMIT 8 OFFSET 0;
