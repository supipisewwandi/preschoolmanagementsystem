<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>
body{
  font-family:'Poppins',sans-serif;
  background:linear-gradient(135deg,#ffe6f0,#ffd6e0,#fbc2eb);
  min-height:100vh;
  padding-top:120px;
}

/* HEADER */
.notification-header{
  background:linear-gradient(135deg,#e84393,#fd79a8);
  color:white;
  padding:25px;
  border-radius:20px;
  box-shadow:0 15px 40px rgba(0,0,0,0.15);
  margin-bottom:30px;
}

/* GLASS CARD */
.notification-card{
  border:none;
  border-radius:20px;
  padding:20px;
  background:rgba(255,255,255,0.9);
  backdrop-filter:blur(10px);
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  transition:0.3s ease;
  position:relative;
  overflow:hidden;
}

/* Left Accent Line */
.notification-card::before{
  content:"";
  position:absolute;
  left:0;
  top:0;
  width:6px;
  height:100%;
  background:linear-gradient(#e84393,#fd79a8);
}

/* Hover Effect */
.notification-card:hover{
  transform:translateY(-6px);
  box-shadow:0 15px 40px rgba(232,67,147,0.3);
}

/* UNREAD BADGE */
.unread-badge{
  position:absolute;
  top:15px;
  right:15px;
  background:#e84393;
  color:white;
  font-size:0.7rem;
  padding:4px 10px;
  border-radius:50px;
}

/* TIME */
.time-text{
  font-size:0.8rem;
  color:#888;
}

/* ICON */
.icon-circle{
  width:45px;
  height:45px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  background:linear-gradient(135deg,#ff9a9e,#fad0c4);
  color:white;
  font-size:1.2rem;
  margin-right:15px;
}
</style>
</head>

<body>

<div class="container">

  <?php include('header.php'); ?>
  <br>
  <div class="notification-header d-flex justify-content-between align-items-center">
      <h4 >
        Notification Center
      </h4>  
  </div>
  <!-- Notification 1 -->
  <div class="notification-card mb-4">
    <div class="d-flex align-items-start">
      <div class="icon-circle">
        <i class="bi bi-people"></i>
      </div>
      <div>
        <h6 class="fw-semibold mb-1">Parents Meeting</h6>
        <p class="mb-2 text-muted">Parents meeting will be held on 20th March.</p>
        <div class="time-text"><i class="bi bi-clock me-1"></i>2 days ago</div>
      </div>
    </div>
  </div>

  <!-- Notification 2 -->
   <div class="notification-card mb-4">
    <div class="d-flex align-items-start">
      <div class="icon-circle">
        <i class="bi bi-calendar-event"></i>
      </div>
      <div>
        <h6 class="fw-semibold mb-1">New Event Added</h6>
        <p class="mb-2 text-muted">Annual Sports Day will be held on 25th May.</p>
        <div class="time-text"><i class="bi bi-clock me-1"></i>2 hours ago</div>
      </div>
    </div>
  </div>
  

  <!-- Notification 3 -->
  <div class="notification-card mb-4">
    <div class="d-flex align-items-start">
      <div class="icon-circle">
        <i class="bi bi-cash-coin"></i>
      </div>
      <div>
        <h6 class="fw-semibold mb-1">Fee Reminder</h6>
        <p class="mb-2 text-muted">Please pay monthly fees before the deadline.</p>
        <div class="time-text"><i class="bi bi-clock me-1"></i>2 days ago</div>
      </div>
    </div>
  </div>

</div>
<?php include('footer.php'); ?>
</body>
</html>