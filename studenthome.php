<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    echo "<script>alert('Please log in first.'); window.location.href = 'studentlogin.html';</script>";
    exit();
}

$student_id = $_SESSION['student_id'];

$conn = new mysqli('localhost', 'root', '', 'tse');

if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
}

$stmt = $conn->prepare('SELECT * FROM Student WHERE Student_ID = ?');
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $student_data = $result->fetch_assoc();
} else {
    echo "<script>alert('No student data found.'); window.location.href = 'studentlogin.html';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Home</title>
    <link rel="stylesheet" href="h.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Perpetua">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        .outer-box {
            position: relative;
            margin-top: -420px;
            margin-left: 935px;
        }
        .outer-box::before {
            content: "";
            position: absolute;
            top: -105px;
            left: -8px;
            width: 590px; /* Slightly larger than the .hometitle box */
            height: 503px; /* Adjust height based on content */
            border-radius: 15px;
            background-color: rgba(255, 255, 255, 0.5); /* Transparent background */
            border: 2px solid rgba(0, 0, 0, 0.1); /* Subtle border */
            z-index: 0;
        }
        .hometitle {
            text-align: center;
            background-color: lightcyan; /* Light gray background */
            padding: 8px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            max-width: 550px;
            color: darkblue; /* Dark gray text */
            font-family: 'Perpetua', sans-serif;
            position: relative;
            z-index: 1;
            margin-left:5px;
            top:-65px;
            height: 410px;
        }
        
        img {
            margin: 20px auto;
            display: block;
            max-width: 100%;
            height: auto;
        }

        .icon {
            font-size: 75px; /* Size of the icon */
            color: darkblue; /* Color of the icon */
            margin-bottom: -20px;
            margin-left:15px;
            margin-top:30px;
        }

        .btn {
            display: inline-block;
            margin-top: 5px;
            margin-left: 10px;
            padding: 10px 20px;
            background-color: darkblue;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size:18px;
            transition: background-color 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Add a subtle shadow */

        }

        .btn:hover {
            background-color: #1a1aff; /* Change to a slightly lighter blue on hover */
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
    </style>
</head>
<body>
   <nav class="navbar">
        <div class="navdir">
            <div class="logo" style="font-family: 'Perpetua', sans-serif; font-size:30px;"><img src="logo.png" alt="logo" style="margin-right: 10px;">Online Complaints Registration and Management System</div>
            <ul>
                <strong><li style="font-family: 'Perpetua', sans-serif; font-size:25px;"><a href="complaint.php">Complaint</a></li></strong>
                <strong><li style="font-family: 'Perpetua', sans-serif; font-size:25px;"><a href="records.php">Records</a></li></strong>
                <strong><li style="font-family: 'Perpetua', sans-serif; font-size:25px;"><a href="logout.php">Log Out</a></li></strong>
            </ul>
        </div>
    </nav>
    <h2 style="margin-left:20px; margin-top: 15px; font-family: Perpetua, sans-serif; font-size: 30px;">Hello, <?php echo htmlspecialchars($student_data['Student_Username']); ?> (ID: <?php echo htmlspecialchars($student_id); ?>)</h2>
    <!-- Additional student-specific content can be loaded here -->
    <img src="studenthome2.jpg" alt="Description of image" width="900" height="560" style="margin-left:20px; margin-top: -10px">
    <div class="outer-box">
    <div class="hometitle">
        <i class="fas fa-user-graduate icon"></i>
        <h1 style="font-size:75px; margin-top:40px;">Student Portal</h1>
        <h2 style="font-size:35px; margin-top:-40px; color:black;">Welcome to your portal</h2>
        <h2 style="color:black; margin-top:-15px;">You can manage all school-related complaints here.</h2>
        <a href="complaint.php" class="btn">Submit a Complaint</a>
    </div>
    </div>

</body>
</html>
