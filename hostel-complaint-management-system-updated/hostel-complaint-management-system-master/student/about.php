<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Hostel Complaint Management System</title>
    <style>
        /* ------------------ PAGE BACKGROUND ------------------ */
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background-image: url("https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg");
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    color: white;
}

/* ------------------ HEADER ------------------ */
.header {
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(10px);
    padding: 25px;
    text-align: center;
    color: white;
    font-size: 28px;
    font-weight: bold;
    box-shadow: 0 0 25px rgba(0,0,0,0.5);

    animation: fadeDown 1s ease-out forwards;
}

/* ------------------ GLASS CONTAINER ------------------ */
.container {
    width: 85%;
    margin: 40px auto;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(12px);
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 0 30px rgba(0,0,0,0.6);

    animation: fadeUp 1.1s ease-out forwards;
}

/* Headings */
h2 {
    color: #ffffff;
    margin-top: 20px;
}

/* Paragraphs */
p {
    font-size: 16px;
    line-height: 1.6;
    color: #e6e6e6;
}

/* List Items */
ul li {
    margin: 8px 0;
    color: #fff;
}

/* ------------------ BUTTON ------------------ */
a.button {
    display: inline-block;
    background: #00aaff;
    padding: 12px 22px;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    margin-top: 15px;
    font-size: 16px;
    transition: 0.3s ease;
}

a.button:hover {
    background: #00c8ff;
    box-shadow: 0px 4px 12px rgba(0,170,255,0.5);
    transform: translateY(-3px);
}

/* ------------------ FOOTER ------------------ */
.footer {
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(10px);
    padding: 12px;
    text-align: center;
    color: white;
    margin-top: 40px;
    box-shadow: 0 0 25px rgba(0,0,0,0.5);

    animation: fadeUp 1.5s ease-out forwards;
}

/* ------------------ ANIMATIONS ------------------ */
@keyframes fadeUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
}

@keyframes fadeDown {
    0% { opacity: 0; transform: translateY(-30px); }
    100% { opacity: 1; transform: translateY(0); }
}
.go-back-container {
    text-align: left;
    margin: 40px 0;
}

.go-back-btn {
    display: inline-block;
    background:  #00aaff;
    color: white;
    padding: 14px 40px;
    border-radius: 30px;
    font-size: 20px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s ease;
}

.go-back-btn:hover {
    background:  #00aaff;
    transform: scale(1.05);
}



    </style>
</head>

<body>

<div class="header">
    <h1>About Us</h1>
</div>

<div class="container">
    <h2>Hostel Complaint Management System</h2>
    <p>
        The Hostel Complaint Management System is designed to simplify the process of registering, tracking, 
        and resolving complaints raised by hostel residents. Our aim is to provide a transparent and 
        efficient platform where students can submit issues and administrators can manage them smoothly.
    </p>

    <h2>Our Mission</h2>
    <p>
        Our mission is to create a digital communication bridge between hostel students and hostel administration. 
        We strive to make grievance handling faster, more systematic, and more reliable.
    </p>

    <h2>Why Use This System?</h2>
    <ul>
        <li>Easy complaint registration</li>
        <li>Track complaint status anytime</li>
        <li>Faster response from hostel authorities</li>
        <li>Reduces paperwork & manual work</li>
        <li>Improves transparency</li>
    </ul>

    <div class="team-section">
        <h2>Developed By</h2>
        <p>
            This project has been created for hostel management, complaint monitoring, and efficient 
            problem resolution. It is designed to help both students and administrators handle issues 
            in a systematic way.
        </p>
    </div>

   
<div class="go-back-container">
    <a href="student_manage.php" class="go-back-btn">Go Back</a>
</div>

</div>

<div class="footer">
    &copy; <?php echo date("Y"); ?> Hostel Complaint Management System
</div>

</body>
</html>
