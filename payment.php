<?php
require_once('dbconnect.php');

// Hardcode student ID for now
$student_id = 10;

// Fetch pending fees for this student
$sql = "SELECT * FROM fees_info WHERE Student_ID=? AND Status='Pending'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$fees = $result->fetch_all(MYSQLI_ASSOC);

// Pick the first pending fee for this example (or you can later add a select)
$fee = count($fees) > 0 ? $fees[0] : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Parent Payment Gateway</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{ background:pink; }
.payment-card{ max-width:500px; margin:auto; border-radius:15px; }
.card-icons i{ font-size:32px; margin-right:10px; }
</style>
</head>

<body>
<div class="container my-5">
  <div class="card payment-card shadow">
    <div class="card-header text-center bg-success text-white">
      <h4>Secure Payment</h4>
    </div>

    <div class="card-body">

      <?php if($fee): ?>
      <!-- Payment Summary -->
      <div class="mb-4 text-center">
        <h6>Student: <?= $student_id ?></h6>
        <h6>Month: <?= $fee['Month'] ?></h6>
        <h5 class="text-center">Amount: <?= $fee['Amount'] ?> LKR</h5>
      </div>

      <!-- Card Icons -->
      <div class="card-icons text-center mb-3">
        <i class="bi bi-credit-card text-primary"></i>
        <i class="bi bi-credit-card-2-front text-danger"></i>
        <i class="bi bi-credit-card-fill text-warning"></i>
      </div>

      <!-- Payment Form -->
      <form action="processpayment.php" method="POST">
        <div class="mb-3">
          <label class="form-label">Payment Method</label>
          <select class="form-select" name="payment_method" required>
            <option value="">Select</option>
            <option>Credit Card</option>
            <option>Debit Card</option>
            <option>Visa</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Card Holder Name</label>
          <input type="text" class="form-control" name="card_name" placeholder="Name on card" required>

        </div>

        <div class="mb-3">
          <label class="form-label">Card Number</label>
          <input type="text" class="form-control" name="card_number" placeholder="XXXX XXXX XXXX XXXX" maxlength="19" required>

        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Expiry Date</label>
            <input type="month" class="form-control" name="expiry" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">CVV</label>
            <input type="password" class="form-control" name="cvv" placeholder="***" maxlength="3" required>
          </div>
        </div>

        <!-- Hidden inputs to send to processpayment.php -->
        <input type="hidden" name="fee_id" value="<?= $fee['Fee_ID'] ?>">
        <input type="hidden" name="amount" value="<?= $fee['Amount'] ?>">

        <button class="btn btn-success w-100" type="submit">
          Pay Now
        </button>
      </form>

      <?php else: ?>
        <div class="alert alert-info text-center">
          No pending fees for this student.
        </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>