<?php
include('../database.php'); // DB connection file

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $query = "INSERT INTO staff (name, email, phone, department)
              VALUES ('$name', '$email', '$phone', '$department')";

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Staff Registered Successfully'); window.location='staff_list.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Registration</title>

    <!-- LINK YOUR CSS FILE -->
    <link rel="stylesheet" type="text/css" href="staff_register.css">
</head>

<body>

<div class="overlay"></div>

<div class="main-container">
    <div class="form-box">

        <h2>Staff Registration</h2>

        <form method="POST">

            <label>Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Phone</label>
            <input type="text" name="phone" required>

            <label>Department</label>
            <input type="text" name="department" required>

            <!-- Submit Button -->
            <button type="submit" name="submit" class="submit-btn">Add to List</button>

            <!-- Go Back Button -->
          <button onclick="window.location.href='admin_manage.php'" class="btn">Go Back</button>

        </form>

    </div>
</div>

</body>
</html>
