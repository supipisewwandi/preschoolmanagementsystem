<?php
require_once('dbconnect.php'); // matches the actual filename
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sports Day</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">



    <style>
        body {
            background-color:pink;
            font-family: 'Nunito', sans-serif;
            padding-top: 20px;
        }

        /* Event Card */
        .detail-container {
            max-width: 800px;
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .detail-title {
            font-size: 36px;
            font-weight: 800;
            text-align: center;
            color: #333;
        }

        .event-image {
            max-width: 100%;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .section-heading {
            font-size: 20px;
            font-weight: 700;
            margin-top: 25px;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
        }

        .detail-item p {
            font-size: 17px;
            margin-bottom: 6px;
        }

      
    </style>
</head>

<body>

<div class="container d-flex justify-content-center">
    <div class="detail-container">

        <h2 class="detail-title">Sports Day</h2>
        <p class="text-center text-danger fw-semibold">A new experience to students</p>

        <div class="text-center">
            <img src="images/sports3.jpg" class="event-image" alt="Sports Day">
        </div>

        <p class="text-center text-muted fs-5">
            A full-day sports event filled with exciting games and cheerful activities.
        </p>

        <div class="section-heading">Event Details</div>
        <div class="detail-item">
            <p><strong>Date:</strong> 25May  2026</p>
            <p><strong>Time:</strong> 8.00 AM – 1.00 PM</p>
            <p><strong>Venue:</strong> Preschool Playground</p>
            <p><strong>Participants:</strong> All preschool students and teachers</p>
        </div>

        <div class="section-heading">Special Guest</div>
        <div class="detail-item">
            <p><strong>Chief Guest:</strong> Mr. Sunil Perera (Sports Officer)</p>
        </div>

        <div class="section-heading">Important</div>
        <p class="fs-5">
            Parents are kindly invited to attend. Please ensure children wear sports attire.
        </p>

        <div class="text-center mt-4">
            <a href="events.php" class="btn btn-lg text-white" style="background:#ff4081;">
                Back to Events
            </a>
        </div>
    </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html