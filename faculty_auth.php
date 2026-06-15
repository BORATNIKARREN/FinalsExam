<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function requireFaculty() {
    if (!isset($_SESSION['faculty_id'])) {
        header('Location: ../faculty_login.php'); exit();
    }
}
function facultyLogout() {
    session_destroy();
    header('Location: ../faculty_login.php'); exit();
}
?>