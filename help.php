<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help </title>
    
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">


    <style>
        body {
            background-color: pink;
        }
        .help-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }
        h2, h4 {
            color: #2b5797;
        }
    </style>
</head>
<body>
 <?php include('header.php'); ?>
<div class="container mt-4">

    <!-- Page Title -->
    <div class="text-center mb-4">
        <h2>Help & User Guide</h2>
        <p class="text-muted">Learn how to use the Preschool Management System easily</p>
    </div>

    <!-- STUDENT MANAGEMENT -->
    <div class="help-section">
        <h4> Add Students</h4>
        <ul>
            <li><strong>Add Student:</strong> Go to Students → Add Student and fill in details.</li>
            <li><strong>Edit Student:</strong> Open Student Listand click the Edit button.</li>
            <li><strong>Delete Student:</strong> Click Delete → Confirm popup message.</li>
        </ul>
    </div>
    <!-- ATTENDANCE -->
    <div class="help-section">
        <h4> Attendance Management</h4>
        <ul>
            <li>Select class and date to mark attendance.</li>
            <li>View previous attendance in <em>Attendance Records</em>.</li>
        </ul>
    </div>

    <!-- EVENTS -->
    <div class="help-section">
        <h4>Events & Notices</h4>
        <ul>
            <li><strong>Flyer Mode:</strong> Events display as a clean paragraph-style flyer.</li>
            <li><strong>Notices:</strong> Add important announcements including holidays and reminders.</li>
        </ul>
    </div>

  

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include('footer.php'); ?>
</body>
</html>
