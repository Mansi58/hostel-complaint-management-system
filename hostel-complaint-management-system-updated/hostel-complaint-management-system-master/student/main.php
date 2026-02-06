<?php include('server2.php') ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Complaints Page</title>
    <link rel="stylesheet" type="text/css" href="student_complaint.css">
</head>

<body>

    <div class="overlay"></div>

    <!-- CENTERING CONTAINER -->
    <div class="simple-container">

        <!-- GLASS CARD -->
        <div class="complaint-box">

            <h2>Student Complaints Page</h2>

            <form method="post" action="main.php">

                <?php include('errors.php'); ?>

                <label>Date of Complaint:</label>
                <input type="date" id="complaint_date" name="complaint_date">

                <label>Student Id</label>
                <input type="text" name="Student_Id" value="<?php echo $Student_Id; ?>">

                <label>Phone No.</label>
                <input type="text" name="phoneno">

                <label>Room No.</label>
                <input type="text" name="roomno">

                <label for="complaint_type">Complaint Type</label>
                <select id="complaint_type" name="complaint_type">
                    <option value="Electricity issue">Electricity issue</option>
                    <option value="Carpentry issue">Carpentry issue</option>
                    <option value="leakage issue">Leakage issue</option>
                    <option value="Cleaning/housekeeping issue">Cleaning/housekeeping issue</option>
                    <option value="Mess food issue">Mess food issue</option>
                    <option value="Other issue">Other issue</option>
                </select>

                <label for="description">Problem Description</label>
                <textarea id="description" name="description" placeholder="Write something.." rows="5"></textarea>

                <button type="submit" class="btn" name="sub_user">Submit</button>

                
                <!-- GO BACK BUTTON -->
<button type="button" class="back-btn" 
        onclick="window.location.href='student_manage.php'">
    Go Back
</button>



            </form>

        </div>

    </div>

</body>
</html>
