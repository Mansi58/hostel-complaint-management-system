<?php
include("../database/connection.php");

// replace with session value later
$student_id = "ST123";

// fetch all leave requests
$query = "SELECT * FROM leave_requests WHERE student_id='$student_id' ORDER BY id DESC LIMIT 1";
$result = mysqli_query($db, $query);
$leave = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Leave Status</title>

<style>
/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* PAGE BACKGROUND */
body {
    font-family: "Poppins", sans-serif;
    background: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg") no-repeat center center fixed;
    background-size: cover;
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
    z-index: -1;
}

/* CARD CONTAINER */
.status-card {
    width: 450px;
    margin: 80px auto;
    background: rgba(255,255,255,0.15);
    padding: 30px;
    border-radius: 20px;
    backdrop-filter: blur(10px);
    box-shadow: 0 0 20px rgba(0,0,0,0.4);
    border: 1px solid rgba(255,255,255,0.25);
    text-align: center;
}

/* TITLE */
.status-card h2 {
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 20px;
}

/* DATA BOX */
.data-box {
    width: 100%;
    padding: 12px;
    background: rgba(255,255,255,0.20);
    border: 1px solid rgba(255,255,255,0.30);
    border-radius: 10px;
    margin: 10px 0;
    color: white;
}

/* GO BACK BUTTON */
.goback {
    width: 100%;
    padding: 12px;
    border: none;
    background: linear-gradient(45deg, #008cff, #00c6ff);
    color: white;
    border-radius: 10px;
    font-size: 17px;
    cursor: pointer;
    transition: 0.3s;
    font-weight: 600;
    margin-top: 15px;
}

.goback:hover {
    transform: scale(1.05);
    background: linear-gradient(45deg, #00c6ff, #008cff);
}
</style>

</head>
<body>

<div class="overlay"></div>

<div class="status-card">
    <h2>My Leave Status</h2>

    <?php 
    if (!$leave) { 
        // ❌ NO LEAVE REQUEST SENT AT ALL
    ?>
        <h3>No Leave Request</h3>
        <p>Admin has not received any leave request yet.</p>

    <?php 
    } else if ($leave['status'] == 'Pending') { 
        // ❌ LEAVE REQUEST SENT BUT ADMIN HAS NOT RESPONDED
    ?>
        <h3>No Response Yet</h3>
        <div class="data-box">Your request is still pending.</div>

    <?php 
    } else { 
        // ✔ SHOW ACTUAL LEAVE DETAILS
    ?>
        <div class="data-box">Reason: <?= $leave['reason'] ?></div>
        <div class="data-box">From: <?= $leave['from_date'] ?></div>
        <div class="data-box">To: <?= $leave['to_date'] ?></div>
        <div class="data-box">Status: <?= $leave['status'] ?></div>
    <?php } ?>

    <button class="goback" onclick="window.location.href='student_manage.php'">Go Back</button>
</div>

</body>
</html>
