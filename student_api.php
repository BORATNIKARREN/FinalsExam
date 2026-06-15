<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
requireLogin();
header('Content-Type: application/json');

$conn = getConnection();

// GET
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    if ($action === 'get' && isset($_GET['id'])) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param('i', $_GET['id']);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        echo json_encode($row ? ['success'=>true,'student'=>$row] : ['success'=>false,'message'=>'Not found']);
        exit();
    }
}

// POST
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { echo json_encode(['success'=>false,'message'=>'Invalid request']); exit(); }

$action = $data['action'] ?? '';

if ($action === 'create') {
    $stmt = $conn->prepare("INSERT INTO students (id_number, name, course, year_level, email, status) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param('ssssss', $data['id_number'], $data['name'], $data['course'], $data['year_level'], $data['email'], $data['status']);
    if ($stmt->execute()) echo json_encode(['success'=>true]);
    else echo json_encode(['success'=>false,'message'=>'Duplicate ID or error: '.$conn->error]);

} elseif ($action === 'update') {
    $stmt = $conn->prepare("UPDATE students SET id_number=?, name=?, course=?, year_level=?, email=?, status=? WHERE id=?");
    $stmt->bind_param('ssssssi', $data['id_number'], $data['name'], $data['course'], $data['year_level'], $data['email'], $data['status'], $data['id']);
    echo json_encode($stmt->execute() ? ['success'=>true] : ['success'=>false,'message'=>$conn->error]);

} elseif ($action === 'delete') {
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param('i', $data['id']);
    echo json_encode($stmt->execute() ? ['success'=>true] : ['success'=>false,'message'=>$conn->error]);

} else {
    echo json_encode(['success'=>false,'message'=>'Unknown action']);
}
$conn->close();
?>
