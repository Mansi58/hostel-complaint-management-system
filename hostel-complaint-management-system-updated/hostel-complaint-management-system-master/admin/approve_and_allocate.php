<?php
include("../database/connection.php");
$id = intval($_GET['id'] ?? 0);
if (!$id) { echo "<script>alert('Invalid'); window.location='view_room_requests.php';</script>"; exit; }

// Start transaction
mysqli_begin_transaction($conn);

try {
    // fetch request and student id
    $rs = mysqli_query($conn, "SELECT * FROM room_requests WHERE id='$id' FOR UPDATE");
    if (!$rs || mysqli_num_rows($rs)==0) throw new Exception('Request not found');
    $req = mysqli_fetch_assoc($rs);
    if ($req['status'] != 'Pending') throw new Exception('Request already processed');

    $student_id = $req['student_id'];

    // find first available bed (order by room_no, bed_no)
    $bedRes = mysqli_query($conn, "SELECT * FROM beds WHERE status='available' ORDER BY room_no, bed_no LIMIT 1 FOR UPDATE");
    if (!$bedRes || mysqli_num_rows($bedRes)==0) {
        // no beds available
        // mark request as PendingStill (or keep Pending and alert)
        mysqli_commit($conn);
        echo "<script>alert('No beds available at the moment.'); window.location='view_room_requests.php';</script>";
        exit;
    }

    $bed = mysqli_fetch_assoc($bedRes);
    $room_no = mysqli_real_escape_string($conn, $bed['room_no']);
    $bed_no  = mysqli_real_escape_string($conn, $bed['bed_no']);

    // mark bed occupied
    $updBed = mysqli_query($conn, "UPDATE beds SET status='occupied', occupied_by='$student_id' WHERE id='".$bed['id']."'");
    if (!$updBed) throw new Exception('Failed to update bed');

    // insert into room_allotment (if your PK is Student_Id then either update or insert)
    // we'll try INSERT ... ON DUPLICATE KEY UPDATE to handle existing row
    $today = date('Y-m-d');
    $ins = "INSERT INTO room_allotment (Student_Id, room_no, bed_no, allot_date, status)
            VALUES ('$student_id', '$room_no', '$bed_no', '$today', 'Allotted')
            ON DUPLICATE KEY UPDATE room_no=VALUES(room_no), bed_no=VALUES(bed_no), allot_date=VALUES(allot_date), status=VALUES(status)";
    if (!mysqli_query($conn, $ins)) throw new Exception('Failed to insert allotment');

    // update request
    $updReq = mysqli_query($conn, "UPDATE room_requests SET status='Approved', approved_date=NOW() WHERE id='$id'");
    if (!$updReq) throw new Exception('Failed to update request');

    // add notification for student
    $message = "Your room has been allotted: Room $room_no, Bed $bed_no. Please contact admin if changes required.";
    $msg = mysqli_real_escape_string($conn, $message);
    $insNot = mysqli_query($conn, "INSERT INTO notifications (student_id, message) VALUES ('$student_id', '$msg')");
    if (!$insNot) throw new Exception('Failed to create notification');

    // Optional: send email (only works if mail() configured on server)
    // fetch student's email
    $emR = mysqli_query($conn, "SELECT email FROM registration WHERE id='$student_id' LIMIT 1");
    if ($emR && mysqli_num_rows($emR)) {
        $erow = mysqli_fetch_assoc($emR);
        $to = $erow['email'];
        if (filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $sub = "Room Allotment Confirmed";
            $body = "Hello,\n\n$message\n\nRegards,\nAdmin";
            // Uncomment if your PHP mail is configured
            // mail($to, $sub, $body);
        }
    }

    mysqli_commit($conn);
    echo "<script>alert('Approved and allocated Room $room_no Bed $bed_no'); window.location='view_room_requests.php';</script>";
    exit;

} catch (Exception $e) {
    mysqli_roll_back($conn);
    echo "<script>alert('Error: ".$e->getMessage()."'); window.location='view_room_requests.php';</script>";
    exit;
}
