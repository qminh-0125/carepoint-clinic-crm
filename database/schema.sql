CREATE DATABASE IF NOT EXISTS carepoint_clinic_crm
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE carepoint_clinic_crm;

DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS patients;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_status (status),
    INDEX idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    date_of_birth DATE NULL,
    gender ENUM('male', 'female', 'other') NOT NULL DEFAULT 'other',
    status ENUM('new', 'contacted', 'scheduled', 'closed') NOT NULL DEFAULT 'new',
    note TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    INDEX idx_patients_status_created (status, created_at),
    INDEX idx_patients_active_status_created (deleted_at, status, created_at),
    INDEX idx_patients_created_at (created_at),
    INDEX idx_patients_phone (phone),
    INDEX idx_patients_deleted_at (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NULL,
    appointment_code VARCHAR(40) NOT NULL UNIQUE,
    patient_name VARCHAR(120) NOT NULL,
    patient_email VARCHAR(150) NOT NULL,
    patient_phone VARCHAR(30) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    department ENUM('general', 'dental', 'cardiology', 'dermatology', 'pediatrics') NOT NULL DEFAULT 'general',
    status ENUM('pending', 'confirmed', 'done', 'cancelled') NOT NULL DEFAULT 'pending',
    note TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    CONSTRAINT fk_appointments_patient
        FOREIGN KEY (patient_id) REFERENCES patients(id)
        ON DELETE SET NULL,
    INDEX idx_appointments_status_date (status, appointment_date),
    INDEX idx_appointments_active_status_date (deleted_at, status, appointment_date),
    INDEX idx_appointments_date (appointment_date),
    INDEX idx_appointments_patient_email (patient_email),
    INDEX idx_appointments_deleted_at (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
