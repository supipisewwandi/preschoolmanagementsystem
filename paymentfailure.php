<?php
require_once('dbconnect.php'); // matches the actual filename
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Failed</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">


<style>
body{
    background:#fdecea;
}
.fail-box{
    max-width:500px;
    margin:auto;
    background:#fff;
    padding:40px;
    border-radius:15px;
    text-align:center;
}
</style>
</head>

<body>

<div class="container my-5">
  <div class="fail-box shadow">
    <i class="bi bi-x-circle-fill text-danger" style="font-size:70px;"></i>
    <h2 class="text-danger mt-3">Payment Failed</h2>
    <p>Sorry, your payment could not be processed.</p>

    <p>Please try again or use a different card.</p>

    <a href="payment.php" class="btn btn-danger mt-3">Try Again</a>
    <a href="parentdashboard.php" class="btn btn-outline-secondary mt-3">Cancel</a>
  </div>
</div>

</body>
</html>
