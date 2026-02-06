<?php
include("../database/connection.php");
// fetch requests oldest first
$query = "SELECT rr.*, r.firstname, r.lastname FROM room_requests rr
          LEFT JOIN registration r ON rr.student_id = r.id
          ORDER BY rr.request_date ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Room Requests</title>
    <style>
        body{margin:0;font-family:Poppins, sans-serif;background-image:url('https://w0.peakpx.com/wallpaper/...');background-size:cover;color:white;}
        .overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.45);backdrop-filter: blur(4px);}
        .container{width:90%;margin:40px auto;background:rgba(255,255,255,0.12);padding:20px;border-radius:12px;}
        table{width:100%;border-collapse:collapse}
        th,td{padding:12px;border:1px solid rgba(255,255,255,0.15);text-align:center}
        th{background:rgba(0,0,0,0.4)}
        .approve{background:#00ff99;color:black;padding:8px 12px;border-radius:8px;text-decoration:none}
        .reject{background:#ff6666;color:white;padding:8px 12px;border-radius:8px;text-decoration:none}
    </style>
</head>
<body>
<div class="overlay"></div>
<div class="container">
    <h2 style="text-align:center;">Room Allotment Requests</h2>
    <table>
        <tr><th>ID</th><th>Student</th><th>Request Date</th><th>Status</th><th>Action</th></tr>
        <?php while($row=mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['firstname'].' '.$row['lastname']); ?></td>
            <td><?php echo $row['request_date']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <?php if($row['status']=='Pending'){ ?>
                    <a class="approve" href="approve_and_allocate.php?id=<?php echo $row['id']; ?>">Approve & Allocate</a>
                    <a class="reject" href="reject_request.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Reject this request?')">Reject</a>
                <?php } else {
                    echo $row['status'];
                } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
