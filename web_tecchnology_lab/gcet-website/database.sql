-- Import this file in phpMyAdmin (Import tab)
CREATE DATABASE IF NOT EXISTS college_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE college_db;

CREATE TABLE IF NOT EXISTS admissions (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  student_name VARCHAR(60)  NOT NULL,
  roll_number  VARCHAR(20)  NOT NULL UNIQUE,
  email        VARCHAR(100) NOT NULL,
  mobile       VARCHAR(10)  NOT NULL,
  course       VARCHAR(10)  NOT NULL,
  gender       VARCHAR(10)  NOT NULL
);
