<html>
    <head>
<style>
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
  font-weight:600;
  border-radius:30px;
  margin:8px 15px;
  transition:0.3s;
}

.sidebar a:hover{
  background: rgba(255,255,255,0.2);
  transform:translateX(8px);
}
</style>
</head>
<body>
<div class="dashboard-wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
  <h4>Admin Panel</h4>
  <a href="addstudent.php"><i class="bi bi-person-plus"></i> Enroll Students</a>
  <a href="teachersattendance.php"><i class="bi bi-calendar-check"></i> Attendance</a>
  <a href="adminfee.php"><i class="bi bi-cash-coin"></i> Fees</a>
  <a href="viewteachers.php"><i class="bi bi-person-badge"></i> Teachers</a>
  <a href="classes.php"><i class="bi bi-book"></i> Classes</a>
  <a href="viewparents.php"><i class="bi bi-people"></i> Parents</a>
  <a href="addevent.php"><i class="bi bi-calendar-event"></i> Events</a>
</div>
</html>