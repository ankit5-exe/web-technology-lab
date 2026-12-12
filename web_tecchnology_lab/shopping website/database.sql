-- Import this file in phpMyAdmin (Import tab)
CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE shop_db;

CREATE TABLE IF NOT EXISTS orders (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(60)  NOT NULL,
  email         VARCHAR(100) NOT NULL,
  mobile        VARCHAR(10)  NOT NULL,
  address       VARCHAR(300) NOT NULL,
  items         TEXT         NOT NULL,
  total         INT          NOT NULL,
  status        VARCHAR(20)  NOT NULL DEFAULT 'Pending'
);

CREATE TABLE IF NOT EXISTS messages (
  id      INT AUTO_INCREMENT PRIMARY KEY,
  name    VARCHAR(60)   NOT NULL,
  email   VARCHAR(100)  NOT NULL,
  message VARCHAR(1000) NOT NULL
);
