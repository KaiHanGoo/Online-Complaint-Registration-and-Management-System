<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home</title>
    <link rel="stylesheet" href="h.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Perpetua">

    <style>

         main {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 80vh;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .body {
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: auto;
        }

        table th,
        table td {
            padding: 70px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            border: 2px solid black;
            font-size: 20px;
        }

        table th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="navdir">
            <div class="logo" style="font-family: 'Perpetua', sans-serif; font-size:35px;">
                <img src="logo.png" alt="logo" style="margin-right: 10px;">Online Complaints Registration and Management System
            </div>
            <ul>
                <li style="font-family: 'Perpetua', sans-serif; font-size:25px;"><a href="management.php">Management</a></li>
                <li style="font-family: 'Perpetua', sans-serif; font-size:25px;"><a href="logout.php">Log Out</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <div class="content">
            <section class="header">
                <h1 style="font-family: 'Perpetua', sans-serif; font-size:55px">Complaints Submitted Today</h1>
            </section>
            <section class="body">
                <table>
                    <thead>
                        <tr>
                            <th style="font-family: 'Perpetua', sans-serif; font-size:40px">Date</th>
                            <th style="font-family: 'Perpetua', sans-serif; font-size:40px">Number of Complaints</th>
                        </tr>
                    </thead>
                    <tbody>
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

                        $current_date = date('Y-m-d'); // Get current date

                        $sql = "SELECT Complaint_RegDate, COUNT(*) as complaint_count 
                                FROM complaint 
                                WHERE Complaint_RegDate = '$current_date' 
                                GROUP BY Complaint_RegDate";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            // Output data of each row
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td style='font-family: Perpetua, sans-serif; font-size: 30px;'>" . $row["Complaint_RegDate"] . "</td>";
                                echo "<td style='font-family: Perpetua, sans-serif; font-size: 30px;'>" . $row["complaint_count"] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='2'>No complaints found today</td></tr>";
                        }

                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </section>
        </div>
    </main>
</body>

</html>
