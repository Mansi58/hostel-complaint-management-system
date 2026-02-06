<?php
include("../database/connection.php");

// Handle Status Update
if (isset($_POST['update_status'])) {
    $id = $_POST['req_id'];
    $status = $_POST['status'];

    mysqli_query($db, "UPDATE room_requests SET status='$status' WHERE id='$id'");
    echo "<script>alert('Status Updated');window.location.href='admin_room_requests.php';</script>";
}

// Handle Delete
if (isset($_POST['delete_request'])) {
    $id = $_POST['req_id'];
    mysqli_query($db, "DELETE FROM room_requests WHERE id='$id'");
    echo "<script>alert('Request Deleted');window.location.href='admin_room_requests.php';</script>";
}

// Handle Allot Room with custom date
if (isset($_POST['allot_room'])) {
    $id = $_POST['req_id'];
    $student_id = $_POST['student_id'];
    $room = $_POST['room_no'];
    $bed = $_POST['bed_no'];
    $allot_date = $_POST['allot_date'];   // CUSTOM DATE FIELD

    mysqli_query($db, "INSERT INTO room_allotment
        (Student_Id, room_no, bed_no, allot_date, status)
        VALUES ('$student_id', '$room', '$bed', '$allot_date', 'Allotted')");

    mysqli_query($db, "UPDATE room_requests SET status='Approved' WHERE id='$id'");

    echo "<script>alert('Room Allotted Successfully');window.location.href='admin_room_requests.php';</script>";
}

// Fetch Room Requests
$req = mysqli_query($db, "SELECT * FROM room_requests ORDER BY request_date ASC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Room Requests</title>

<style>
body {
    font-family: Poppins, sans-serif;
    background-image: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg");
    background-size: cover;
    background-attachment: fixed;
    color: white;
}

/* Overlay */
.overlay {
    position: fixed; top:0; left:0; height:100%; width:100%;
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(4px);
    z-index: -1;
}

/* Main Box */
.main-box {
    width: 95%;
    margin: 80px auto;
    background: rgba(255,255,255,0.1);
    border-radius: 20px;
    padding: 30px;
    border: 1px solid rgba(255,255,255,0.2);
}

/* Title */
h2 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 20px;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th,td {
    padding: 12px;
    border: 1px solid rgba(255,255,255,0.25);
    text-align: center;
    font-size: 15px;
}

th {
    background: rgba(255,255,255,0.15);
    font-size: 17px;
}

/* Dropdown */
select {
    padding: 8px;
    border-radius: 8px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.3);
    color: white;
}

select option {
    background: #333;
    color: white;
}

/* Update button */
.update-btn {
    background: #00aaff;
    padding: 8px 18px;
    border-radius: 8px;
    border: none;
    color: white;
    font-weight: bold;
    cursor: pointer;
}
.update-btn:hover {
    background: #00cfff;
}

/* Delete button */
.delete-btn {
    background: #ff1744;
    padding: 8px 18px;
    border-radius: 8px;
    border: none;
    color: white;
    font-weight: bold;
    cursor: pointer;
}
.delete-btn:hover {
    background: #ff4569;
}

/* Allot Block */
.action-box {
    background: rgba(255,255,255,0.15);
    padding: 10px;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    gap: 10px;
}

/* All Action Inputs */
.action-box input {
    padding: 8px;
    width: 90px;
    border: none;
    border-radius: 8px;
    background: rgba(0,0,0,0.2);
    color: white;
}

/* Allot Button */
.allot-btn {
    background: #00aaff;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    color: white;
}
.allot-btn:hover {
    background: #00cfff;
}
.back-btn {
    width: 220px;
    margin: 25px auto;
    padding: 12px;
    background: #00aaff;
    color: white;
    border-radius: 12px;
    text-align: center;
    font-size: 18px;
    cursor: pointer;
    display: block;
    border: none;
    transition: 0.3s;
}

.back-btn:hover {
    background: #00cfff;
    transform: scale(1.05);
}

</style>

</head>
<body>

<div class="overlay"></div>

<div class="main-box">

<h2>Room Requests</h2>

<table>
<tr>
    <th>ID</th>
    <th>Student ID</th>
    <th>Preferred Room</th>
    <th>Bed</th>
    <th>Floor</th>
    <th>Occupancy</th>
    <th>Reason</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($req)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['student_id'] ?></td>
    <td><?= $row['preferred_room'] ?></td>
    <td><?= $row['preferred_bed'] ?></td>
    <td><?= $row['floor'] ?></td>
    <td><?= $row['occupancy_type'] ?></td>
    <td><?= $row['reason'] ?></td>

    <!-- STATUS UPDATE -->
    <td>
        <form method="POST" style="display:flex; flex-direction:column; align-items:center; gap:6px;">
            <input type="hidden" name="req_id" value="<?= $row['id'] ?>">

            <select name="status">
                <option value="Pending" <?= $row['status']=="Pending"?"selected":"" ?>>Pending</option>
                <option value="Approved" <?= $row['status']=="Approved"?"selected":"" ?>>Approved</option>
                <option value="Rejected" <?= $row['status']=="Rejected"?"selected":"" ?>>Rejected</option>
            </select>

            <button class="update-btn" name="update_status">Update</button>
        </form>
    </td>

    <!-- ACTION -->
    <td>
        <div class="action-box">

            <!-- ALLOT FORM -->
            <form method="POST" style="display:flex; gap:5px; align-items:center;">
                <input type="hidden" name="req_id" value="<?= $row['id'] ?>">
                <input type="hidden" name="student_id" value="<?= $row['student_id'] ?>">

                <label style="color:white;">Room:</label>
                <input type="text" name="room_no" required>

                <label style="color:white;">Bed:</label>
                <input type="text" name="bed_no" required>

                <label style="color:white;">Date:</label>
                <input type="date" name="allot_date" required>

                <button class="allot-btn" name="allot_room">Allot</button>
            </form>
        </div>

        <!-- DELETE FORM -->
        <form method="POST" style="margin-top:10px;">
            <input type="hidden" name="req_id" value="<?= $row['id'] ?>">
            <button class="delete-btn" name="delete_request">Delete</button>
        </form>
    </td>
</tr>
<?php } ?>

</table>
<button class="back-btn" onclick="window.location.href='admin_manage.php'">Go Back</button>


</div>

</body>
</html>
