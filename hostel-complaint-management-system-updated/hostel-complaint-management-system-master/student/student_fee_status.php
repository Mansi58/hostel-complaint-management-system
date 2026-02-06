<?php
session_start();
include('../database/connection.php');

// Ensure student is logged in
if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}

$sid = $_SESSION['student_id'];

$query = "SELECT * FROM fee_status WHERE student_id='$sid'";
$result = mysqli_query($db, $query);   // <-- FIXED ($db instead of $conn)
$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Fee Status</title>

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Poppins, sans-serif;
            background-image: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
        }

        /* Overlay */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.45);
            backdrop-filter: blur(4px);
        }

        /* Center container */
        .main-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-box {
            width: 450px;
            background: rgba(255,255,255,0.15);
            padding: 30px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }

        .form-box h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: bold;
        }

        .form-box label {
            font-size: 15px;
            margin-top: 10px;
            display: block;
        }

        .form-box input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #00aaff;
            background: rgba(255,255,255,0.20);
            color: white;
            font-size: 16px;
        }

        /* Blue Button */
        .back-btn {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #00aaff;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .back-btn:hover {
            background: #00cfff;
        }
    </style>
</head>

<body>

<div class="overlay"></div>

<div class="main-container">
    <div class="form-box">

        <h2>My Fee Status</h2>

        <?php if($data) { ?>

            <label>Fee Amount</label>
            <input type="text" value="<?php echo $data['amount']; ?>" disabled>

            <label>Status</label>
            <input type="text" value="<?php echo $data['status']; ?>" disabled>

            <label>Last Updated</label>
            <input type="text" value="<?php echo $data['last_updated']; ?>" disabled>

        <?php } else { ?>

            <h3 style="color:white; text-align:center;">No Fee Record Found</h3>
            <p style="text-align:center; color:#ddd;">Admin has not updated your fee status yet.</p>

        <?php } ?>

        <button type="button" class="back-btn" onclick="window.location.href='student_manage.php'">
            Go Back
        </button>

    </div>
</div>

</body>
</html>

