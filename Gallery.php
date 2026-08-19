<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Precious Moments Gallery</title>
    
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
       body {
      padding-top: 120px;
      background: linear-gradient(135deg,#ffd6e0,#f3e8ff);
    }
     
        /* Style for the image cards to mimic the rounded corners and spacing */
        .gallery-card {
            border-radius: 10px;
            overflow: hidden;
            background-color: #f0f0f0; /* Light background for the card area */
            margin-bottom: 15px; /* Spacing between rows */
            text-align: center;
        }

        .gallery-image {
    width: 100%;
    height: 180px;        /* SAME HEIGHT FOR ALL IMAGES */
    object-fit: cover;   /* Crop nicely, no stretching */
    display: block;
}


        .card-caption {
            font-size: 0.9rem;
            padding: 5px 0 10px;
            color: #343a40;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <?php include('header.php'); ?>
<br>
            <h2 class="text-center mb-4" style="color: #dc3545; font-weight: bold;">Our Precious Moments</h2>
            
            <div class="row row-cols-2 row-cols-md-4 g-3">

                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre1.jpg" alt="Little Builders" class="gallery-image" >
                        <div class="card-caption">Story Time Adventures</div>
                    </div>
                </div>
                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre2.jpg" alt="Creative Artists" class="gallery-image">
                        <div class="card-caption">Story Time Adventures</div>
                    </div>
                </div>
                <div class="col">
                    <div class="gallery-card">
                        <img src="images/Pre3.jpg" alt="Creative Artists" class="gallery-image">
                        <div class="card-caption">Creative Artists</div>
                    </div>
                </div>
                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre4.jpg" alt="Creative Artists" class="gallery-image">
                        <div class="card-caption">Excercise</div>
                    </div>
                </div>

                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre5.jpg" alt="Little Builders" class="gallery-image"width="100" height="100">
                        <div class="card-caption">Story Time Adventures</div>
                    </div>
                </div>
                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre6.jpg" alt="Creative Artists" class="gallery-image"width="100" height="100">
                        <div class="card-caption">Creative Artists</div>
                    </div>
                </div>
                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre7.jpg" alt="Story Time Adventures" class="gallery-image">
                        <div class="card-caption">Story Time Adventures</div>
                    </div>
                </div>
                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre8.jpg" alt="Story Time Adventures" class="gallery-image">
                        <div class="card-caption">Story Time Adventures</div>
                    </div>
                </div>
                
                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre9.jpg" alt="Emotions R Us" class="gallery-image">
                        <div class="card-caption">Emotions R Us</div>
                    </div>
                </div>
                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre10.jpg" alt="I Spy Stars" class="gallery-image">
                        <div class="card-caption">I Spy Stars</div>
                    </div>
                </div>
                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre11.jpg" alt="Like Cases" class="gallery-image">
                        <div class="card-caption">Like Cases</div>
                    </div>
                </div>
                <div class="col">
                    <div class="gallery-card">
                        <img src="images/pre12.jpg" alt="Food Fun" class="gallery-image">
                        <div class="card-caption">Food Fun</div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include('footer.php'); ?>


</body>
</html>
