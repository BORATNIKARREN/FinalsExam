<?php
require_once '../includes/auth.php'; require_once '../includes/config.php'; requireLogin();
header('Content-Type: application/json');
$conn = getConnection();
if($_SERVER['REQUEST_METHOD']==='GET'&&($_GET['action']??'')==='get'&&isset($_GET['id'])){
    $stmt=$conn->prepare("SELECT * FROM departments WHERE id=?");$stmt->bind_param('i',$_GET['id']);$stmt->execute();
    $row=$stmt->get_result()->fetch_assoc();
    echo json_encode($row?['success'=>true,'dept'=>$row]:['success'=>false,'message'=>'Not found']);exit();
}
$data=json_decode(file_get_contents('php://input'),true);$action=$data['action']??'';
if($action==='create'){
    $stmt=$conn->prepare("INSERT INTO departments (dept_code,dept_name,chairperson,status) VALUES (?,?,?,?)");
    $stmt->bind_param('ssss',$data['dept_code'],$data['dept_name'],$data['chairperson'],$data['status']);
    echo json_encode($stmt->execute()?['success'=>true]:['success'=>false,'message'=>$conn->error]);
}elseif($action==='update'){
    $stmt=$conn->prepare("UPDATE departments SET dept_code=?,dept_name=?,chairperson=?,status=? WHERE id=?");
    $stmt->bind_param('ssssi',$data['dept_code'],$data['dept_name'],$data['chairperson'],$data['status'],$data['id']);
    echo json_encode($stmt->execute()?['success'=>true]:['success'=>false,'message'=>$conn->error]);
}elseif($action==='delete'){
    $stmt=$conn->prepare("DELETE FROM departments WHERE id=?");$stmt->bind_param('i',$data['id']);
    echo json_encode($stmt->execute()?['success'=>true]:['success'=>false,'message'=>$conn->error]);
}
$conn->close();
?>
