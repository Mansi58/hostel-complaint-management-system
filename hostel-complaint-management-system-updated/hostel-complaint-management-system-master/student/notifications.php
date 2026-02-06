<?php
session_start();
include("../database/connection.php");
$student_id = $_SESSION['student_id'] ?? null;
if (!$student_id) { header("Location: ../login.php"); exit; }

if (isset($_GET['mark']) && intval($_GET['mark'])) {
    $id = intval($_GET['mark']);
    mysqli_query($conn, "UPDATE notifications SET is_read=1 WHERE id='$id' AND student_id='$student_id'");
    header("Location: notifications.php"); exit;
}

$notes = mysqli_query($conn, "SELECT * FROM notifications WHERE student_id='$student_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html><html><head><title>Notifications</title></head><body>
<h2>Notifications</h2>
<table border="1">
<tr><th>Message</th><th>Date</th><th>Action</th></tr>
<?php while($n = mysqli_fetch_assoc($notes)){ ?>
<tr style="<?php echo $n['is_read']? 'opacity:0.7;' : 'font-weight:bold;'; ?>">
  <td><?php echo $n['message']; ?></td>
  <td><?php echo $n['created_at']; ?></td>
  <td><?php if(!$n['is_read']) echo "<a href='?mark={$n['id']}'>Mark read</a>"; ?></td>
</tr>
<?php } ?>
</table>
<p><a href="student_manage.php">Back</a></p>
</body></html>
