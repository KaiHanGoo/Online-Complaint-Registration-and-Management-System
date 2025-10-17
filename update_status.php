<?php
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

// Get the complaint ID and new status from the AJAX request
$complaintID = $_POST['complaintID'];
$newStatus = $_POST['newStatus'];

// Update the status in the database
$sql = "UPDATE complaint_detail SET Complaint_Status='$newStatus' WHERE Complaint_ID='$complaintID'";

if ($conn->query($sql) === TRUE) {
    echo "Status updated successfully";
} else {
    echo "Error updating status: " . $conn->error;
}

$conn->close();
?>
