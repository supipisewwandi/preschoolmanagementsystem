<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Annual Concert</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: pink;
            font-family: 'Nunito', sans-serif;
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

        footer {
            margin-top: 80px;
        }
    </style>
</head>

<body>


 <br>
<div class="container d-flex justify-content-center">
    <div class="detail-container">

        <h2 class="detail-title">Annual Concert</h2>
        <p class="text-center text-danger fw-semibold">A celebration of creativity and joy</p>

        <div class="text-center">
            <img src="images/concert2.jpg" class="event-image" alt="Concert">
        </div>

        <p class="text-center text-muted fs-5">
            An enjoyable evening where children showcase their talents through music, dance, and drama.
        </p>

        <div class="section-heading">Event Details</div>
        <div class="detail-item">
           <p><strong>Date:</strong> 15 December 2026</p>
            <p><strong>Time:</strong> 4.00 PM – 7.00 PM</p>
            <p><strong>Venue:</strong> Preschool Main Hall</p>
            <p><strong>Participants:</strong> All preschool students ,parents and teachers</p>
        </div>
        <div class="section-heading">Program Highlights</div>
        <div class="detail-item">
            <ul class="fs-5">
        <li>Welcome Dance</li>
        <li>Drama Performances</li>
        <li> Singing Performances</li>
        <li> Group Dances</li>
    </ul>
            
        </div>
        <div class="section-heading">Special Guest</div>
        <div class="detail-item">
            <p><strong>Chief Guest:</strong> Mr. R.Samarasinghe (Minister)</p>
        </div>

        <div class="section-heading">Important</div>
        <p class="fs-5">
            Parents are kindly invited to attend. Please ensure children arrive on time in their costumes.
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
</html>