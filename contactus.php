<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>
       body {
    background-color:pink; 
    font-family: 'Nunito', sans-serif; 
}

        .contact-container {
            max-width: 1100px;
            margin-top: 60px;
            margin-bottom: 60px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        .design-column {
            padding: 0;
            background: #eee;
        }

        .contact-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .info-column {
            padding: 50px;
        }

        .contact-heading {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 40px;
            color: #333;
        }

        .contact-heading span {
            color: #333;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .contact-icon {
            font-size: 1.8rem;
            width: 50px;
            height: 50px;
            background: #ffe8e6;
            color: #e73cc2;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(231, 76, 60, 0.2);
        }

        .contact-text {
            margin-left: 18px;
        }

        .contact-label {
            font-weight: 700;
            color: #444;
            margin-bottom: 3px;
            font-size: 1.05rem;
        }

        .contact-value {
            color: #777;
            font-size: 0.95rem;
        }

        @media (max-width: 767.98px) {
            .design-column {
                height: 280px;
            }
            .info-column {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
<div class="container contact-container">
    <div class="row g-0">

        <div class="col-md-6 design-column d-none d-md-block">
            <img src="images/pre11.jpg" alt="Working person" class="contact-image">
        </div>

        <div class="col-12 col-md-6 info-column">

            <h1 class="contact-heading"><span>Contact</span> Us</h1>

            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-home"></i></div>
                <div class="contact-text">
                    <p class="contact-label">Address</p>
                    <p class="contact-value">Hakmana,Matara</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-phone"></i></div>
                <div class="contact-text">
                    <p class="contact-label">Contact Number</p>
                    <p class="contact-value">0713456789</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                <div class="contact-text">
                    <p class="contact-label">Email Address</p>
                    <p class="contact-value">Co-OP preschool.com</p>
                </div>
            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include('footer.php'); ?>
</body>
</html>
           
   