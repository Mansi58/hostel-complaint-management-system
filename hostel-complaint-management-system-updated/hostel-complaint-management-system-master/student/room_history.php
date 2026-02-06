<?php
session_start();
include("../database/connection.php");
$student_id = $_SESSION['student_id'] ?? null;
if (!$student_id) { header("Location: ../login.php"); exit; }

// request history
$reqs = mysqli_query($conn, "SELECT * FROM room_requests WHERE student_id='$student_id' ORDER BY request_date DESC LIMIT 50");
// allotment (if any)
$all = mysqli_query($conn, "SELECT * FROM room_allotment WHERE Student_Id='$student_id' LIMIT 1");
$allot = mysqli_fetch_assoc($all);
?>
<!DOCTYPE html>
<html><head><title>My Room Requests</title>
<style> /* reuse same theme styles */ body{margin:0;font-family:Poppins; background...} /* shorten for brevity in message */ </style>
</head><body>
<h2>My Room / Request History</h2>

<?php if ($allot){ ?>
    <div>
        <strong>Current Allotment:</strong><br>
        Room: <?php echo $allot['room_no']; ?>, Bed: <?php echo $allot['bed_no']; ?>, Alloted on: <?php echo $allot['allot_date']; ?>
    </div>
<?php } else { echo "<p>No current allotment.</p>"; } ?>

<h3>Requests</h3>
<table border="1">
<tr><th>ID</th><th>Requested On</th><th>Status</th><th>Approved On</th></tr>
<?php while($r = mysqli_fetch_assoc($reqs)){ ?>
<tr>
  <td><?php echo $r['id']; ?></td>
  <td><?php echo $r['request_date']; ?></td>
  <td><?php echo $r['status']; ?></td>
  <td><?php echo $r['approved_date']; ?></td>
</tr>
<?php } ?>
</table>

<p><a href="student_manage.php">Back to dashboard</a></p>
</body></html>
