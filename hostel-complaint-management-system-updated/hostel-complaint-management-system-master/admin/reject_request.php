<?php
include("../database/connection.php");
$id = intval($_GET['id'] ?? 0);
if ($id) {
    mysqli_query($conn, "UPDATE room_requests SET status='Rejected', approved_date=NOW() WHERE id='$id'");
    echo "<script>alert('Request rejected'); window.location='view_room_requests.php';</script>";
} else {
    header("Location: view_room_requests.php");
}
