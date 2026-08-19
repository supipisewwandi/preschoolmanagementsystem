<?php
require_once('dbconnect.php');

// Assume parent is logged in and Parent_ID is stored in session
session_start();
$parent_id = $_SESSION['Parent_ID']; // Make sure parent login sets this

// Fetch the child(ren) of this parent
$children = $conn->query("SELECT Student_ID, First_Name, Last_Name FROM student_details WHERE Parent_ID = $parent_id");

?>

<!DOCTYPE html>
<html>
<head>
    <title>My Child's Progress Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background: #ffc0cb;
        }
        .card {
            background: white;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h1 class="text-center mb-4 text-white">My Child's Progress Reports</h1>

    <?php
    if($children->num_rows > 0){
        while($child = $children->fetch_assoc()){
            echo "<div class='card p-3 mb-4'>";
            echo "<h4>".$child['First_Name']." ".$child['Last_Name']."</h4>";

            // Fetch reports for this child
            $student_id = $child['Student_ID'];
            $reports = $conn->query("
                SELECT r.Report_Date, t.Teacher_Name, r.Writing, r.Reading, r.Speaking, r.Counting, r.Remark
                FROM progresses_report r
                JOIN teacher_details t ON r.Teacher_ID = t.Teacher_ID
                WHERE r.Student_ID = $student_id
                ORDER BY r.Report_Date DESC
            ");

            if($reports->num_rows > 0){
                echo "<table class='table table-bordered text-center mt-3'>
                        <tr>
                            <th>Date</th>
                            <th>Teacher</th>
                            <th>Writing</th>
                            <th>Reading</th>
                            <th>Speaking</th>
                            <th>Counting</th>
                            <th>Remark</th>
                        </tr>";

                while($report = $reports->fetch_assoc()){
                    echo "<tr>
                        <td>".$report['Report_Date']."</td>
                        <td>".$report['Teacher_Name']."</td>
                        <td>".$report['Writing']."</td>
                        <td>".$report['Reading']."</td>
                        <td>".$report['Speaking']."</td>
                        <td>".$report['Counting']."</td>
                        <td>".$report['Remark']."</td>
                    </tr>";
                }

                echo "</table>";
            } else {
                echo "<p>No reports available for this child yet.</p>";
            }

            echo "</div>"; // card
        }
    } else {
        echo "<p class='text-white'>You have no children registered.</p>";
    }
    ?>
</div>
</body>
</html>