<?php
session_start();
if(!isset($_SESSION['role']) || strtolower($_SESSION['role']) != "teacher"){
    header("Location: login.php");
    exit();
}

include "dbconnect.php";

/* ===== GET TEACHER DETAILS ===== */
$teacherID = $_SESSION['Teacher_ID'] ?? 1; // default teacher if session not set
$teacherSql = "SELECT * FROM teacher_details WHERE Teacher_ID='$teacherID'";
$teacherResult = $conn->query($teacherSql);
$teacher = $teacherResult->fetch_assoc();
$teacherName = $teacher['Teacher_Name'] ?? "Teacher";

/* ===== ATTENDANCE PERCENTAGE ===== */
$attendanceSql = "
SELECT 
ROUND(
 (SUM(CASE WHEN Status='Present' THEN 1 ELSE 0 END) / COUNT(*)) * 100
) AS percentage
FROM attendance_info
";
$attendanceResult = $conn->query($attendanceSql);
$attendanceRow = $attendanceResult->fetch_assoc();
$attendancePercentage = $attendanceRow['percentage'] ?? 0;

/* ===== LESSON COUNT ===== */
$lessonResult = $conn->query("SELECT COUNT(*) AS total FROM teacher_activities");
$lessonRow = $lessonResult->fetch_assoc();
$lessonCount = $lessonRow['total'] ?? 0;

/* ===== MESSAGE COUNT ===== */
$messageResult = $conn->query("SELECT COUNT(*) AS total FROM chats");
$messageRow = $messageResult->fetch_assoc();
$messageCount = $messageRow['total'] ?? 0;

/* ===== RECENT ACTIVITIES ===== */
$activities = $conn->query("SELECT * FROM teacher_activities ORDER BY Activity_ID DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
body{
    font-family: 'Nunito', sans-serif;
    background:pink;
    margin:0;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    background: linear-gradient(180deg,#4e73df,#224abe);
    padding:20px;
    color:white;
}
.sidebar a{
    display:block;
    padding:20px;
    margin-bottom:10px;
    border-radius:8px;
    color:white;
    text-decoration:none;
    transition:0.3s;
}
.sidebar a:hover,
.sidebar a.active{
    background:rgba(255,255,255,0.2);
    transform:translateX(5px);
}

/* MAIN CONTENT */
.main-content{
    margin-left:250px;
    padding:30px;
}

/* TOPBAR */
.topbar{
    background:aqua;
    padding:15px 25px;
    border-radius:12px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    margin-bottom:25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* CARDS */
.dashboard-card{
    border:none;
    border-radius:15px;
    padding:20px;
    color:white;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}
.dashboard-card:hover{
    transform:translateY(-5px);
}
.bg-students{ background:linear-gradient(135deg,#36d1dc,#5b86e5); }
.bg-attendance{ background:linear-gradient(135deg,#ff758c,#ff7eb3); }
.bg-lessons{ background:linear-gradient(135deg,#11998e,#38ef7d); }
.bg-messages{ background:linear-gradient(135deg,#667eea,#764ba2); }

/* ACTIVITY */
.activity-card{
    border-radius:15px;
    box-shadow:0 6px 15px rgba(0,0,0,0.05);
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar"> <h2> Teacher dashbord </h2>
<a class="active"><b>Dashboard</b></a>
<a href="markattendance.php"><b></i>Attendance</b></a>
<a href="teachermessage.php"><b>Messaging</b></a>
<a href="teacheractivities.php"><b>Lessons</b></a>
<a href="studentreport.php"><b>Progress report</b></a>
<a href="dailyreport.php"><b>Daily report</b></a>



<a href="logout.php"> <b>Logout</b></a>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">

<!-- TOPBAR -->
<div class="topbar">
    <h2 class="mb-0"><b>Welcome, <?= $teacherName ?></b></h2>
    <div>
        <i class="bi bi-bell fs-5 me-3"></i>
        <!-- Teacher icon with link to profile -->
        <a href="teacherprofile.php" class="text-dark fs-3">
            <i class="bi bi-person-circle"></i>
        </a>
    </div>
</div>

<!-- DASHBOARD CARDS -->
<div class="row g-4 mb-4">
<div class="col-md-3">
<div class="dashboard-card bg-students">
<h4>Students</h4>
<h2>50+</h2>
</div>
</div>

<div class="col-md-3">
<div class="dashboard-card bg-attendance">
<h4>Attendance</h4>
<h2><?= $attendancePercentage ?>%</h2>
</div>
</div>

<div class="col-md-3">
<div class="dashboard-card bg-lessons">
<h4>Lessons</h4>
<h2><?= $lessonCount ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="dashboard-card bg-messages">
<h6>Messages</h6>
<h2><?= $messageCount ?></h2>
</div>
</div>
</div>

<!-- RECENT ACTIVITIES -->
<div class="card activity-card">
<div class="card-header bg-primary text-white rounded-top">
Recent Activities
</div>
<div class="card-body">
<ul class="list-group list-group-flush">
<?php while ($row = $activities->fetch_assoc()): ?>
<li class="list-group-item">
<?= $row['Title'] ?> - <?= $row['Description'] ?>
</li>
<?php endwhile; ?>
</ul>
</div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>