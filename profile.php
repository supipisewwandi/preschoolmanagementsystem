<?php
require_once('dbconnect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body { background-color: pink; font-family: 'Segoe UI', Tahoma, sans-serif; padding-top: 30px;}
    .profile-card { border-radius: 20px; padding: 30px; background-color: #fff; box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
    .profile-img { width: 140px; height: 140px; border-radius: 50%; object-fit: cover; border: 4px solid #ff66a3; }
    .profile-name { font-size: 1.4rem; font-weight: 700; }
    .profile-role { font-size: 0.95rem; color: #777; }
    .profile-info p { margin-bottom: 8px; font-size: 0.95rem; }
    @media (max-width: 576px) { .profile-img { width: 120px; height: 120px; } }
  </style>
</head>
<body>
<?php include('header.php'); ?>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="profile-card text-center">
        <div class="text-center mb-4"> 
          <h2 class="fw-bold">User Profile</h2>
        </div>

        <!-- Profile Avatar -->
        <div class="position-relative d-inline-block mb-3 text-center">
          <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
               style="width:120px; height:120px; font-size:50px; color:white;">
            <i class="fas fa-user"></i> 
          </div>
        </div>

        <!-- Name -->
        <div class="profile-name" id="displayName">Kamal Silva</div>

        <!-- Info -->
        <div class="profile-info text-start px-3 mb-3">
          <p><b>Email:</b> <span id="displayEmail">Kamal@gmail.com</span></p>
          <p><b>Phone:</b> <span id="displayPhone">+123 456 7890</span></p>
          <p><b>Address:</b> <span id="displayAddress">123 Main Street, City, Country</span></p>
        </div>

      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include('footer.php'); ?>
</body>
</html>