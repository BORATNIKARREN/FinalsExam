<?php
require_once '../includes/auth.php'; require_once '../includes/config.php'; requireLogin();
header('Content-Type: application/json');
$conn = getConnection();
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action']??'') === 'get' && isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM subjects WHERE id=?"); $stmt->bind_param('i',$_GET['id']); $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    echo json_encode($row ? ['success'=>true,'subject'=>$row] : ['success'=>false,'message'=>'Not found']); exit();
}
$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action']??'';
if ($action === 'create') {
    $stmt = $conn->prepare("INSERT INTO subjects (subject_code,subject_desc,units,type,status) VALUES (?,?,?,?,?)");
    $stmt->bind_param('ssiss',$data['subject_code'],$data['subject_desc'],$data['units'],$data['type'],$data['status']);
    echo json_encode($stmt->execute() ? ['success'=>true] : ['success'=>false,'message'=>$conn->error]);
} elseif ($action === 'update') {
    $stmt = $conn->prepare("UPDATE subjects SET subject_code=?,subject_desc=?,units=?,type=?,status=? WHERE id=?");
    $stmt->bind_param('ssissi',$data['subject_code'],$data['subject_desc'],$data['units'],$data['type'],$data['status'],$data['id']);
    echo json_encode($stmt->execute() ? ['success'=>true] : ['success'=>false,'message'=>$conn->error]);
} elseif ($action === 'delete') {
    $stmt = $conn->prepare("DELETE FROM subjects WHERE id=?"); $stmt->bind_param('i',$data['id']);
    echo json_encode($stmt->execute() ? ['success'=>true] : ['success'=>false,'message'=>$conn->error]);
}
$conn->close();
?>
