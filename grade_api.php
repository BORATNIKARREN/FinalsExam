<?php
session_start();
require_once '../includes/config.php';
header('Content-Type: application/json');

// Auth check — return JSON instead of redirect
if (!isset($_SESSION['faculty_id'])) {
    echo json_encode(['success'=>false,'message'=>'Not logged in']);
    exit;
}

$conn = getConnection();
if (!$conn) {
    echo json_encode(['success'=>false,'message'=>'DB connection failed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) {
    echo json_encode(['success'=>false,'message'=>'Invalid JSON']);
    exit;
}

$action = $data['action'] ?? '';

if ($action === 'save_bulk') {
    $cs_id = (int)$data['cs_id'];
    $fid = $_SESSION['faculty_id'];

    $cs_stmt = $conn->prepare("SELECT * FROM class_subjects WHERE id=? AND faculty_id=?");
    if (!$cs_stmt) {
        echo json_encode(['success'=>false,'message'=>'Prepare failed: '.$conn->error]);
        exit;
    }
    $cs_stmt->bind_param('is', $cs_id, $fid);
    $cs_stmt->execute();
    $cs = $cs_stmt->get_result()->fetch_assoc();
    if (!$cs) {
        echo json_encode(['success'=>false,'message'=>'Class not found. cs_id='.$cs_id]);
        exit;
    }

    $saved = 0; $errors = [];
    foreach ($data['grades'] as $g) {
        $sid = $g['student_id'];
        $p  = ($g['prelim']  !== null && $g['prelim']  !== '') ? (float)$g['prelim']  : null;
        $m  = ($g['midterm'] !== null && $g['midterm'] !== '') ? (float)$g['midterm'] : null;
        $f  = ($g['finals']  !== null && $g['finals']  !== '') ? (float)$g['finals']  : null;
        $final   = ($p!==null && $m!==null && $f!==null) ? round(($p+$m+$f)/3,2) : null;
        $remarks = $final!==null ? ($final>=60?'Passed':'Failed') : null;

        $chk = $conn->prepare("SELECT id FROM grades WHERE student_id_number=? AND subject_code=? AND class_id=? AND semester=? AND school_year=?");
        $chk->bind_param('ssiss', $sid, $cs['subject_code'], $cs['class_id'], $cs['semester'], $cs['school_year']);
        $chk->execute();
        $existing = $chk->get_result()->fetch_assoc();

        if ($existing) {
            $stmt = $conn->prepare("UPDATE grades SET prelim=?,midterm=?,finals=?,final_grade=?,remarks=?,faculty_id=? WHERE id=?");
            if (!$stmt) { $errors[] = 'UPDATE prepare: '.$conn->error; continue; }
            $stmt->bind_param('ddddssi', $p,$m,$f,$final,$remarks,$fid,$existing['id']);
        } else {
            $stmt = $conn->prepare("INSERT INTO grades (student_id_number,subject_code,class_id,faculty_id,prelim,midterm,finals,final_grade,remarks,semester,school_year) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
            if (!$stmt) { $errors[] = 'INSERT prepare: '.$conn->error; continue; }
            $stmt->bind_param('ssisddddss', $sid,$cs['subject_code'],$cs['class_id'],$fid,$p,$m,$f,$final,$remarks,$cs['semester'],$cs['school_year']);
        }

        if ($stmt->execute()) $saved++;
        else $errors[] = $stmt->error;
    }

    echo json_encode(['success'=>true,'saved'=>$saved,'errors'=>$errors]);
} else {
    echo json_encode(['success'=>false,'message'=>'Unknown action: '.$action]);
}
$conn->close();
?>