<?php
require_once 'dbconnect.php';
session_start();
if(!isset($_SESSION['role']) || strtolower($_SESSION['role']) != "admin"){
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
body{
  margin:0;
  font-family:'Nunito',sans-serif;
  background: linear-gradient(135deg,#fbc2eb,#a6c1ee);
  background-size: 400% 400%;
  animation: bgMove 10s ease infinite;
}
@keyframes bgMove{
  0%{background-position:0% 50%;}
  50%{background-position:100% 50%;}
  100%{background-position:0% 50%;}
}

/* Layout */
.dashboard-wrapper{
  display:flex;
  min-height:100vh;
}

/* Sidebar */
.sidebar{
  width:260px;
  background: linear-gradient(180deg,#6a5acd,#ff4fa3);
  padding-top:30px;
  color:white;
  box-shadow: 5px 0 20px rgba(0,0,0,0.2);
}

.sidebar h4{
  text-align:center;
  font-weight:800;
  margin-bottom:30px;
}

.sidebar a{
  display:block;
  padding:14px 25px;
  color:white;
  text-decoration:none;
  font-weight:1000;
  border-radius:30px;
  margin:8px 15px;
  transition:0.3s;
}

.sidebar a:hover{
  background: rgba(255,255,255,0.2);
  transform:translateX(8px);
}

/* Main */
.main{
  flex:1;
  padding:50px;
}

/* Title */
.dashboard-title{
  font-weight:800;
  font-size:32px;
  background: linear-gradient(to right,#ff4fa3,#6a5acd);
  
}

/* Cards */
.card-box{
  border-radius:25px;
  padding:35px;
  text-align:center;
  color:white;
  border:none;
  transition:0.4s;
  box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

.card-box:hover{
  transform:translateY(-10px) scale(1.03);
}

/* Different Gradients */
.enroll-card{
  background: linear-gradient(to right,#36d1dc,#5b86e5);
}

.fees-card{
  background: linear-gradient(to right,#ff758c,#ff7eb3);
}

.msg-card{
  background: linear-gradient(to right,#11998e,#38ef7d);
}

.card-box h4{
  font-weight:700;
}

.card-box h1{
  font-size:45px;
  font-weight:800;
}

/* Responsive */
@media(max-width:992px){
  .sidebar{
    width:200px;
  }
}
</style>
</head>

<body>

<div class="dashboard-wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
  <h4>Admin Panel</h4>
  <a href="addstudent.php"> Enroll Students</a>
  <a href="adminaddusers.php">Users</a>
  <a href="teachersattendance.php"> Attendance</a>
  <a href="adminfee.php"> Fees</a>
  <a href="manageteachers.php">Teachers</a>
  <a href="classes.php"> Classes</a>
  <a href="viewparents.php"> Parents</a>
  <a href="addevent.php">Events</a>
  <a href="viewclassreport.php">View class Report</a>
  <a href="logout.php">Logout</a>
  
</div>

<!-- MAIN CONTENT -->
<div class="main">

<h1 class="dashboard-title mb-5 text-center text-white">Admin Dashboard</h1>

<div class="row g-4">

<!-- Students -->
<div class="col-md-4">
  <div class="card card-box enroll-card">
    <h4>Total Students</h4>
    <h1 id="studentCount">200+</h1>
    <p>Enrolled</p>
  </div>
</div>

<!-- Chats -->
<div class="col-md-4">
  <a href="adminchats.php" style="text-decoration:none;">
  <div class="card card-box msg-card">
    <h4>New Messages</h4>
    <h1 id="chatCount">10</h1>
    <p>Unread Chats</p>
  </div>
  </a>
</div>
<!-- Fees -->
<div class="col-md-4">
  <a href="adminfee.php" style="text-decoration:none;">
  <div class="card card-box fees-card">
    <h4>Overdue Fees</h4>
    <h1 id="feesCount">20</h1>
    <p>Invoices Pending</p>
  </div>
  </a>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>