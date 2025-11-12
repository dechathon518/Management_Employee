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

// Read request parameters
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : '';

// CRUD Operations
switch ($action) {
    case 'read':
        readData($pdo);
        break;
    case 'create':
        createData($pdo);
        break;
    case 'update':
        updateData($pdo);
        break;
    case 'delete':
        deleteData($pdo);
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
}

function readData($pdo) {
    $draw = isset($_POST['draw']) ? intval($_POST['draw']) : 0;
    $start = isset($_POST['start']) ? intval($_POST['start']) : 0;
    $length = isset($_POST['length']) ? intval($_POST['length']) : 10;
    $searchValue = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';
    $orderColumn = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 0;
    $orderDir = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc';
    $orderColumnIndex = ['emp_no','birth_date', 'first_name', 'last_name', 'gender', 'hire_date'][$orderColumn];

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM employees");
    $stmt->execute();
    $recordsTotal = $stmt->fetchColumn();

    if (!empty($searchValue)) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM employees WHERE first_name LIKE ? OR last_name LIKE ? OR gender LIKE ?");
        $stmt->execute(["%$searchValue%", "%$searchValue%", "%$searchValue%"]);
        $recordsFiltered = $stmt->fetchColumn();
    } else {
        $recordsFiltered = $recordsTotal;
    }

    if (!empty($searchValue)) {
        $stmt = $pdo->prepare("SELECT * FROM employees WHERE first_name LIKE ? OR last_name LIKE ? OR gender LIKE ? ORDER BY $orderColumnIndex $orderDir LIMIT ?, ?");
        $stmt->execute(["%$searchValue%", "%$searchValue%", "%$searchValue%", $start, $length]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM employees ORDER BY $orderColumnIndex $orderDir LIMIT ?, ?");
        $stmt->execute([$start, $length]);
    }

    $data = $stmt->fetchAll();
    $response = [
        "draw" => $draw,
        "recordsTotal" => $recordsTotal,
        "recordsFiltered" => $recordsFiltered,
        "data" => $data
    ];

    header('Content-Type: application/json');
    echo json_encode($response);
}

function createData($pdo) {
    $emp_no = $_POST['emp_no'];
    $birth_date = $_POST['birth_date'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender= $_POST['gender'];
    $hire_date = $_POST['hire_date'];

    $stmt = $pdo->prepare("INSERT INTO employees (emp_no ,birth_date, first_name, last_name, gender, hire_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$emp_no, $birth_date, $first_name, $last_name, $gender, $hire_date]);

    echo json_encode(['success' => true]);
}

function updateData($pdo) {
    $emp_no = $_POST['emp_no'];
    $birth_date = $_POST['birth_date'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender= $_POST['gender'];
    $hire_date = $_POST['hire_date'];
 
    $stmt = $pdo->prepare("UPDATE employees SET birth_date = ?, first_name = ?, last_name = ?, gender = ?, hire_date = ? WHERE emp_no = ?");
    $stmt->execute([$birth_date, $first_name, $last_name, $gender, $hire_date, $emp_no]);
    
    echo json_encode(['success' => true]);
}

function deleteData($pdo) {
    $emp_no = $_POST['emp_no'];

    $stmt = $pdo->prepare("DELETE FROM employees WHERE emp_no = ?");
    $stmt->execute([$emp_no]);

    echo json_encode(['success' => true]);
}


?>
