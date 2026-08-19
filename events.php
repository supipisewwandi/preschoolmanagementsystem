<?php
require_once('dbconnect.php');?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">



    <style>
        .event-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            cursor: pointer;
            text-decoration: none; /* Remove underline from the anchor tag */
            color: inherit;
            display: block; /* Make the whole card clickable */
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .event-img {
            width: 150px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
        }

        /* Styling for the content inside the card */
        .card-content {
            padding: 15px;
        }
        
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>

<body>
    
<?php include('header.php'); ?>
<section class="py-5" style="background: linear-gradient(135deg, #ffe6f2, #e6f7ff);">
    <div class="container">

        <h2 class="text-center mb-5" style="color:#ff66a3; font-weight:700;">
            Events
        </h2>

        <a href="sportsday.php" class="event-card bg-white mb-4">
            <div class="row align-items-center p-4">
                <div class="col-md-3 text-center">
                    <img src="images/sports2.jpg" class="event-img">
                </div>
                <div class="col-md-9">
                    <h4 class="fw-bold" style="color:#ff4081;">Sports Day</h4>
                    <p>📅 <strong>Date:</strong> 07 January 2026</p>
                    <p>Exciting races, teamwork, and cheerful activities for all students.</p>
                </div>
            </div>
        </a>

        <a href="annualtrip.php" class="event-card bg-white mb-4">
            <div class="row align-items-center p-4">
                <div class="col-md-3 text-center">
                    <img src="images/trip.jpg" class="event-img">
                </div>
                <div class="col-md-9">
                    <h4 class="fw-bold" style="color:#6a5acd;">Annual Trip</h4>
                    <p>📅 <strong>Date:</strong> 05 March 2026</p>
                    <p>A memorable adventure and a chance to explore the nature.</p>
                </div>
            </div>
        </a>

        <a href="newyear.php" class="event-card bg-white mb-4">
            <div class="row align-items-center p-4">
                <div class="col-md-3 text-center">
                    <img src="images/new year.jpg" class="event-img">
                </div>
                <div class="col-md-9">
                    <h4 class="fw-bold" style="color:#ff914d;"> New Year Celebration</h4>
                    <p>📅 <strong>Date:</strong> 12 April 2026</p>
                    <p>Fun activities, music, and a joyful celebration for everyone.</p>
                </div>
            </div>
        </a>

        <a href="annualconcert.php" class="event-card bg-white">
            <div class="row align-items-center p-4">
                <div class="col-md-3 text-center">
                    <img src="images/concert2.jpg" alt="image" class="event-img">
                </div>
                <div class="col-md-9">
                    <h4 class="fw-bold" style="color:#2a628f;">Annual Concert</h4>
                    <p>📅 <strong>Date:</strong> Thursday, December27, 2026</p>
                    <P>joyful celebration for everyone </P>
                    
                </div>
            </div>
        </a>

    </div>
</section>
<?php include('footer.php'); ?>
</body>
</html>