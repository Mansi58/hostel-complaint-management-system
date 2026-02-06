
<?php
session_start();

$db = mysqli_connect('localhost', 'root', '', 'dbms');

if (isset($_POST['login_admin'])) {

    $Admin_Id = mysqli_real_escape_string($db, $_POST['Admin_Id']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    $query = "SELECT * FROM admin WHERE Admin_Id='$Admin_Id' AND password='$password'";
    $result = mysqli_query($db, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['Admin_Id'] = $Admin_Id;
        header("Location: admin_manage.php");
        exit();
    } else {
        echo "<script>alert('Incorrect Admin ID or Password');</script>";
    }
}
?>
