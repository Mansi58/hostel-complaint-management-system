<?php
include('../database/connection.php');   // This defines $db

if(isset($_POST['update_fee'])){

    // Use $db from your connection file
    if (!isset($db)) {
        die("Database connection variable \$db not found.");
    }

    $sid    = mysqli_real_escape_string($db, $_POST['student_id']);
    $amount = mysqli_real_escape_string($db, $_POST['amount']);
    $status = mysqli_real_escape_string($db, $_POST['status']);

    // Check if student already exists
    $check = mysqli_query($db, "SELECT * FROM fee_status WHERE student_id='$sid'");

    if(mysqli_num_rows($check) > 0){
        // Update existing
        $query = "
            UPDATE fee_status 
            SET amount='$amount',
                status='$status',
                last_updated=CURDATE()
            WHERE student_id='$sid'
        ";
    } else {
        // Insert new
        $query = "
            INSERT INTO fee_status (student_id, amount, status, last_updated)
            VALUES ('$sid', '$amount', '$status', CURDATE())
        ";
    }

    if(mysqli_query($db, $query)){
        echo "<script>
                alert('Fee updated successfully!');
                window.location.href='admin_manage.php';
              </script>";
        exit;
    } else {
        echo "Database Error: " . mysqli_error($db);
    }

}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Fee Status</title>
    <link rel="stylesheet" href="staff_register.css">
</head>

<body>

<div class="overlay"></div>

<div class="main-container">
    <div class="form-box">

        <h2>Update Fee Status</h2>

        <form method="POST">

            <label>Student ID</label>
            <input type="text" name="student_id" required pattern="\d*" inputmode="numeric">

            <label>Fee Amount</label>
            <input type="text" name="amount" required pattern="\d*" inputmode="numeric">

            <label>Status</label>
            <select name="status" required>
                <option value="Paid">Paid</option>
                 <option value="Half-paid">Half-Paid</option>
                <option value="Unpaid">Unpaid</option>
                <option value="Pending">Pending</option>
            </select>

            <button type="submit" name="update_fee" class="submit-btn">Update Fee</button>

           <button onclick="window.location.href='admin_manage.php'" class="btn">Go Back</button>

        </form>

    </div>
</div>

</body>
</html>


