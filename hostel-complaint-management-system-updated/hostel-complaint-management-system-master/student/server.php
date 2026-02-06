
<?php 
session_start();

// variable declaration
$Student_Id = "";
$username = "";
$email    = "";
$errors = array(); 
$_SESSION['success'] = "";

// connect to database
$db = mysqli_connect('localhost', 'root', '', 'dbms');


// ------------------------------------------------------------
// REGISTER USER
// ------------------------------------------------------------
if (isset($_POST['reg_user'])) {

    $Student_Id = mysqli_real_escape_string($db, $_POST['Student_Id']);
    $username   = mysqli_real_escape_string($db, $_POST['username']);
    $email      = mysqli_real_escape_string($db, $_POST['email']);
    $password_1 = mysqli_real_escape_string($db, $_POST['password_1']);
    $password_2 = mysqli_real_escape_string($db, $_POST['password_2']);
    $roomno     = mysqli_real_escape_string($db, $_POST['roomno']);

    // Validation
    if (empty($Student_Id)) array_push($errors, "Student ID is required");
    if (empty($username))   array_push($errors, "Username is required");
    if (empty($email))      array_push($errors, "Email is required");
    if (empty($password_1)) array_push($errors, "Password is required");

    if ($password_1 != $password_2) {
        array_push($errors, "The two passwords do not match");
    }

    // If no errors → register user
    if (count($errors) == 0) {

        // Encrypt password
        $password = md5($password_1);

        // Insert user into DB
        $query = "INSERT INTO registration (Student_Id, username, email, password, roomno) 
                  VALUES('$Student_Id','$username','$email','$password','$roomno')";
        mysqli_query($db, $query);

        // Redirect user to login page after successful registration
        header("Location: login.php");
        exit();
    }
}



// ------------------------------------------------------------
// LOGIN USER (with Google reCAPTCHA)
// ------------------------------------------------------------
if (isset($_POST['login_user'])) {

    $Student_Id = mysqli_real_escape_string($db, $_POST['Student_Id']);
    $password   = mysqli_real_escape_string($db, $_POST['password']);

    // ----------------------
    // Google reCAPTCHA CHECK
    // ----------------------
    $secretKey   = "6LevzQ8sAAAAAKWch9AP6l-ZbelQIy3MmsHSVqtR";   
    $responseKey = $_POST['g-recaptcha-response'];
    $userIP      = $_SERVER['REMOTE_ADDR'];

    $googleURL = "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$responseKey&remoteip=$userIP";

    $response = file_get_contents($googleURL);
    $response = json_decode($response);

    if (!$response->success) {
        array_push($errors, "Please verify CAPTCHA");
    }

    // If no errors → login user
    if (count($errors) == 0) {

        $password = md5($password);

        $query = "SELECT * FROM registration 
                  WHERE Student_Id='$Student_Id' AND password='$password'";
        $results = mysqli_query($db, $query);

        if (mysqli_num_rows($results) == 1) {
            $_SESSION['student_id'] = $Student_Id;
            header("Location: student_manage.php");
            exit();
        } else {
            array_push($errors, "Incorrect Student ID or Password");
        }
    }
}

?>

