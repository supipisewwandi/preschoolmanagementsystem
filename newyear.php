<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Year Celebration Full Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
         body { background-color: pink; font-family: 'Segoe UI', Tahoma, sans-serif; padding-top: 30px;}
        /* Container for the Flyer Content */
        .detail-container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        /* Title Styling */
        .detail-title {
            font-size: 36px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 5px;
            color: #0e0d0cf3; /* New Year event color */
        }
        
        /* Image Styling */
        .event-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Sub-Heading Styling (Matching the numbered text in the image) */
        .section-heading-container {
            display: flex;
            align-items: center;
            margin-top: 25px;
            margin-bottom: 10px;
        }
        .section-number {
            font-size: 24px;
            font-weight: 800;
            color: #100d0bef;
            margin-right: 15px;
            min-width: 40px;
            text-align: right;
        }
        .section-heading-text {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 2px;
            width: 100%;
        }

        /* Detail Item (Label/Value) Styling */
        .detail-item p {
            margin-bottom: 8px;
            font-size: 17px;
            padding-left: 55px;
        }
        
        .detail-item strong {
            display: inline-block;
            min-width: 150px; 
            font-weight: 700;
            color: #222121d1; /* Using event color for labels */
        }
        
        .event-description-lead {
            font-size: 17px;
            margin-bottom: 15px;
            text-align: center;
            color: #666;
        }
        
        .note-text {
            font-size: 17px;
            padding-left: 55px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="detail-container">
            <h2 class="detail-title">New Year Celebration</h2>
            <p class="text-center lead" style="color: #ff914d; font-weight: 600;">Joyful Activities and Traditional Games!</p>

            <div class="text-center">
                <img src="images/new year.jpg" class="event-image" alt="Children celebrating the New Year">
            </div>
            
            <p class="event-description-lead">
                A cultural celebration with music, games, and traditional activities for all students and staff.
            </p>
            
            <div class="section-heading-container">
                <span class="section-number"></span>
                <span class="section-heading-text">Celebration Details</span>
            </div>
            
            <div class="detail-item">
                <p><strong>Date:</strong> 12 April 2026</p>
                <p><strong>Time:</strong> 9.00 AM onward</p>
                <p><strong>Venue:</strong> Preschool Main Hall</p>
                <p><strong>Participants:</strong> All students,parents and staff</p>
            </div>

            <div class="section-heading-container">
                <span class="section-number"></span>
                <span class="section-heading-text">Chief Guest</span>
            </div>
            
            <div class="detail-item">
                <p><strong>Chief Guest:</strong> Mrs. Prashadi Jayasuriya ( Retired Principal)</p> 
            </div>
            
            <div class="section-heading-container">
                <span class="section-number"></span>
                <span class="section-heading-text">Important </span>
            </div>

            <p class="note-text mt-2">
                Children are encouraged to wear traditional dress to participate in the cultural games.
            </p>
            
            <div class="text-center mt-5">
                <a href="events.php" class="btn btn-lg text-white" style="background-color:rgb(176, 51, 126); border:none;">
                 Back to Events 
                </a>
            </div>
        </div>
    </div>
</div>


</body>
</html>
