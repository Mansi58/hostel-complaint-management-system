<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* ------------------ Background ------------------ */
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background-image: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg");
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: white;
}

/* ------------------ Glass Sidebar ------------------ */
.sidebar {
    width: 220px;
    height: 100%;
    position: fixed;
    top: 0;
    left: 0;

    background: rgba(255,255,255,0.10);
    backdrop-filter: blur(12px);
    border-right: 1px solid rgba(255,255,255,0.15);
    padding-top: 20px;
    overflow-y: auto;
    box-shadow: 0 0 25px rgba(0,0,0,0.5);
}

/* Sidebar Links */
.sidebar a {
    display: block;
    color: white;
    padding: 14px 16px;
    text-decoration: none;
    font-size: 17px;
    border-radius: 10px;
    margin: 6px 10px;
    transition: 0.3s ease;
}

/* Active Tab */
.sidebar a.active {
    background-color: rgba(255,255,255,0.25);
}

/* Hover Effect */
.sidebar a:hover:not(.active) {
    background-color: rgba(255,255,255,0.18);
    transform: translateX(8px);
}

/* ------------------ Dashboard Center Box ------------------ */
.dashboard-box {
    width: 70%;
    margin-left: 280px;
    margin-top: 80px;

    background: rgba(255,255,255,0.10);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 0 25px rgba(0,0,0,0.6);
    text-align: center;

    padding: 40px;
    animation: fadeUp 1s ease-out;
}

/* Dashboard Heading */
.dashboard-box h1 {
    font-size: 42px;
    font-weight: 800;
    margin-bottom: 15px;
}

/* Dashboard Paragraph */
.dashboard-box p {
    font-size: 18px;
    color: #e9e9e9;
    margin-bottom: 10px;
}

/* ------------------ Animations ------------------ */
@keyframes fadeUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
}

/* ------------------ Responsive ------------------ */
@media screen and (max-width: 700px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }
    .sidebar a {
        float: left;
    }
    .dashboard-box {
        margin-left: 0;
        width: 90%;
    }
}

@media screen and (max-width: 400px) {
    .sidebar a {
        text-align: center;
        float: none;
    }
}

</style>
</head>

<body>

<!-- Sidebar -->
<!-- Sidebar -->
<div class="sidebar">
    <a class="active" href="student_manage.php">Home</a>

    <a href="main.php">Complaint Registration</a>
    <a href="view_complaints.php">Update Details</a>

    <a href="request_room.php">Request Room Allotment</a>
    <a href="view_room.php">View Room Allotment</a>
    <a href="student_room_details.php">Room Details</a>

    <a href="student_fee_status.php">Check Fee Status</a>
    <a href="staff_list.php">Staff List</a>

    <!-- ⭐ New Added Options -->
    <a href="request_leave.php">Request Leave</a>
    <a href="student_leave_status.php">Leave Status</a>
    <!-- ⭐ End -->

    <a href="about.php">About</a>
    <a href="../index.php" style="color:#ff4d4d; font-weight:bold;">Logout</a>
</div>


<!-- Dashboard Main Area -->
<div class="dashboard-box">
    <h1>Student Dashboard</h1>
    <p>Welcome to your Student Dashboard.</p>
    <p>Use the sidebar to register complaints, request rooms, and check your status.</p>
</div>

</body>
</html>
