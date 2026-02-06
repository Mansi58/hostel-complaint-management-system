<?php
include("../database/connection.php");

if (isset($_POST['submit_leave'])) {
    $sid    = $_POST['student_id'];
    $reason = $_POST['reason'];
    $from   = $_POST['from'];
    $to     = $_POST['to'];

    $query = "INSERT INTO leave_requests (student_id, reason, from_date, to_date)
              VALUES ('$sid', '$reason', '$from', '$to')";

    if (mysqli_query($db, $query)) {
        echo "<script>alert('Leave Request Submitted Successfully');</script>";
    } else {
        echo "<script>alert('Error while submitting request');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Leave Request</title>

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

/* CENTERING CONTAINER */
.simple-container {
    width: 100%;
    display: flex;
    justify-content: center;
    margin-top: 60px;
}

/* GLASS EFFECT FORM BOX */
.complaint-box {
    width: 520px;
    padding: 30px;
    background: rgba(255, 255, 255, 0.10);
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(10px);
    box-shadow: 0 0 20px rgba(0,0,0,0.4);
}

/* FORM TITLE */
.complaint-box h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 26px;
    font-weight: bold;
    color: #ffffff;
}

/* INPUT FIELDS */
.complaint-box input,
.complaint-box select,
.complaint-box textarea {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    background: rgba(255,255,255,0.20);
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 10px;
    color: white;
    font-size: 15px;
    transition: 0.3s ease-in-out;
}

/* HOVER EFFECTS */
.complaint-box input:hover,
.complaint-box select:hover,
.complaint-box textarea:hover,
.complaint-box input:focus,
.complaint-box select:focus,
.complaint-box textarea:focus {
    background: #4fa0ff;   
    color: black;
    outline: none;
}

/* TEXTAREA HEIGHT */
.complaint-box textarea {
    height: 130px;
    resize: none;
}

/* SUBMIT BUTTON */
.complaint-box button {
    width: 100%;
    padding: 12px;
    border: none;
    background: linear-gradient(45deg, #008cff, #00c6ff);
    color: white;
    border-radius: 10px;
    font-size: 17px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s ease-in-out;
    margin-top: 10px;
    box-shadow: 0 0 15px rgba(0,174,255,0.5);
}

/* BUTTON HOVER */
.complaint-box button:hover {
    transform: scale(1.05);
    background: linear-gradient(45deg, #00c6ff, #008cff);
    box-shadow: 0 0 25px rgba(0,174,255,0.9);
}
</style>

</head>
<body>

<div class="overlay"></div>

<div class="simple-container">
    <div class="complaint-box">

        <h2>Leave Request</h2>

        <form method="POST">

            <label>Student ID:</label>
            <input type="text" name="student_id" placeholder="Enter your ID" required>

            <label>Reason:</label>
            <textarea name="reason" placeholder="Why do you need leave?" required></textarea>

            <label>From Date:</label>
            <input type="date" name="from" required>

            <label>To Date:</label>
            <input type="date" name="to" required>

            <button type="submit" name="submit_leave">Submit Request</button>

            <button type="button" onclick="window.location.href='student_manage.php'">
                Go Back
            </button>

        </form>

    </div>
</div>

</body>
</html>

