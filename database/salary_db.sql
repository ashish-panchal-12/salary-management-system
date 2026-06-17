CREATE DATABASE salary_db;
USE salary_db;

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255)
);

INSERT INTO admin VALUES (1,'admin',MD5('admin123'));

CREATE TABLE employee (
    emp_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    designation VARCHAR(50),
    basic_salary INT
);

CREATE TABLE salary (
    salary_id INT AUTO_INCREMENT PRIMARY KEY,
    emp_id INT,
    hra INT,
    allowance INT,
    deduction INT,
    total_salary INT,
    month VARCHAR(20),
    FOREIGN KEY (emp_id) REFERENCES employee(emp_id)
);
