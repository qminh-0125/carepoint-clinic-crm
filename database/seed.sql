USE carepoint_clinic_crm;

INSERT INTO users (name, email, password_hash, role, status) VALUES
('Trần Quang Minh', 'admin@carepoint.test', '$2y$12$Rd9oNVSdp5JzYRE573NB8eU8s6OCuLqmdQNYYs3CU4E9V56HOmmQi', 'admin', 'active'),
('CarePoint Staff', 'staff@carepoint.test', '$2y$12$Rd9oNVSdp5JzYRE573NB8eU8s6OCuLqmdQNYYs3CU4E9V56HOmmQi', 'staff', 'active');

INSERT INTO patients (full_name, email, phone, date_of_birth, gender, status, note) VALUES
('Nguyễn An', 'nguyen.an@example.com', '0901000001', '1998-03-12', 'male', 'new', 'Cần tư vấn khám tổng quát.'),
('Trần Bích', 'tran.bich@example.com', '0901000002', '1997-06-22', 'female', 'contacted', 'Đã gọi xác nhận thông tin.'),
('Lê Chi', 'le.chi@example.com', '0901000003', '2000-01-15', 'female', 'scheduled', 'Hẹn khám răng.'),
('Phạm Dũng', 'pham.dung@example.com', '0901000004', '1989-11-09', 'male', 'closed', 'Đã hoàn tất tư vấn.'),
('Hoàng Gia', 'hoang.gia@example.com', '0901000005', '1994-09-04', 'male', 'new', 'Muốn khám da liễu.'),
('Đỗ Hà', 'do.ha@example.com', '0901000006', '1995-05-30', 'female', 'contacted', 'Cần gọi lại buổi chiều.'),
('Vũ Khánh', 'vu.khanh@example.com', '0901000007', '1988-12-18', 'male', 'scheduled', 'Hẹn khoa tim mạch.'),
('Bùi Lâm', 'bui.lam@example.com', '0901000008', '1992-02-21', 'other', 'new', 'Đang so sánh lịch khám.'),
('Đặng Mai', 'dang.mai@example.com', '0901000009', '1999-07-19', 'female', 'contacted', 'Hỏi về bảo hiểm.'),
('Ngô Nam', 'ngo.nam@example.com', '0901000010', '1991-10-25', 'male', 'scheduled', 'Hẹn khám nhi cho con.'),
('Phan Oanh', 'phan.oanh@example.com', '0901000011', '1993-04-16', 'female', 'closed', 'Không còn nhu cầu.'),
('Cao Phúc', 'cao.phuc@example.com', '0901000012', '1987-08-11', 'male', 'new', 'Cần tư vấn giá.'),
('Tạ Quyên', 'ta.quyen@example.com', '0901000013', '1996-01-29', 'female', 'scheduled', 'Hẹn khám tổng quát.'),
('Lý Sơn', 'ly.son@example.com', '0901000014', '1990-03-03', 'male', 'contacted', 'Đã gửi bảng giá.'),
('Mai Trang', 'mai.trang@example.com', '0901000015', '2001-12-24', 'female', 'new', 'Đăng ký từ form công khai.'),
('Dương Uyên', 'duong.uyen@example.com', '0901000016', '1998-02-14', 'female', 'scheduled', 'Hẹn nha khoa.'),
('Trương Việt', 'truong.viet@example.com', '0901000017', '1985-09-20', 'male', 'closed', 'Đã chuyển sang lịch hẹn.'),
('Lâm Xuân', 'lam.xuan@example.com', '0901000018', '1997-11-02', 'other', 'new', 'Cần liên hệ sớm.'),
('Kiều Yến', 'kieu.yen@example.com', '0901000019', '1994-06-06', 'female', 'contacted', 'Hỏi lịch cuối tuần.'),
('Hà Dũng', 'ha.zung@example.com', '0901000020', '1992-05-05', 'male', 'scheduled', 'Hẹn khoa da liễu.');

INSERT INTO appointments
(patient_id, appointment_code, patient_name, patient_email, patient_phone, appointment_date, appointment_time, department, status, note)
VALUES
(1, 'APT-20260720-001', 'Nguyễn An', 'nguyen.an@example.com', '0901000001', '2026-07-20', '08:30:00', 'general', 'pending', 'Khám tổng quát lần đầu.'),
(2, 'APT-20260720-002', 'Trần Bích', 'tran.bich@example.com', '0901000002', '2026-07-20', '09:00:00', 'dermatology', 'confirmed', 'Tái khám da.'),
(3, 'APT-20260721-003', 'Lê Chi', 'le.chi@example.com', '0901000003', '2026-07-21', '10:00:00', 'dental', 'confirmed', 'Cạo vôi răng.'),
(4, 'APT-20260721-004', 'Phạm Dũng', 'pham.dung@example.com', '0901000004', '2026-07-21', '13:30:00', 'general', 'done', 'Đã khám xong.'),
(5, 'APT-20260722-005', 'Hoàng Gia', 'hoang.gia@example.com', '0901000005', '2026-07-22', '14:00:00', 'dermatology', 'pending', 'Tư vấn da liễu.'),
(6, 'APT-20260722-006', 'Đỗ Hà', 'do.ha@example.com', '0901000006', '2026-07-22', '15:30:00', 'general', 'cancelled', 'Bệnh nhân đổi lịch.'),
(7, 'APT-20260723-007', 'Vũ Khánh', 'vu.khanh@example.com', '0901000007', '2026-07-23', '08:45:00', 'cardiology', 'confirmed', 'Kiểm tra huyết áp.'),
(8, 'APT-20260723-008', 'Bùi Lâm', 'bui.lam@example.com', '0901000008', '2026-07-23', '11:00:00', 'general', 'pending', 'Cần xác nhận lại.'),
(9, 'APT-20260724-009', 'Đặng Mai', 'dang.mai@example.com', '0901000009', '2026-07-24', '09:15:00', 'pediatrics', 'confirmed', 'Khám cho bé.'),
(10, 'APT-20260724-010', 'Ngô Nam', 'ngo.nam@example.com', '0901000010', '2026-07-24', '10:45:00', 'pediatrics', 'pending', 'Khám nhi.'),
(11, 'APT-20260725-011', 'Phan Oanh', 'phan.oanh@example.com', '0901000011', '2026-07-25', '13:00:00', 'dental', 'done', 'Đã điều trị.'),
(12, 'APT-20260725-012', 'Cao Phúc', 'cao.phuc@example.com', '0901000012', '2026-07-25', '14:30:00', 'general', 'pending', 'Cần hồ sơ cũ.'),
(13, 'APT-20260726-013', 'Tạ Quyên', 'ta.quyen@example.com', '0901000013', '2026-07-26', '08:00:00', 'general', 'confirmed', 'Khám sức khỏe.'),
(14, 'APT-20260726-014', 'Lý Sơn', 'ly.son@example.com', '0901000014', '2026-07-26', '09:30:00', 'cardiology', 'pending', 'Tư vấn tim mạch.'),
(15, 'APT-20260727-015', 'Mai Trang', 'mai.trang@example.com', '0901000015', '2026-07-27', '10:30:00', 'dermatology', 'confirmed', 'Khám mụn.'),
(16, 'APT-20260727-016', 'Dương Uyên', 'duong.uyen@example.com', '0901000016', '2026-07-27', '11:30:00', 'dental', 'confirmed', 'Nha khoa.'),
(17, 'APT-20260728-017', 'Trương Việt', 'truong.viet@example.com', '0901000017', '2026-07-28', '13:45:00', 'general', 'done', 'Đã hoàn tất.'),
(18, 'APT-20260728-018', 'Lâm Xuân', 'lam.xuan@example.com', '0901000018', '2026-07-28', '15:00:00', 'general', 'pending', 'Lấy thông tin ban đầu.'),
(19, 'APT-20260729-019', 'Kiều Yến', 'kieu.yen@example.com', '0901000019', '2026-07-29', '08:15:00', 'pediatrics', 'confirmed', 'Khám nhi.'),
(20, 'APT-20260729-020', 'Hà Dũng', 'ha.zung@example.com', '0901000020', '2026-07-29', '16:00:00', 'dermatology', 'pending', 'Tư vấn da liễu.');
