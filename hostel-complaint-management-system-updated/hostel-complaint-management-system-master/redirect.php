<?php
session_start();

// If user is admin → go to admin dashboard
if(isset($_SESSION['admin_id'])) {
    header("Location: admin/admin_manage.php");
    exit();
}

// If user is student → go to student dashboard
if(isset($_SESSION['student_id'])) {
    header("Location: student/student_manage.php");
    exit();
}

header("Location: index.php"); // fallback
exit();
?>
