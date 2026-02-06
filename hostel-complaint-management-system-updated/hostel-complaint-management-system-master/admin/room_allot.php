<?php
include("../database/connection.php");

if (isset($_POST['allot_room'])) {

    $sid  = mysqli_real_escape_string($db, $_POST['student_id']);
    $room = mysqli_real_escape_string($db, $_POST['room_no']);
    $bed  = mysqli_real_escape_string($db, $_POST['bed_no']);
    $date = mysqli_real_escape_string($db, $_POST['allot_date']);

    /*-----------------------------------------
      1️⃣ CHECK IF STUDENT EXISTS
    ------------------------------------------*/
    $check = mysqli_query($db, "SELECT * FROM registration WHERE Student_Id='$sid'");

    if (mysqli_num_rows($check) == 0) {
        echo "<script>alert('ERROR: Student ID not found!');</script>";
    } else {

        /*-----------------------------------------
          2️⃣ CHECK IF ROOM + BED IS ALREADY ALLOTTED
        ------------------------------------------*/
        $check_duplicate = mysqli_query($db, 
            "SELECT * FROM room_allotment 
             WHERE room_no='$room' AND bed_no='$bed' AND status='Allotted'"
        );

        if (mysqli_num_rows($check_duplicate) > 0) {
            echo "<script>alert('This Bed in this Room is Already Allotted to Someone Else!');</script>";
        } else {

            /*-----------------------------------------
              3️⃣ INSERT NEW ALLOTMENT
            ------------------------------------------*/
            $query = "INSERT INTO room_allotment (Student_Id, room_no, bed_no, allot_date, status)
                      VALUES ('$sid', '$room', '$bed', '$date', 'Allotted')";

            if (mysqli_query($db, $query)) {
                echo "<script>alert('Room Allotted Successfully!');</script>";
                echo "<script>window.location='room_allot.php';</script>";
            } else {
                echo "<script>alert('Error: Unable to allot room');</script>";
            }
        } 
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Room Allotment</title>

<style>

/* REMOVE number arrows */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
input[type=number] { -moz-appearance: textfield; }

/* RESET */
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: Poppins, sans-serif;
    background-image: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg");
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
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

/* CENTER BOX */
.main-container {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card Box */
.form-box {
    width: 450px;
    background: rgba(255,255,255,0.15);
    border-radius: 20px;
    padding: 30px;
    backdrop-filter: blur(10px);
    color: white;
}

/* Title */
.form-box h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 32px;
}

/* Labels */
.form-box label {
    font-size: 15px;
    margin-top: 15px;
    display: block;
}

/* Inputs */
.form-box input {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    border-radius: 8px;
    border: 1px solid #00aaff;
    background: rgba(255,255,255,0.20);
    color: white;
    font-size: 16px;
}

/* Placeholder */
.form-box input::placeholder {
    color: #cde9f5;
}

/* Submit Button */
.form-box button {
    width: 100%;
    padding: 12px;
    background: #00aaff;
    border: none;
    border-radius: 10px;
    color: white;
    margin-top: 20px;
    cursor: pointer;
    font-size: 18px;
}
.form-box button:hover { background: #00cfff; }

/* Go Back Button */
.back-btn {
    width: 100%;
    padding: 12px;
    background: #555;
    border: none;
    border-radius: 10px;
    color: white;
    margin-top: 10px;
    cursor: pointer;
    font-size: 18px;
}
.back-btn:hover {
    background: #777;
}

</style>
</head>

<body>

<div class="overlay"></div>

<div class="main-container">
    <div class="form-box">

        <h2>Room Allotment</h2>

        <form method="post">

            <label>Student ID</label>
            <input type="number" name="student_id" required>

            <label>Room Number</label>
            <input type="text" name="room_no" required>

            <label>Bed Number</label>
            <input type="text" name="bed_no" required>

            <label>Allotment Date</label>
            <input type="date" name="allot_date" required>

            <!-- Submit Button -->
            <button type="submit" name="allot_room">Allot Room</button>

            <!-- Go Back Button -->
            <button onclick="window.location.href='admin_manage.php'" class="btn">Go Back</button>


        </form>

    </div>
</div>

</body>
</html>

