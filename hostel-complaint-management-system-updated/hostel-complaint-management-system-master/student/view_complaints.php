<?php
session_start();
include("../database/connection.php");

// ------------------------------
// Require Login
// ------------------------------
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Disable Browser Cache (Back Button Protection)
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$student_id = $_SESSION['student_id'];

// Fetch complaints for this student
$query = "SELECT * FROM complaints 
          WHERE Student_Id='$student_id' 
          ORDER BY complaint_date DESC";

$result = mysqli_query($db, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Complaints</title>

    <meta http-equiv="Cache-Control" content="no-store" />

    <style>
        /* Background */
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background-image: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
        }

        /* Dark overlay */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(5px);
        }

        /* Table container */
        .table-box {
            width: 80%;
            margin: 120px auto;
            background: rgba(255,255,255,0.10);
            padding: 20px;
            border-radius: 12px;
            backdrop-filter: blur(12px);
            box-shadow: 0 0 20px rgba(0,0,0,0.4);
        }

        h2 {
            text-align: center;
            font-size: 36px;
            margin-bottom: 20px;
            color: white;
        }

        /* Styled table */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(0,0,0,0.2);
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: rgba(0,0,0,0.5);
            padding: 12px;
            font-size: 18px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            color: #00d2ff;
        }

        td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            font-size: 16px;
            color: white;
        }

        tr:hover {
            background-color: rgba(255,255,255,0.08);
        }

        /* Go Back Button */
        .back-btn {
            display: block;
            width: 220px;
            margin: 25px auto;
            padding: 12px;
            background-color: #00aaff;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 18px;
            cursor: pointer;
            text-align: center;
        }

        .back-btn:hover {
            background-color: #00cfff;
        }
    </style>

</head>

<body>

<div class="overlay"></div>

<div class="table-box">

    <h2>My Complaint Status</h2>

    <table>
        <tr>
            <th>Date</th>
            <th>Complaint Type</th>
            <th>Description</th>
            <th>Status</th>
            <th>Admin Remark</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['complaint_date'] ?></td>
            <td><?= $row['complaint_type'] ?></td>
            <td><?= $row['description'] ?></td>
            <td><?= $row['status'] ?></td>
            <td><?= $row['admin_remark'] ?></td>
        </tr>
        <?php } ?>
    </table>

    <button class="back-btn" onclick="window.location.href='student_manage.php'">
        Go Back
    </button>

</div>

</body>
</html>
