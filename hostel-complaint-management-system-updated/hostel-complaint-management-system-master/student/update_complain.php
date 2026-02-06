<?php
$conn = mysqli_connect("localhost", "root", "", "dbms");

$id = intval($_GET['id']);

if(isset($_POST['update'])) {
    $status = $_POST['status'];
    $remark = $_POST['remark'];

    $sql = "UPDATE complaints SET status='$status', admin_remark='$remark' WHERE Student_Id=$id";
    mysqli_query($conn, $sql);

    echo "<script>alert('Complaint Updated Successfully'); window.location='view_complaints.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Complaint</title>
</head>
<body>

<h2>Update Complaint Status</h2>

<form method="POST">
    <label>Status:</label>
    <select name="status">
        <option value="Pending">Pending</option>
        <option value="In Progress">In Progress</option>
        <option value="Completed">Completed</option>
    </select>

    <br><br>

    <label>Admin Remark:</label>
    <input type="text" name="remark">

    <br><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
