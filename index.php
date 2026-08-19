<?php
include "dbconnect.php";
$uploadDir = 'uploads/'; // folder where admin uploads images
$result = $conn->query("SELECT * FROM event_details WHERE Date >= CURDATE() ORDER BY Date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

  <style>
    .carousel-item {
      height: 90vh;
      min-height: 400px;
    }

    .carousel-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .event-card {
      transition: transform 0.3s, box-shadow 0.3s;
      border-radius: 15px;
    }

    .event-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    .event-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        cursor: pointer;
        text-decoration: none; /* Remove underline from the anchor tag */
        color: inherit;
        display: block; /* Make the whole card clickable */
    }

    .event-img {
      width: 150px;
      height: 120px;
      object-fit: cover;
      border-radius: 12px;
    }

    .footer-copyright {
      width: 100%;
      background: #ffffff;
      color: #000000;
      padding: 10px 0;
      text-align: center;
      border-top: 1px solid #ddd;
      position: relative;
      left: 0;
    }
  </style>
</head>

<body>
<?php include('header.php'); ?>
<!-- CAROUSEl-->

<div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000" data-bs-wrap="true">
  
  <!-- Indicators/Dots -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
  </div>

  <!-- Slides -->
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/Pre8.jpg" class="d-block w-100" alt="Slide 1">
    </div>
    <div class="carousel-item">
      <img src="images/pre6.jpg" class="d-block w-100" alt="Slide 2">
    </div>
    <div class="carousel-item">
      <img src="images/Pre3.jpg" class="d-block w-100" alt="Slide 3">
    </div>
    <div class="carousel-item">
      <img src="images/pre10.jpg" class="d-block w-100" alt="Slide 4">
    </div>
  </div>

  <!-- Controls/Arrows -->
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>

</div>

<!-- ================= ABOUT ================= -->
<section class="py-5 bg-light">
  <div class="container">
    <p style="text-align: justify;">
      The Co-Op Preschool Management System serves as a centralized platform for managing students, teachers, parents, and administrative tasks efficiently, ensuring a smooth and organized functioning of the preschool. 
      This system is particularly useful for cooperative preschools that aim to enhance collaboration among staff and maintain transparent communication with parents.
      The system includes features such as student registration, attendance tracking, homework management, activity planning, and performance monitoring. 
      Teachers can easily mark attendance, assign homework, schedule classroom activities, and update progress reports, while parents can stay informed about their child’s learning milestones and upcoming events. 
      Automated notifications and reminders help parents and staff stay updated on important tasks and announcements, improving engagement and accountability.
      Administrators can use the system to generate reports, track fees, manage staff information, and maintain detailed records of each student’s development. 
      Its intuitive and visually appealing interface, often designed with bright colors and child-friendly icons, ensures easy navigation for both staff and parents.
      By automating routine tasks, the Co-Op Preschool Management System reduces paperwork, minimizes errors, and saves time, allowing teachers to focus on quality education. 
      It promotes better organization, stronger communication, and a more engaging learning environment for children. 
      Overall, it is an essential tool for cooperative preschools seeking to improve efficiency, enhance parent-teacher collaboration, and provide a structured and enjoyable learning experience for young learners. 
    </p>
  </div>
</section>

<!--  STATS -->
<section class="py-5" style="background:#ffe8f3;">
  <div class="container text-center">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="bg-white p-4 rounded shadow-sm">
          <h2 class="fw-bold text-primary">200+</h2>
          <p><b>Students</b></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="bg-white p-4 rounded shadow-sm">
          <h2 class="fw-bold text-primary">10</h2>
          <p><b>Teachers</b></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="bg-white p-4 rounded shadow-sm">
          <h2 class="fw-bold text-primary">5</h2>
          <p><b>Staff Members</b></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= EVENTS (DYNAMIC) ================= -->
<section class="py-5" style="background: linear-gradient(135deg, #ffe6f2, #e6f7ff);">
    <div class="container">
        <h2 class="text-center mb-5" style="color:#ff66a3; font-weight:700;">Upcoming Events</h2>

        <?php 
        if($result && $result->num_rows > 0){
            while($event = $result->fetch_assoc()):
                $imgPath = ($event['image'] && file_exists($uploadDir.$event['image'])) ? $uploadDir.$event['image'] : 'images/placeholder.png';
        ?>
            <a href="eventdetails.php?id=<?php echo $event['Event_ID']; ?>" class="event-card bg-white mb-4">
                <div class="row align-items-center p-4">
                    <div class="col-md-3 text-center">
                        <img src="<?php echo $imgPath; ?>" class="event-img">
                    </div>
                    <div class="col-md-9">
                        <h4 class="fw-bold" style="color:#ff4081;"><?php echo htmlspecialchars($event['Title']); ?></h4>
                        <p>📅 <strong>Date:</strong> <?php echo date('d M Y', strtotime($event['Date'])); ?></p>
                        <p><?php echo htmlspecialchars($event['Description']); ?></p>
                        <p><strong>Location:</strong> <?php echo htmlspecialchars($event['Location']); ?></p>
                    </div>
                </div>
            </a>
        <?php 
            endwhile;
        } else {
            echo "<p class='text-center'>No upcoming events.</p>";
        }
        ?>
    </div>
</section>
<?php include('footer.php'); ?>

  
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>