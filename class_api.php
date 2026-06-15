<?php
require_once '../includes/auth.php'; require_once '../includes/config.php'; requireLogin();
header('Content-Type: application/json');
$conn = getConnection();
if ($_SERVER['REQUEST_METHOD']==='GET'&&($_GET['action']??'')==='get'&&isset($_GET['id'])){
    $stmt=$conn->prepare("SELECT * FROM classes WHERE id=?");$stmt->bind_param('i',$_GET['id']);$stmt->execute();
    $row=$stmt->get_result()->fetch_assoc();
    echo json_encode($row?['success'=>true,'class_data'=>$row]:['success'=>false,'message'=>'Not found']);exit();
}
$data=json_decode(file_get_contents('php://input'),true);$action=$data['action']??'';
if($action==='create'){
    $stmt=$conn->prepare("INSERT INTO classes (class_name,section,course,year_level,adviser,student_count) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param('sssss i',$data['class_name'],$data['section'],$data['course'],$data['year_level'],$data['adviser'],$data['student_count']);
    echo json_encode($stmt->execute()?['success'=>true]:['success'=>false,'message'=>$conn->error]);
}elseif($action==='update'){
    $stmt=$conn->prepare("UPDATE classes SET class_name=?,section=?,course=?,year_level=?,adviser=?,student_count=? WHERE id=?");
    $stmt->bind_param('sssssi i',$data['class_name'],$data['section'],$data['course'],$data['year_level'],$data['adviser'],$data['student_count'],$data['id']);
    echo json_encode($stmt->execute()?['success'=>true]:['success'=>false,'message'=>$conn->error]);
}elseif($action==='delete'){
    $stmt=$conn->prepare("DELETE FROM classes WHERE id=?");$stmt->bind_param('i',$data['id']);
    echo json_encode($stmt->execute()?['success'=>true]:['success'=>false,'message'=>$conn->error]);
}
$conn->close();
?>
