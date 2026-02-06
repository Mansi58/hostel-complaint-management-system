<?php
include("../database/connection.php");
$q = "SELECT ra.*, r.firstname, r.lastname FROM room_allotment ra LEFT JOIN registration r ON ra.Student_Id=r.id ORDER BY ra.allot_date DESC";
$res = mysqli_query($conn, $q);
?>
<!DOCTYPE html><html><head><title>Allotments</title></head><body>
<h2>Room Allotments</h2>
<table border="1">
<tr><th>Student</th><th>Room</th><th>Bed</th><th>Date</th><th>Status</th></tr>
<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
  <td><?php echo $row['firstname'].' '.$row['lastname'].' ('.$row['Student_Id'].')'; ?></td>
  <td><?php echo $row['room_no']; ?></td>
  <td><?php echo $row['bed_no']; ?></td>
  <td><?php echo $row['allot_date']; ?></td>
  <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>
</table>
</body></html>
