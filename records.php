<?php
session_start();

// Check if the student is logged in
if (!isset($_SESSION['student_id'])) {
    // If not logged in, redirect to login page
    echo "<script>alert('Please log in first.'); window.location.href = 'studentlogin.html';</script>";
    exit();
}

// Retrieve the logged-in student ID
$student_id = $_SESSION['student_id'];

// Include your database connection code here
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tse";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from the database for the logged-in student only
$sql = "SELECT complaint.complaint_id, complaint.complaint_category, complaint.complaint_regdate, complaint_detail.complaint_status, complaint_detail.Complaint_Detail_ID 
FROM complaint 
INNER JOIN complaint_detail ON complaint.complaint_id = complaint_detail.complaint_id 
WHERE complaint.student_id = ? 
ORDER BY complaint_detail.Complaint_Detail_ID DESC";

// Prepare and bind the SQL statement
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>History</title>
    <link rel="stylesheet" href="records.css">
</head>
<body>
    <main class="table">
        <section class="header">
            <h1 style='font-family: Perpetua, sans-serif; font-size: 35px;'>Records</h1>
        </section>
        <section class="body">
            <table>
                <thead>
                    <tr>
                        <th style='font-family: Perpetua, sans-serif; font-size: 25px;'>ID</th>
                        <th style='font-family: Perpetua, sans-serif; font-size: 25px;'>Type</th>
                        <th style='font-family: Perpetua, sans-serif; font-size: 25px;'>Date</th>
                        <th style='font-family: Perpetua, sans-serif; font-size: 25px;'>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Output data of each row
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td style='font-family: Perpetua, sans-serif; font-size: 20px;'>" . $row["complaint_id"] . "</td>";
                            echo "<td style='font-family: Perpetua, sans-serif; font-size: 20px;'>" . $row["complaint_category"] . "</td>";
                            echo "<td style='font-family: Perpetua, sans-serif; font-size: 20px;'>" . $row["complaint_regdate"] . "</td>";
                            echo "<td style='font-family: Perpetua, sans-serif; font-size: 20px;'>" . $row["complaint_status"] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No data found</td></tr>";
                    }

                    // Close the database connection
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
