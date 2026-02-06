<?php
include('../database/connection.php');

// FETCH ALL LEAVE REQUESTS
$result = mysqli_query($db, "SELECT * FROM leave_requests ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>All Leave Requests</title>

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
        font-size: 16px;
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
    }

    .back-btn:hover {
        background: #00ccff;
    }
</style>

</head>
<body>

<div class="overlay"></div>

<div class="glass-box">

    <h2>All Leave Requests</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Student ID</th>
            <th>Reason</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['student_id']; ?></td>
            <td><?= $row['reason']; ?></td>
            <td><?= $row['from_date']; ?></td>
            <td><?= $row['to_date']; ?></td>
            <td><?= $row['status']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <button class="back-btn" onclick="window.location.href='admin_manage.php'">Go Back</button>

</div>

</body>
</html>
