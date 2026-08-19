<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>School Announcements</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>

body{
    font-family:'Nunito', sans-serif;
    background:#ffc0cb; /* Pink background */
}

/* Page Header */
.page-header{
    background:linear-gradient(135deg,#ff6b81,#ff92a9); /* Pink gradient header */
    color:white;
    padding:30px;
    border-radius:12px;
    text-align:center;
}

/* Announcement Card */
.announce-card{
    border:none;
    border-left:6px solid #ff6b6b;
    border-radius:12px;
    transition:0.3s;
}

.announce-card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.date-badge{
    background:#0d6efd;
    font-size:12px;
    padding:6px 10px;
}

</style>
</head>

<body>

<div class="container mt-5">

    <!-- Header -->
    <div class="page-header mb-4 shadow-sm">
        <h1 class="mb-1">School Announcements</h1>
    </div>


    <!-- Announcement Card -->
    <div class="card shadow-sm mb-4 announce-card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0">School Trip Notice</h5>
                <span class="badge date-badge">20 May 2026</span>
            </div>

            <p class="mt-3">
                Our annual <strong>school trip</strong> will be held on <b>5th January</b>.
                Parents are kindly requested to send the signed <strong>consent form</strong>
                before <b>2nd January</b>.
            </p>

        </div>
    </div>


    <!-- Another Announcement Card -->
    <div class="card shadow-sm mb-4 announce-card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0">Parent Meeting</h5>
                <span class="badge date-badge">18 May 2026</span>
            </div>

            <p class="mt-3">
                A <strong>parent-teacher meeting</strong> will be held on
                <b>25th May at 9.30 AM</b>. Parents are encouraged to attend
                and discuss the progress of their children.
            </p>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>