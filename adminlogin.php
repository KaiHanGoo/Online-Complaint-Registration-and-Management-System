<?php
    if(isset($_POST['id']) && isset($_POST['password'])) {
        $ID = $_POST['id'];
        $PASSWORD = $_POST['password'];

        if(empty($ID) || empty($PASSWORD)) {
            echo "<script>alert('Please enter both ID and password!'); window.location.href = 'adminlogin.html';</script>";
        } else {
            $conn = new mysqli('localhost','root','','tse');
            if($conn->connect_error){
                die('Connection Failed: '. $conn->connect_error);
            } else {
                $stmt = $conn->prepare('SELECT * FROM Admin WHERE Admin_ID = ?');
                $stmt->bind_param("i", $ID); 
                $stmt->execute();
                $stmt_result = $stmt->get_result();
                if($stmt_result->num_rows > 0) {
                    $data = $stmt_result->fetch_assoc();
                    if($data['Admin_Password'] === $PASSWORD){
                        echo "<script>window.location.href = 'adminhome.php';</script>";
                    } else {
                        echo "<script>alert('Invalid ID or Password. Please try again!'); window.location.href = 'adminlogin.html';</script>";
                    }
                } else {
                    echo "<script>alert('Invalid ID or Password. Please try again!'); window.location.href = 'adminlogin.html';</script>";
                }
                $stmt->close();
            }
            $conn->close();
        }
    }
?>
