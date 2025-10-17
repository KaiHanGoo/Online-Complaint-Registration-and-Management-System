<?php
session_start();

if(isset($_POST['id']) && isset($_POST['password'])) {
    $ID = $_POST['id'];
    $PASSWORD = $_POST['password'];

    if(empty($ID) || empty($PASSWORD)) {
        echo "<script>alert('Please enter both ID and password!'); window.location.href = 'studentlogin.html';</script>";
    } else {
        $conn = new mysqli('localhost','root','','tse');
        if($conn->connect_error){
            die('Connection Failed: '. $conn->connect_error);
        } else {
            $stmt = $conn->prepare('SELECT * FROM Student WHERE Student_ID = ?');
            $stmt->bind_param("i", $ID); 
            $stmt->execute();
            $stmt_result = $stmt->get_result();
            if($stmt_result->num_rows > 0) {
                $data = $stmt_result->fetch_assoc();
                if($data['Student_Password'] === $PASSWORD){
                    $_SESSION['student_id'] = $ID; // Store student ID in session
                    echo "<script>window.location.href = 'studenthome.php';</script>";
                } else {
                    echo "<script>alert('Invalid ID or Password. Please try again!'); window.location.href = 'studentlogin.html';</script>";
                }
            } else {
                echo "<script>alert('Invalid ID or Password. Please try again!'); window.location.href = 'studentlogin.html';</script>";
            }
            $stmt->close();
        }
        $conn->close();
    }
}

?>
