<?php
// Correct DB connection
include('../database/connection.php');

/* -------------------------------------------------
   UPDATE COMPLAINT
------------------------------------------------- */
if (isset($_POST['update_complaint'])) {

    $cid    = $_POST['cid'];  
    $status = $_POST['status'];
    $remark = $_POST['remark'];

    $query = "UPDATE complaints 
              SET status='$status', admin_remark='$remark' 
              WHERE Student_Id='$cid'";

    if (mysqli_query($db, $query)) {
        echo "<script>alert('Complaint Updated Successfully!');</script>";
        echo "<script>window.location='admin_studentdetail.php';</script>";
    } else {
        echo "<script>alert('Error updating complaint');</script>";
    }
}

/* -------------------------------------------------
   DELETE COMPLAINT
------------------------------------------------- */
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $delete = "DELETE FROM complaints WHERE Student_Id = $id";
    mysqli_query($db, $delete);

    echo "<script>alert('Data Deleted');</script>";
    echo "<script>window.location='admin_studentdetail.php';</script>";
}

/* -------------------------------------------------
   FETCH COMPLAINTS
------------------------------------------------- */
$query = "
    SELECT Student_Id, roomno, phoneno, complaint_date,
           complaint_type, description, status, admin_remark
    FROM complaints
";

$result = mysqli_query($db, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Complaints Table</title>

    <style>
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background-image: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(4px);
        }

        .glass-box {
            width: 95%;
            margin: 60px auto;
            padding: 25px;
            background: rgba(255,255,255,0.12);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0px 0px 15px rgba(0,0,0,0.4);
        }

        h2 {
            text-align: center;
            font-size: 36px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            border: 1px solid rgba(255,255,255,0.2);
            text-align: center;
            color: white;
        }

        th {
            background: rgba(0,0,0,0.45);
            font-size: 18px;
        }

        tr:nth-child(even) {
            background: rgba(255,255,255,0.08);
        }

        tr:hover {
            background: rgba(255,255,255,0.18);
        }

        .action-select, .action-input {
            background-color: rgba(0,0,0,0.4);
            color: white;
            border: 1px solid #777;
            padding: 6px;
            border-radius: 6px;
            width: 120px;
        }

        .action-button {
            background-color: #007BFF;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .action-button:hover {
            background-color: #0066d1;
        }

        a {
            color: red;
            font-weight: bold;
            text-decoration: none;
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
        }

        .back-btn:hover {
            background: #00cfff;
        }
    </style>
</head>

<body>

<div class="overlay"></div>

<div class="glass-box">

    <h2>Student Complaints Table</h2>

    <table>
        <tr>
            <th>Student Id</th>
            <th>Room No</th>
            <th>Phone No</th>
            <th>Complaint Date</th>
            <th>Complaint Type</th>
            <th>Description</th>
            <th>Status</th>
            <th>Admin Remark</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['Student_Id']; ?></td>
            <td><?= $row['roomno']; ?></td>
            <td><?= $row['phoneno']; ?></td>
            <td><?= $row['complaint_date']; ?></td>
            <td><?= $row['complaint_type']; ?></td>
            <td><?= $row['description']; ?></td>
            <td><?= $row['status']; ?></td>
            <td><?= $row['admin_remark']; ?></td>

            <td>
                <!-- Update Form -->
                <form method="post" style="display:inline-block;">
                    <input type="hidden" name="cid" value="<?= $row['Student_Id']; ?>">

                    <select name="status" class="action-select">
                        <option value="Pending"  <?= ($row['status']=="Pending")?"selected":""; ?>>Pending</option>
                        <option value="Resolved" <?= ($row['status']=="Resolved")?"selected":""; ?>>Resolved</option>
                    </select>

                    <input type="text" name="remark" class="action-input"
                           value="<?= $row['admin_remark']; ?>" placeholder="Write remark">

                    <button type="submit" name="update_complaint" class="action-button">Update</button>
                </form>

                <br>

                <!-- Delete -->
                <a href="admin_studentdetail.php?del=<?= $row['Student_Id']; ?>"
                   onclick="return confirm('Delete this record?');">X</a>

            </td>
        </tr>
        <?php } ?>
    </table>

    <button class="back-btn" onclick="window.location.href='admin_manage.php'">Go Back</button>

</div>

</body>
</html>
