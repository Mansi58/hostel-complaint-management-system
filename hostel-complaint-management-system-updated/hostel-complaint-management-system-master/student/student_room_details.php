<?php
session_start();
include("../database/connection.php");

// FIXED SESSION CHECK
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$query = "SELECT * FROM room_allotment WHERE Student_Id='$student_id'";
$result = mysqli_query($db, $query);  // <-- FIXED ($db)
$room = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Room Details</title>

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

        .main-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card-box {
            width: 480px;
            background: rgba(255,255,255,0.10);
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
            color: white;
            text-align: left;
        }

        .card-box h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 32px;
        }

        .card-box label {
            display: block;
            margin-top: 10px;
            font-weight: 600;
        }

        .card-box input {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #00aaff;
            background: rgba(255,255,255,0.20);
            color: white;
            font-size: 16px;
            outline: none;
        }

        .no-data {
            text-align: center;
            color: #e0e0e0;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            border: none;
            border-radius: 10px;
            background: #00aaff;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        button:hover {
            background: #00cfff;
        }
    </style>
</head>

<body>

<div class="overlay"></div>

<div class="main-container">
    <div class="card-box">

        <h2>My Room Allotment</h2>

        <?php if ($room == NULL) { ?>

            <h3 class="no-data">No Room Allotted</h3>
            <p class="no-data">Admin has not allotted a room yet.</p>

        <?php } else { ?>

            <label>Room Number</label>
            <input type="text" value="<?= $room['room_no']; ?>" disabled>

            <label>Bed Number</label>
            <input type="text" value="<?= $room['bed_no']; ?>" disabled>

            <label>Allotted On</label>
            <input type="text" value="<?= $room['allot_date']; ?>" disabled>

            <label>Status</label>
            <input type="text" value="<?= $room['status']; ?>" disabled>

        <?php } ?>

        <button onclick="window.location.href='student_manage.php'">Go Back</button>

    </div>
</div>

</body>
</html>
