<?php include('server.php') ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Login</title>
    <link rel="stylesheet" type="text/css" href="style.css">

    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <style>
        /* WRAPPER for captcha inside glass box */
        .captcha-wrapper {
            width: 90%;                 /* Same as input width */
            margin: 10px auto;          /* Center it */
            padding: 10px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            border: 1px solid rgba(0,174,255,0.5);
            backdrop-filter: blur(6px);
            display: flex;
            justify-content: center;
        }

        /* Scale captcha to look like input box size */
        .captcha-wrapper .g-recaptcha {
            transform: scale(0.88);
            transform-origin: center;
        }
    </style>
</head>

<body>

<div class="overlay"></div>

<div class="main-container">
    <div class="glass-card">

        <h2 class="title">Student Login</h2>

        <form method="post" action="login.php">

            <?php include('errors.php'); ?>

            <input type="text" name="Student_Id" placeholder="Enter Student ID" required>

            <input type="password" name="password" placeholder="Enter Password" required>

            <!-- ⭐ reCAPTCHA perfectly aligned inside box -->
            <div class="captcha-wrapper">
                <div class="g-recaptcha" data-sitekey="6LevzQ8sAAAAAF89L_34DvWaUpMexOaMtOR9LG1l"></div>
            </div>

            <button type="submit" name="login_user">Login</button>

            <p style="margin-top:18px;">
                Not yet a member?
                <a href="register.php" style="color:#00d2ff;">Sign up</a>
            </p>

        </form>

    </div>
</div>

</body>
</html>

