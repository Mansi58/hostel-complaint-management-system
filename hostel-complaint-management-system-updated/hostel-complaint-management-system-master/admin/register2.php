<?php
include('../database/connection.php');  // this file defines $db

if(isset($_POST['add_staff'])){

    $name  = mysqli_real_escape_string($db, $_POST['staffname']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $phone = mysqli_real_escape_string($db, $_POST['phoneno']);
    $date  = mysqli_real_escape_string($db, $_POST['reg_date']);
    $dept  = mysqli_real_escape_string($db, $_POST['department']);

    // Insert Query
    $query = "INSERT INTO staff (staffname, email, phone_no, reg_date, department)
              VALUES ('$name', '$email', '$phone', '$date', '$dept')";

    if(mysqli_query($db, $query)){
        echo "<script>alert('Staff Registered Successfully!'); 
              window.location='staff_list.php';</script>";
        exit();
    } else {
        echo "Database Error: " . mysqli_error($db);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Staff Registration</title>
    <link rel="stylesheet" href="staff_register.css">
</head>

<body>

<div class="overlay"></div>

<div class="main-container">

    <div class="form-box">

        <h2>Staff Registration</h2>

        <form method="post">

            <label>Staff Name</label>
            <input type="text" name="staffname" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Phone No.</label>
            <input type="text" name="phoneno" required>

            <label>Registration Date</label>
            <input type="date" name="reg_date" required>

            <label>Department</label>
            <select name="department" required>
                <option value="">Select Department</option>
                <option value="Electricity issue">Electricity issue</option>
                <option value="Cleaning/housekeeping issue">Cleaning/housekeeping issue</option>
                <option value="Carpentry issue">Carpentry issue</option>
                <option value="Mess food issue">Mess food issue</option>
                <option value="Other">Other</option>
            </select>

            <button type="submit" name="add_staff" class="submit-btn">Add to List</button>

            <button type="button" class="back-btn" onclick="window.location.href='admin_manage.php'">
                Go Back
            </button>

        </form>

    </div>

</div>

</body>
</html>
