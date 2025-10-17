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

$sql = "SELECT complaint.Complaint_ID, complaint.Complaint_Category, complaint.Complaint_RegDate, complaint.Complaint_Description, complaint_detail.Complaint_Status, complaint_detail.Complaint_Detail_ID 
        FROM complaint 
        INNER JOIN complaint_detail ON complaint.Complaint_ID = complaint_detail.Complaint_ID ORDER BY complaint_detail.Complaint_Detail_ID DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management</title>
    <link rel="stylesheet" href="management.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Perpetua">

    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0, 0, 0);
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <main class="table">
        <section class="header">
            <h1 style='font-family: Perpetua, sans-serif; font-size: 35px;'>Management</h1>
        </section>
        <section class="body">
            <table>
                <thead>
                    <tr>
                        <th style='font-family: Perpetua, sans-serif; font-size: 25px;'>Complaint Number</th>
                        <th style='font-family: Perpetua, sans-serif; font-size: 25px;'>Category</th>
                        <th style='font-family: Perpetua, sans-serif; font-size: 25px;'>Date</th>
                        <th style='font-family: Perpetua, sans-serif; font-size: 25px;'>Description</th>
                        <th style='font-family: Perpetua, sans-serif; font-size: 25px;'>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        // Output data of each row
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td style='font-family: Perpetua, sans-serif; font-size: 20px;'>" . $row["Complaint_ID"] . "</td>";
                            echo "<td style='font-family: Perpetua, sans-serif; font-size: 20px;'>" . $row["Complaint_Category"] . "</td>";
                            echo "<td style='font-family: Perpetua, sans-serif; font-size: 20px;'>" . $row["Complaint_RegDate"] . "</td>";
                            echo "<td><button onclick='viewDescription(\"" . htmlspecialchars($row["Complaint_Description"], ENT_QUOTES) . "\")'>View Description</button></td>";
                            echo "<td>
                                    <div>
                                        <span>" . $row["Complaint_Status" ?? 'Delivered'] . "</span>
                                        <button onclick='editStatus(this, " . $row["Complaint_ID"] . ")'>Edit</button>
                                    </div>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No complaints found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </main>

    <!-- The Modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <p id="descriptionContent"></p>
        </div>
    </div>

    <script>
        function viewDescription(description) {
            document.getElementById('descriptionContent').innerText = description;
            document.getElementById('myModal').style.display = "block";
        }

        function closeModal() {
            document.getElementById('myModal').style.display = "none";
        }

        function editStatus(button, complaintID) {
            var statusSpan = button.parentNode.querySelector('span');
            var currentStatus = statusSpan.innerText.trim();
            var newStatus = prompt("Enter new status (Processing, Completed, Delivered)", "Delivered");

            // Validate the new status
            if (newStatus !== null) {
                newStatus = newStatus.trim();
                if (newStatus === 'Processing' || newStatus === 'Completed' || newStatus === 'Delivered') {
                    statusSpan.innerText = newStatus;
                    updateComplaintStatus(complaintID, newStatus); // Call function to update status in database
                } else {
                    alert("Invalid status. Please enter Processing, Completed, or Delivered.");
                }
            }
        }

        function updateComplaintStatus(complaintID, newStatus) {
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "update_status.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    // Handle response from server if needed
                }
            };
            xhr.send("complaintID=" + complaintID + "&newStatus=" + newStatus);
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('myModal')) {
                closeModal();
            }
        }
    </script>

    <?php
    // Close the connection after all data processing
    $conn->close();
    ?>
</body>

</html>
