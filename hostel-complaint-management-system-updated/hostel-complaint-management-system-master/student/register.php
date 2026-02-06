<?php include('server.php') ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register</title>

    <!-- LINK YOUR MAIN STYLE.CSS -->
    <link rel="stylesheet" type="text/css" href="style.css">

</head>

<body>

    <!-- Background Blur -->
    <div class="overlay"></div>

    <!-- Center Box -->
    <div class="main-container">

        <div class="glass-card">

            <h2 class="title">Register</h2>

            <form method="post" action="register.php">

                <?php include('errors.php'); ?>

                <input type="text" name="Student_Id" placeholder="Student ID" required>

                <input type="text" name="username" placeholder="Username" required>

                <input type="email" name="email" placeholder="Email" required>

                <input type="password" name="password_1" placeholder="Password" required>

                <input type="password" name="password_2" placeholder="Confirm Password" required>

                <input type="text" name="roomno" placeholder="Room No." required>

                <button type="submit" name="reg_user">Register</button>

                <p style="margin-top:15px;">
                    Already a member? <a href="login.php">Sign in</a>
                </p>

            </form>

        </div>

    </div>

</body>
</html>
