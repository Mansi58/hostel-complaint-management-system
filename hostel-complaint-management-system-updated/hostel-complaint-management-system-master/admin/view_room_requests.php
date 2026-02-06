<?php
include("../database/connection.php");

// Fetch all room requests in order (first come = first priority)
$query = "SELECT rr.*, r.firstname, r.lastname 
          FROM room_requests rr
          JOIN registration r ON rr.student_id = r.id
          ORDER BY rr.request_date ASC";

$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Room Requests</title>

    <style>
        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background-image: url('https://w0.peakpx.com/wallpaper/146/516/HD-wallpaper-black-texture-with-purple-neon-lines-black-abstract-background-purple-neon-lines-3d-black-background-3d-polygons-texture.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
        }
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(4px);
        }
        .container {
            width: 90%;
            margin: auto;
            margin-top: 50px;
            background: rgba(255,255,255,0.12);
            padding: 25px;
            border-radius: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th,td {
            padding: 12px;
            border: 1px solid rgba(255,255,255,0.2);
            text-align: center;
        }
        th {
            background: rgba(0,0,0,0.4);
        }
        .approve-btn {
            background: #00ff99;
            color: black;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 8px;
        }
    </style>

</head>
<body>

<div class="overlay"></div>

<div class="container">

<h2 style="text-align:center;">Room Allotment Requests</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Request Date</th>
        <th>Status</th>
        <th>Approve</th>
    </tr>

    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['firstname']." ".$row['lastname']."</td>
            <td>".$row['request_date']."</td>
            <td>".$row['status']."</td>
            <td><a class='approve-btn' href='approve_room.php?id=".$row['id']."'>Approve</a></td>
        </tr>";
    }
    ?>
</table>

</div>

</body>
</html>

