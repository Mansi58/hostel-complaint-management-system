<?php
include("../database/connection.php");

// Fix DB variable
if (isset($_GET['approve'])) {
    mysqli_query($db, "UPDATE leave_requests SET status='Approved' WHERE id=" . $_GET['approve']);
}

if (isset($_GET['reject'])) {
    mysqli_query($db, "UPDATE leave_requests SET status='Rejected' WHERE id=" . $_GET['reject']);
}

$result = mysqli_query($db, "SELECT * FROM leave_requests ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Leave Requests</title>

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
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(4px);
        }

        .glass-box {
            width: 95%;
            margin: 60px auto;
            padding: 25px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.4);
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

        th,
        td {
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
            color: white;
        }

        th {
            background: rgba(0, 0, 0, 0.45);
            font-size: 18px;
        }

        tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.08);
        }

        tr:hover {
            background: rgba(255, 255, 255, 0.18);
        }

        /* Approve/Reject Buttons */
        .action-btn {
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            display: inline-block;
        }

        .approve {
            background-color:#00aaff ;
        }

        .approve:hover {
            background-color: ;
        }

        .reject {
            background-color: #dc3545;
        }

        .reject:hover {
            background-color: #b52a37;
        }

        /* BACK BUTTON */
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

        <h2>Leave Requests</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Student ID</th>
                <th>Reason</th>
                <th>From</th>
                <th>To</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['student_id'] ?></td>
                    <td><?= $row['reason'] ?></td>
                    <td><?= $row['from_date'] ?></td>
                    <td><?= $row['to_date'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td>
                        <a class="action-btn approve" href="?approve=<?= $row['id'] ?>">Approve</a>
                        <a class="action-btn reject" href="?reject=<?= $row['id'] ?>">Reject</a>
                    </td>
                </tr>
            <?php } ?>
        </table>

        <button class="back-btn" onclick="window.location.href='admin_manage.php'">Go Back</button>

    </div>

</body>

</html>
