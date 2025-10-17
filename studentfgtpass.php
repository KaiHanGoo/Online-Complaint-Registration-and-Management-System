<?php
session_start();

// Create connection
$conn = new mysqli('localhost', 'root', '', 'tse');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $email = $_POST['email'];

    // Check if email exists in the database
    $stmt = $conn->prepare("SELECT * FROM Student WHERE Student_Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Email exists, save email in session and show reset password form
        $_SESSION['email'] = $email;
        $_SESSION['stage'] = 'reset_password';
    } else {
        // Email does not exist, show an alert message
        echo "<script>alert('Email does not exist!!!'); window.location.href='Studentfgtpass.html';</script>";
    }
    $stmt->close();
}

if (isset($_POST['reset_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password === $confirm_password) {
        $email = $_SESSION['email'];

        $stmt = $conn->prepare("UPDATE Student SET Student_Password = ? WHERE Student_Email = ?");
        $stmt->bind_param("ss", $new_password, $email);

        if ($stmt->execute() === TRUE) {
            echo "<script>alert('Password reset successfully'); window.location.href='studentlogin.html';</script>";
            session_destroy();
        } else {
            echo "Error updating record: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "<script>alert('Passwords do not match');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="fgtpass.css">
</head>
<body>
    <div class="wrapper">
        <?php if (isset($_SESSION['stage']) && $_SESSION['stage'] === 'reset_password'): ?>
            <form action="" method="post">
                <h1>Reset Password</h1>
                <div class="inp">
                    <input type="password" placeholder="New Password" name="new_password" required>
                </div>
                <div class="inp">
                    <input type="password" placeholder="Confirm Password" name="confirm_password" required>
                </div>
                <br>
                <button type="submit" class="btn" name="reset_password">Reset</button>
            </form>
        <?php else: ?>
            <form action="" method="post">
                <h1>Forgot Password</h1>
                <h3>Enter your email address</h3>
                <div class="inp">
                    <input type="email" placeholder="Email" name="email" required>
                </div>
                <br>
                <button type="submit" class="btn" name="submit">Send</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>