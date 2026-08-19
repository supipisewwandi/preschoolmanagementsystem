<?php
require_once('dbconnect.php');

session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != "parent"){
    header("Location: login.php");
    exit();
}

/* FETCH PARENT DATA FROM DATABASE */
$result = $conn->query("SELECT * FROM parent_details LIMIT 1");
$parent = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Parent Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap & Icons -->
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>

/* BASE STYLES */
body {
    background: pink;
    margin: 0;
    font-family: 'Nunito', sans-serif;
    display: flex;
    flex-direction: column;
}

/* DASHBOARD WRAPPER */
.dashboard-wrapper {
    display: flex;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: #0d6efd;
    padding: 30px;
    color: #fff;
    min-height: calc(100vh - 110px);
    position: sticky;
    top: 110px;
}

.sidebar h4 {
    font-weight: 1000;
}

.sidebar a {
    display: flex;
    align-items: center;
    padding: 20px;
    margin-bottom: 5px;
    background: #d7ecff;
    text-decoration: none;
    color: #000;
    border-radius: 8px;
    flex-direction: column;
    gap: 15px;
}

.sidebar a:hover,
.sidebar a.active {
    background: rgba(255,255,255,0.2);
}

/* MAIN CONTENT */
.main-content {
    flex: 1;
}

/* CARDS */
.card {
    border-radius: 12px;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,.05);
    margin-bottom: 20px;
}

.list-item {
    display: flex;
    align-items: center;
    padding: 20px 0;
    border-bottom: 1px solid #eee;
}

.list-item:last-child {
    border-bottom: none;
}

.icon-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-right: 15px;
    font-size: 16px;
}

/* RESPONSIVE */
@media (max-width: 992px) {

.dashboard-wrapper {
    flex-direction: column;
}

.sidebar {
    width: 100%;
    min-height: auto;
    top: 0;
}

.main-content {
    margin-left: 0;
}

}

</style>
</head>

<body>

<div class="dashboard-wrapper">

<!-- SIDEBAR -->
<div class="sidebar">

<h2><b>Parent Dashboard</b></h2><br>

<a href="#" class="active">Dashboard</a>
<a href="childprofile.php">My Child</a>
<a href="payment.php">Fees</a>
<a href="parentmessage.php">Messages</a>
<a href="parentsannouncement.php">Announcements</a>
<a href="studentuploadactivities.php">Academics</a>
<a href="logout.php">Logout</a>

</div>

<!-- MAIN CONTENT -->
<div class="main-content"><br>

<div class="d-flex justify-content-center align-items-center mb-4">
<h2><b>Parent Dashboard</b></h2>
</div>

<div class="row">

<!-- LEFT SIDE -->
<div class="col-lg-4">

<!-- PARENT DETAILS CARD -->
<div class="card p-3">

<h4 class="mb-3">Parent Details</h4>

<div class="d-flex align-items-center">
<i class="bi bi-person-circle"></i>

<div>

<strong>
<?php echo $parent['Parent_Name']; ?>
</strong><br>

<small class="text-muted">
Phone: <?php echo $parent['Phone']; ?>
</small><br>

<small class="text-muted">
Email: <?php echo $parent['Email_Address']; ?>
</small><br>

<small class="text-muted">
Address: <?php echo $parent['Address']; ?>
</small>

</div>

</div>
</div>

<!-- ACADEMICS -->
<div class="card p-3">

<h4 class="mb-3">Academics</h4>

<div class="list-item">
<div class="icon-circle bg-success">
<i class="bi bi-bar-chart-fill"></i>
</div>
Grades
</div>
</a>

<a href="attendance.php" style="text-decoration:none; color:inherit;">
<div class="list-item">
<div class="icon-circle bg-primary">
<i class="bi bi-calendar-check-fill"></i>
</div>
Attendance
</div>
</a>

<a href="studentuploadactivities.php" style="text-decoration:none; color:inherit;">

<div class="list-item">
<div class="icon-circle bg-warning">
<i class="bi bi-journal-text"></i>
</div>
Assignments
</div>
</a>

</div>

<!-- ADMIN -->
<div class="card p-3">

<h4 class="mb-3">Administration</h4>

<a href="payment.php" style="text-decoration:none; color:inherit;">
<div class="list-item">
<div class="icon-circle bg-warning">
<i class="bi bi-credit-card-fill"></i>
</div>
Fee Payment
</div>
</a>

<a href="permissionslips.php" style="text-decoration:none; color:inherit;">
<div class="list-item">
<div class="icon-circle bg-info">
<i class="bi bi-file-earmark-text-fill"></i>
</div>
Permission Slips
</div>
</a>

</div>

</div>

<!-- RIGHT SIDE -->
<div class="col-lg-8">

<div class="card p-3">

<h4 class="mb-3">Communication</h4>

<a href="parentmessage.php" style="text-decoration:none; color:inherit;">
<div class="list-item">
<div class="icon-circle bg-primary">
<i class="bi bi-chat-dots-fill"></i>
</div>
Direct Chat with Teacher
</div>
</a>

<a href="parentsannouncement.php" style="text-decoration:none; color:inherit;">
<div class="list-item">
<div class="icon-circle bg-info">
<i class="bi bi-megaphone-fill"></i>
</div>
Announcements
</div>
</a>

</div>

<!-- FEES -->
<div class="card p-3">

<h4 class="mb-3">
<i class="bi bi-cash-coin text-success me-2"></i>
Fees & Payments
</h4>

<div class="list-item">

<div class="icon-circle bg-warning">
<i class="bi bi-exclamation-circle-fill"></i>
</div>

<div>
<div class="fw-bold">Outstanding Balance</div>
<small class="text-danger">LKR 3,500 Due</small>
</div>

</div>

<div class="list-item">

<div class="icon-circle bg-success">
<i class="bi bi-check-circle-fill"></i>
</div>

<div>
<div class="fw-bold">Last Payment</div>
<small class="text-muted">LKR 5,000 — 10 Dec 2025</small>
</div>

</div>

<div class="list-item">

<div class="icon-circle bg-primary">
<i class="bi bi-calendar-event-fill"></i>
</div>

<div>
<div class="fw-bold">Next Due Date</div>
<small class="text-muted">25 Dec 2025</small>
</div>

</div>

<div class="d-grid gap-2 mt-3">

<a href="payment.php" class="btn btn-success">
<i class="bi bi-credit-card-fill me-2"></i>
Pay Now
</a>

<a href="paymenthistory.php" class="btn btn-outline-secondary">
<i class="bi bi-receipt-cutoff me-2"></i>
View Payment History
</a>

</div>
</div>

</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>