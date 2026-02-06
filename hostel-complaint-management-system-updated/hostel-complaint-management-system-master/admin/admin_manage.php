<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body {
  margin: 0;
  font-family: "Poppins", sans-serif;
  background-image: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg");
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  color: white;
}

/* ---------------------- SIDEBAR ---------------------- */
.sidebar {
  width: 220px;
  height: 100vh;
  position: fixed;
  top: 0;
  left: 0;
  background: rgba(255,255,255,0.12);
  backdrop-filter: blur(12px);
  border-right: 2px solid rgba(255,255,255,0.2);
  box-shadow: 0 0 25px rgba(0,0,0,0.5);

  padding-top: 20px;
  overflow-y: auto;
  animation: slideLeft 0.8s ease-out forwards;
}

.sidebar a {
  display: block;
  padding: 14px 18px;
  text-decoration: none;
  font-size: 16px;
  color: white;
  border-radius: 10px;
  margin: 5px 10px;
  transition: 0.3s;
}

.sidebar a.active {
  background-color: rgba(255,255,255,0.25);
}

.sidebar a:hover {
  background-color: rgba(255,255,255,0.18);
  transform: translateX(8px);
}

/* ---------------------- DASHBOARD BOX ---------------------- */
.dashboard-wrapper {
    margin-left: 240px;
    padding: 40px;
    text-align: center;
}

.dashboard-box {
    width: 70%;
    margin: 80px auto;
    background: rgba(255,255,255,0.10);
    padding: 40px;
    border-radius: 20px;
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 0 25px rgba(0,0,0,0.6);

    animation: fadeUp 1s ease-out forwards;
}

.dashboard-box h1 {
    font-size: 46px;
    font-weight: 800;
    margin-bottom: 10px;
    color: white;
}

.dashboard-box p {
    font-size: 18px;
    color: #e1e1e1;
    margin: 6px 0;
}

/* ---------------------- ANIMATIONS ---------------------- */
@keyframes slideLeft {
  0% { opacity: 0; transform: translateX(-40px); }
  100% { opacity: 1; transform: translateX(0); }
}

@keyframes fadeUp {
  0% { opacity: 0; transform: translateY(30px); }
  100% { opacity: 1; transform: translateY(0); }
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    
    <!-- HOME -->
    <a class="active" href="admin_manage.php">Home</a>

    <!-- STAFF REGISTRATION -->
    <a href="register2.php">Staff Registration</a>

    <!-- STAFF LIST (correct relative path) -->
    <a href="staff_list.php">View Staff</a>

    <!-- STUDENT COMPLAINT DETAILS -->
    <a href="admin_studentdetail.php">Student Complaint Details</a>

    <!-- ROOM REQUESTS -->
    <a href="admin_room_requests.php">Room Requests</a>

    <!-- ROOM ALLOT -->
    <a href="room_allot.php">Room Allot</a>

    <!-- FEE UPDATE -->
    <a href="admin_fee_update.php">Fee Update</a>

    <!-- VIEW FEE STATUS -->
    <a href="admin_fee_status.php">View Fee Status</a>
<a href="admin_leave_requests.php">Leave Requests</a>
<a href="admin_view_all_leave.php">View Leave Requests</a>

    <!-- ABOUT -->
    <a href="about.php">About Us</a>

    <!-- LOGOUT -->
    <a href="../index.php" style="color:#ff4d4d;font-weight:bold;">Logout</a>
</div>
<!-- MAIN DASHBOARD -->
<div class="dashboard-wrapper">
    <div class="dashboard-box">
        <h1>Admin Dashboard</h1>
        <p>Welcome to the Admin Control Panel.</p>
        <p>Manage staff, rooms, complaints, and system details easily.</p>
    </div>
</div>

</body>
</html>
