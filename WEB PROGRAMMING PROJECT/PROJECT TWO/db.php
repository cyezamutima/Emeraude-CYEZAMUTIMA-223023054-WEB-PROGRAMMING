<?php
// Database connection settings
$host = 'localhost';
$user = 'root';
$password = '';
$dbName = 'student_registration';

// Create connection
$conn = new mysqli($host, $user, $password);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create database if it does not exist
$conn->query("CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db($dbName);

// Create students table if it does not exist
$tableSql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    email VARCHAR(150) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    pin_code VARCHAR(20) NOT NULL,
    state VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    hobbies VARCHAR(255) DEFAULT NULL,
    other_hobby VARCHAR(255) DEFAULT NULL,
    class_x_board VARCHAR(100) DEFAULT NULL,
    class_x_percentage VARCHAR(20) DEFAULT NULL,
    class_x_year VARCHAR(10) DEFAULT NULL,
    class_xii_board VARCHAR(100) DEFAULT NULL,
    class_xii_percentage VARCHAR(20) DEFAULT NULL,
    class_xii_year VARCHAR(10) DEFAULT NULL,
    graduation_board VARCHAR(100) DEFAULT NULL,
    graduation_percentage VARCHAR(20) DEFAULT NULL,
    graduation_year VARCHAR(10) DEFAULT NULL,
    masters_board VARCHAR(100) DEFAULT NULL,
    masters_percentage VARCHAR(20) DEFAULT NULL,
    masters_year VARCHAR(10) DEFAULT NULL,
    course_applied VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($tableSql);
?>