<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Annual Trip </title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
 
  <style>
    
    body {
    background-color: pink; 
    font-family: 'Nunito', sans-serif;
    margin: 0;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

    /* Main content container */
    .main-content {
      flex: 1;
    
    }

    /* Fixed Top Header (Search & Help Bar) */
    .top-bar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background-color: #f8f9fa;
      z-index: 1030;
      padding: 5px 0;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .top-bar .input-group .form-control {
      height: 36px;
    }

    

    /* Detail Container */
    .detail-container {
      max-width: 800px;
      margin: 0 auto;
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .detail-title {
      font-size: 36px;
      font-weight: 800;
      text-align: center;
      margin-bottom: 10px;
      color: #120f23;
    }

    .event-image {
      max-width: 100%;
      height: auto;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .section-heading-container {
      display: flex;
      align-items: center;
      margin-top: 25px;
      margin-bottom: 10px;
    }

    .section-number {
      font-size: 24px;
      font-weight: 800;
      color: #6a5acd;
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

    .detail-item p {
      margin-bottom: 8px;
      font-size: 17px;
      padding-left: 55px;
    }

    .detail-item strong {
      display: inline-block;
      min-width: 150px;
      font-weight: 700;
      color: #21212591;
    }

    .event-description-lead, .note-text {
      font-size: 17px;
      text-align: center;
      margin-bottom: 15px;
      color: #0f0e0e;
    }

    .note-text {
      text-align: left;
      padding-left: 55px;
    }

    /* Footer */
    footer {
      background: linear-gradient(135deg, #ff66a3, #6a5acd);
      color: #fff;
      width: 100%;
      flex-shrink: 0;
    }

    footer a {
      color: #fff;
    }

    footer .social-icons i {
      font-size: 1.5rem;
    }

    footer iframe {
      border-radius: 10px;
    }

  </style>
</head>
<body>
<br>
  <!-- Main Content -->
  <div class="main-content">
    <div class="container">
      <div class="detail-container">
        <h2 class="detail-title">Annual Trip</h2>
        <p class="text-center lead" style="color: #0b0b0cd7; font-weight: 600;">Explore Nature and Wildlife!</p>

        <div class="text-center">
          <img src="images/trip.jpg" class="event-image" alt="Children enjoying an outdoor trip">
        </div>

        <p class="event-description-lead">
          A memorable outdoor educational trip and a chance to explore nature and wildlife.
        </p>

        <div class="section-heading-container">
          <span class="section-number"></span>
          <span class="section-heading-text">Trip Details</span>
        </div>

        <div class="detail-item">
          <p><strong>Date:</strong> 07 April 2026</p>
          <p><strong>Time:</strong> Departure at 7.00 AM</p>
          <p><strong>Venue:</strong> Pinnawala Elephant Orphanage</p>
          <p><strong>Participants:</strong> Students, teachers, and selected parents</p>
          <p><strong>Coordinator:</strong> Mrs. P. Fernando (Head Teacher)</p>
        </div>

        <div class="section-heading-container">
          <span class="section-number"></span>
          <span class="section-heading-text">Important</span>
        </div>

        <p class="note-text mt-2">
          Please bring water bottles and hats. Breakfast will be provided. The bus will return by 6:00 PM.
        </p>

        <div class="text-center mt-5">
          <a href="events.php" class="btn btn-lg text-white" style="background-color:#cc318c; border:none;">
            Back to Events
          </a>
        </div>
      </div>
    </div>
  </div>

  
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
