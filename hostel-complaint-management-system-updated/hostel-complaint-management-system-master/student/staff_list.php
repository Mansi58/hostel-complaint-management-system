<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../database/connection.php');

// Fetch staff records
$sql = "SELECT * FROM staff";
$result = mysqli_query($db, $sql);  // FIXED: $conn → $db
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Staff</title>

    <style>
        /* BACKGROUND */
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background-image: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
        }

        /* DARK OVERLAY */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(4px);
        }

        /* CENTER CONTAINER */
        .main-container {
            width: 90%;
            margin: auto;
            margin-top: 60px;
        }

        /* GLASS EFFECT BOX */
        .glass-box {
            background: rgba(255,255,255,0.12);
            padding: 25px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0px 0px 12px rgba(0,0,0,0.4);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 36px;
            font-weight: bold;
            color: white;
        }

        /* TABLE STYLE */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 14px;
            border: 1px solid rgba(255,255,255,0.2);
            text-align: center;
            color: white;
        }

        th {
            background: rgba(0,0,0,0.4);
            font-size: 18px;
        }

        tr:nth-child(even) {
            background: rgba(255,255,255,0.08);
        }

        tr:hover {
            background: rgba(255,255,255,0.18);
        }

        /* GO BACK BUTTON */
        .back-btn {
            width: 200px;
            margin: 25px auto;
            text-align: center;
            padding: 12px;
            border-radius: 10px;
            background: #00aaff;
            color: white;
            font-size: 18px;
            cursor: pointer;
            border: none;
            display: block;
        }

        .back-btn:hover {
            background: #00cfff;
        }

    </style>

</head>
<body>

<div class="overlay"></div>

<div class="main-container">
    <div class="glass-box">

        <h2>Staff List</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Registered On</th>
            </tr>

            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>".$row['Staff_id']."</td>
                            <td>".$row['staffname']."</td>
                            <td>".$row['email']."</td>
                            <td>".$row['phone_no']."</td>
                            <td>".$row['department']."</td>
                            <td>".$row['reg_date']."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No staff records found.</td></tr>";
            }
            ?>
        </table>

       <button class="back-btn" onclick="window.location.href='../admin/admin_manage.php'">
    Go Back
</button>


    </div>
</div>

</body>
</html>
