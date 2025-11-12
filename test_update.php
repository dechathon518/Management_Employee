<?php
// Database credentials
$host = 'localhost';
$db = 'meccproc_sony_db';
$user = 'dechathorn';
$pass = 'J%4aqb849';

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}

$emp_no = 5;
$birth_date = '2024-06-23';
$first_name = 'a';
$last_name = 'b';
$gender= 'F';
$hire_date = '2024-06-24';

$stmt = $pdo->prepare("UPDATE employees SET birth_date = ?, first_name = ?, last_name = ?, gender = ?, hire_date = ? WHERE emp_no = ?");
$stmt->execute([$birth_date, $first_name, $last_name, $gender, $hire_date, $emp_no]);

?>