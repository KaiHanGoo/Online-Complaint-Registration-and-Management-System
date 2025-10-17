<?php
    $ID = $_POST['id'];
    $NAME = $_POST['username'];
    $EMAIL = $_POST['email'];
    $PASSWORD = $_POST['password'];
    $DATE = date('Y-m-d');

    // Database connection
    $conn = new mysqli('localhost','root','','tse');
    if($conn->connect_error){
        die('Connection Failed: '. $conn->connect_error);
    } else {
        // Check if the ID already exists in the database
        $check_stmt = $conn->prepare("SELECT * FROM Student WHERE Student_ID = ?");
        $check_stmt->bind_param("i", $ID);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        if($result->num_rows > 0) {
            echo "<script>alert('This ID is already registered. Please choose a different ID.'); window.location.href = 'studentregister.html';</script>";
        } else {
            // Insert new record if the ID is not already registered
            $insert_stmt = $conn->prepare("INSERT INTO Student (Student_ID, Student_Username, Student_Email, Student_Password, Student_RegDate) VALUES (?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("issss", $ID, $NAME, $EMAIL, $PASSWORD, $DATE);
            if ($insert_stmt->execute()) {
                echo "<script>alert('Register Successfully. Login now!!!'); window.location.href = 'studentlogin.html';</script>";
            } else {
                echo "<script>alert('Failed to register. Please try again.'); window.location.href = 'studentregister.html';</script>";
            }
            $insert_stmt->close();
        }
        $check_stmt->close();
        $conn->close();   
    }
?>
