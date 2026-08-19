<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us</title>

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>

/* Background Gradient */
body{
    background: linear-gradient(135deg,#ffd6e0,#f3e8ff);
    font-family: 'Nunito', sans-serif;
      
}

/* Section spacing */
.section-space{
    padding: 80px 0;
}

/* Title Styling */
h1{
    font-weight:800;
    font-size:3rem;
    color:#4a3cc2;
}

.section-subtitle{
    font-size:1.3rem;
    font-weight:700;
    color:#b32e89;
}

/* Decorative divider */
.divider{
    height:5px;
    width:80px;
    background:linear-gradient(to right,#5b4bdb,#ff4fa3);
    margin:20px 0;
    border-radius:5px;
}

/* Hero Image */
.hero-img{
    width:100%;
    max-height:420px;
    border-radius:30px;
    object-fit:cover;
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
    transition:0.4s;
}
.hero-img:hover{
    transform:scale(1.02);
}

/* Vision & Mission Cards */
.vm-card{
    background:linear-gradient(145deg,#ffffff,#f8f9ff);
    padding:40px;
    border-radius:30px;
    box-shadow:0 15px 30px rgba(0,0,0,0.12);
    height:100%;
    transition:0.4s;
}
.vm-card:hover{
    transform:translateY(-10px);
}

.vm-title{
    font-weight:800;
    color:var(--secondary-color);
    margin-bottom:15px;
}

.vm-text{
    font-size:1.1rem;
    color:#444;
    line-height:1.8;
}

/* Description Box */
.description-box{
    background:white;
    padding:50px;
    border-radius:30px;
    box-shadow:0 15px 35px rgba(0,0,0,0.1);
    font-size:1.1rem;
    line-height:1.8;
}

/* Feature Section */
.feature-icon-circle{
    width:100px;
    height:100px;
    border-radius:50%;
    background:linear-gradient(135deg,#5b4bdb,#ff4fa3);
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:2.2rem;
    color:white;
    margin:auto;
    box-shadow:0 15px 25px rgba(0,0,0,0.15);
    transition:0.4s;
}
.feature-icon-circle:hover{
    transform:scale(1.1);
}

.feature-title{
    font-weight:700;
    margin-top:15px;
    font-size:1.1rem;
}

/* Footer spacing */
footer{
    margin-top:80px;
}
</style>
</head>

<body>
<?php include('header.php'); ?>
<div class="container my-5"> 
    <!-- TITLE -->
    <div class="row align-items-center mb-5">
        <div class="col-md-4">
            <h1>About Us</h1>
            <div class="divider"></div>
        </div>
        <div class="col-md-8 text-md-end">
            <p class="section-subtitle">
                Nurturing Minds. Inspiring Smiles. Keeping Families Connected.
            </p>
        </div>
    </div>

    <!-- HERO IMAGE -->
    <img src="images/pre11.jpg" class="hero-img mb-5">

    <!-- VISION & MISSION -->
    <div class="row g-4 mb-5">

        <div class="col-md-6">
            <div class="vm-card">
                <h2 class="vm-title">Vision</h2>
                <p class="vm-text">
                    Our vision is to connect families and preschools
                    through a smart, caring, and child-centered digital platform.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="vm-card">
                <h2 class="vm-title">Mission</h2>
                <p class="vm-text">
                    To simplify preschool management and enhance communication,
                    helping every child learn, grow, and shine.
                </p>
            </div>
        </div>

    </div>

    <!-- DESCRIPTION -->
    <div class="description-box mb-5">
        <p style="text-align: justify;">
        Co-Op Preschool is a new learning environment dedicated to supporting holistic early development
        through a highly strategic integration of advanced approaches.
        Co-Op Preschool strives to provide a safe, engaging, and highly efficient environment
        where the well-being of students is considered its most important element.
        Lessons are designed to be fun and personalized, catering to each child's pace,
        which helps them absorb the lessons effectively.
        Administrative tasks such as enrollment, fee payment follow-ups,
        and event notifications are greatly simplified for timely communication
        between teachers and parents.
        With this integration and child-friendly innovations,
        Co-Op Preschool offers a progressive and modern educational experience.
        </p>
    </div>

    <!-- FEATURES -->
    <div class="row justify-content-center mt-5">
        <div class="col-lg-8">
            <div class="row text-center">

                <div class="col-md-4 mb-4">
                    <div class="feature-icon-circle">
                        <i class="bi bi-stopwatch"></i>
                    </div>
                    <p class="feature-title">Easy Attendance</p>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="feature-icon-circle">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <p class="feature-title">Quick Messages</p>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="feature-icon-circle">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <p class="feature-title">Growth Tracking</p>
                </div>

            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include('footer.php'); ?>

</body>
</html>