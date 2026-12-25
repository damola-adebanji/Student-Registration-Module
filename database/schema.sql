CREATE DATABASE IF NOT EXISTS student_registration
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE student_registration;

CREATE TABLE IF NOT EXISTS students (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admission_number VARCHAR(30)  NOT NULL UNIQUE,
    first_name       VARCHAR(100) NOT NULL,
    last_name        VARCHAR(100) NOT NULL,
    date_of_birth    DATE         NOT NULL,
    gender           VARCHAR(10)  NOT NULL,
    class_name       VARCHAR(50)  NOT NULL,
    email            VARCHAR(150) NULL,
    phone            VARCHAR(20)  NULL,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);