<?php
session_start();

// ------------------- ADMIN LOGIN + CAPTCHA CHECK -------------------
if (isset($_POST['go_admin'])) {

    // FIXED ADMIN CREDENTIALS
    $admin_id_fixed = "admin";
    $admin_pass_fixed = "123";

    // USER ENTERED VALUES
    $entered_id = $_POST['admin_id'];
    $entered_pass = $_POST['admin_pass'];

    // -------- CAPTCHA VERIFICATION --------
    $secretKey = "6LevzQ8sAAAAAKWch9AP6l-ZbelQIy3MmsHSVqtR";
    $responseKey = $_POST['g-recaptcha-response'];
    $userIP = $_SERVER['REMOTE_ADDR'];

    $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$responseKey&remoteip=$userIP";
    $response = file_get_contents($url);
    $response = json_decode($response);

    if (!$response->success) {
        echo "<script>alert('Captcha verification failed!');</script>";
    } 
    else if ($entered_id === $admin_id_fixed && $entered_pass === $admin_pass_fixed) {

        // LOGIN SUCCESS
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_manage.php");
        exit();
    } 
    else {
        echo "<script>alert('Incorrect Admin ID or Password!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>

    <div class="overlay"></div>

    <div class="main-container">

        <div class="login-box">
            <h2 class="title">Admin Login</h2>

            <form method="post" action="login2.php">

                <input type="text" placeholder="Enter Admin ID" name="admin_id" required>
                <input type="password" placeholder="Enter Password" name="admin_pass" required>

                <!-- CAPTCHA -->
                <div class="recaptcha-container">
                    <div class="g-recaptcha" data-sitekey="6LevzQ8sAAAAAF89L_34DvWaUpMexOaMtOR9LG1l"></div>
                </div>

                <button type="submit" name="go_admin" class="neon-btn">
                    Login
                </button>

            </form>
        </div>
    </div>

    <!-- CAPTCHA SCRIPT -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

</body>
</html>
