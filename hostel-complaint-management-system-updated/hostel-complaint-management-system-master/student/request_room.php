<?php
session_start();
include("../database/connection.php");

// Fetch logged in student
$student_id = $_SESSION['student_id'] ?? null;

if (!$student_id) {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['send_request'])) {

    // Prevent multiple pending requests
    $chk = mysqli_query($db, 
        "SELECT * FROM room_requests WHERE student_id='$student_id' AND status='Pending'"
    );

    if (mysqli_num_rows($chk) > 0) {
        echo "<script>alert('You already have a pending request.'); 
              window.location.href='student_manage.php';</script>";
        exit;
    }

    // Receive data safely
    $pref_room  = mysqli_real_escape_string($db, $_POST['preferred_room']);
    $pref_bed   = mysqli_real_escape_string($db, $_POST['preferred_bed']);
    $floor      = mysqli_real_escape_string($db, $_POST['floor']);
    $occupancy  = mysqli_real_escape_string($db, $_POST['occupancy_type']);
    $reason     = mysqli_real_escape_string($db, $_POST['reason']);

    // Insert request
    $ins = mysqli_query($db,
        "INSERT INTO room_requests 
        (student_id, preferred_room, preferred_bed, floor, occupancy_type, reason)
        VALUES 
        ('$student_id', '$pref_room', '$pref_bed', '$floor', '$occupancy', '$reason')"
    );

    if ($ins) {
        echo "<script>alert('Room Request Submitted Successfully'); 
              window.location.href='student_manage.php';</script>";
    } else {
        echo "<script>alert('Error submitting request');</script>";
    }
}
?>

?>
<!DOCTYPE html>
<html>
<head>
    <title>Request Room</title>

<style>
/* RESET */
* { margin: 0; padding: 0; box-sizing: border-box; }

/* BACKGROUND */
body {
    font-family: "Poppins", sans-serif;
    background-image: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg");
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: white;
}

/* OVERLAY */
.overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(4px);
}

/* CENTER AREA */
.simple-container {
    width: 100%;
    display: flex;
    justify-content: center;
    margin-top: 60px;
}

/* GLASS FORM BOX */
.complaint-box {
    width: 520px;
    padding: 30px;
    background: rgba(255, 255, 255, 0.10);
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(10px);
    box-shadow: 0 0 20px rgba(0,0,0,0.4);
}

/* TITLE */
.complaint-box h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 26px;
    font-weight: bold;
}

/* LABELS */
.complaint-box label {
    font-size: 16px;
    margin-top: 10px;
    display: block;
}

/* INPUT FIELDS */
.complaint-box input,
.complaint-box select,
.complaint-box textarea {
    width: 100%;
    padding: 12px;
    margin-top: 6px;
    background: rgba(255,255,255,0.20);
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 10px;
    color: white;
    font-size: 15px;
    transition: 0.3s ease-in-out;
}

.complaint-box input:hover,
.complaint-box select:hover,
.complaint-box textarea:hover,
.complaint-box input:focus,
.complaint-box select:focus,
.complaint-box textarea:focus {
    background: #4fa0ff;
    color: black;
}

/* TEXTAREA */
.complaint-box textarea {
    height: 130px;
    resize: none;
}

/* SUBMIT BUTTON */
.submit-btn {
    width: 100%;
    padding: 12px;
    background: linear-gradient(45deg, #008cff, #00c6ff);
    border: none;
    color: white;
    font-size: 17px;
    border-radius: 10px;
    margin-top: 15px;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
    box-shadow: 0 0 15px rgba(0,174,255,0.5);
}

.submit-btn:hover {
    transform: scale(1.05);
}


.back-btn {
    width: 100%;
    padding: 12px;
    display: block;
    text-align: center;
    background: linear-gradient(45deg, #008cff, #00c6ff);
    color: white;
    border-radius: 10px;
    font-size: 17px;
    cursor: pointer;
    font-weight: 600;
    margin-top: 10px;
    box-shadow: 0 0 15px rgba(0,174,255,0.5);
    text-decoration: none;
    transition: 0.3s;
}

.back-btn:hover {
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

        <h2>Request Room & Bed Allotment</h2>

        <form method="POST">

            <label>Preferred Room:</label>
            <input type="text" name="preferred_room" placeholder="e.g., 101" required>

            <label>Preferred Bed:</label>
            <select name="preferred_bed" required>
                <option value="">-- Select Bed --</option>
                <option value="B1">Bed B1</option>
                <option value="B2">Bed B2</option>
                <option value="B3">Bed B3</option>
                <option value="B4">Bed B4</option>
            </select>

            <label>Floor Preference:</label>
            <select name="floor" required>
                <option value="">-- Select Floor --</option>
                <option value="Ground">Ground Floor</option>
                <option value="1st">1st Floor</option>
                <option value="2nd">2nd Floor</option>
                <option value="3rd">3rd Floor</option>
                <option value="4th">4th Floor</option>
            </select>

            <label>Occupancy Type:</label>
            <select name="occupancy_type" required>
                <option value="">-- Select Occupancy Type --</option>
                <option value="Single">Single</option>
                <option value="Double">Double Sharing</option>
                <option value="Triple">Triple Sharing</option>
                <option value="Four">Four Sharing</option>
            </select>

            <label>Reason / Comments:</label>
            <textarea name="reason" placeholder="Why do you need this room?" required></textarea>

            <button type="submit" name="send_request" class="submit-btn">Submit Request</button>

            <a class="back-btn" href="student_manage.php">Go Back</a>


        </form>
    </div>
</div>

</body>
</html>
