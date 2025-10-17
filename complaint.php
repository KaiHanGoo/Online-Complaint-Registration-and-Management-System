<?php
session_start();

if (!isset($_SESSION['student_id'])) {
    echo "<script>alert('Please login first.'); window.location.href='studentlogin.html';</script>";
    exit;
}

$student_id = $_SESSION['student_id'];

// Create connection
$conn = new mysqli('localhost', 'root', '', 'tse');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function generateUniqueComplaintId($conn) {
    $min = 10000;
    $max = 99999;
    do {
        $complaint_id = rand($min, $max);
        $sql = "SELECT Complaint_ID FROM Complaint WHERE Complaint_ID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $complaint_id);
        $stmt->execute();
        $stmt->store_result();
    } while ($stmt->num_rows > 0);
    $stmt->close();
    return $complaint_id;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category = $_POST['category'];
    $details = $_POST['details'];

    $complaint_id = generateUniqueComplaintId($conn);
    $current_date = date('Y-m-d'); // Current date in YYYY-MM-DD format

    // Insert into Complaint table
    $sql = "INSERT INTO Complaint (Complaint_ID, Student_ID, Complaint_Category, Complaint_Description, Complaint_RegDate) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $complaint_id, $student_id, $category, $details, $current_date);

    if ($stmt->execute()) {
        // Insert into complaint_detail table
        $detail_sql = "INSERT INTO Complaint_Detail (Complaint_ID) VALUES (?)";
        $detail_stmt = $conn->prepare($detail_sql);
        $detail_stmt->bind_param("i", $complaint_id);

        if ($detail_stmt->execute()) {
            echo "<script>alert('Complaint submitted successfully. Your complaint ID is: $complaint_id'); window.location.href='studenthome.php';</script>";
        } else {
            echo "Error: " . $detail_sql . "<br>" . $conn->error;
        }

        $detail_stmt->close();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>YeYe Complaint Form</title>
    <link rel="stylesheet" href="complaint.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Perpetua">

</head>
<body>
    <div class="w">
        <form action="complaint.php" method="post">
            <div class="header">
                <h1 style="font-family: Perpetua, sans-serif;"><b>Complaint Form</b></h1>
                <br>
                <p style="font-family: Perpetua, sans-serif; font-size: 20px">Please send us details about the incident you would like to report. Our Complaint Center will analyze your complaint and take the appropriate measures in order that the reported situation will not occur at any other time in the future.</p>
                <br>
                <hr>
            </div>
            <br><br>
            <div class="form">
                <label for="id"><b style="font-family: Perpetua, sans-serif; font-size:22px;">ID:</b></label>
                <input type="text" class="form" id="id" value="<?php echo $student_id; ?>" name="id" readonly>
            </div>
            <br>
            <div id="formsection">
                <label><b style="font-family: Perpetua, sans-serif; font-size: 22px">Please select the category of your complaint from the following options (Pick one):</b></label>
                <div class="select" required>
                    <p style="font-family: Perpetua, sans-serif; font-size: 20px"><input type="radio" name="category" value="teacher"> Teacher-related concerns</p>
                    <p style="font-family: Perpetua, sans-serif; font-size: 20px"><input type="radio" name="category" value="facility"> Facility-related issues</p>
                    <p style="font-family: Perpetua, sans-serif; font-size: 20px"><input type="radio" name="category" value="academic"> Academic matters</p>
                    <p style="font-family: Perpetua, sans-serif; font-size: 20px"><input type="radio" name="category" value="financial"> Financial issues</p>
                    <p style="font-family: Perpetua, sans-serif; font-size: 20px"><input type="radio" name="category" value="safety"> Safety concerns</p>
                    <p style="font-family: Perpetua, sans-serif; font-size: 20px"><input type="radio" name="category" value="food"> Food-related complaint</p>
                    <p style="font-family: Perpetua, sans-serif; font-size: 20px"><input type="radio" name="category" value="clubsociety"> Club and Society concerns</p>
                </div>
            </div>
            <br><br>
            <label for="subject"><b style="font-family: Perpetua, sans-serif; font-size:22px;">Complaint Details:</b></label>
            <textarea id="subject" name="details" placeholder="Write down your comment..." style="height:200px" required></textarea>
            <button type="submit" class="btn" style="font-family: Perpetua, sans-serif; font-size:24px">Submit</button>
        </form>
    </div>
</body>
</html>
