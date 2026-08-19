<?php
require_once('dbconnect.php');

// Get receipt ID from URL
$receipt_id = $_GET['receipt_id'] ?? 0;
if(!$receipt_id){
    die("Invalid receipt ID.");
}

// Fetch receipt info
$stmt = $conn->prepare("
    SELECT r.Receipt_ID, r.Amount, r.Payment_Method, r.Date_Issued, f.Month, f.Student_ID
    FROM receipt_info r
    JOIN fees_info f ON r.Fee_ID = f.Fee_ID
    WHERE r.Receipt_ID = ?
");
$stmt->bind_param("i", $receipt_id);
$stmt->execute();
$result = $stmt->get_result();
$receipt = $result->fetch_assoc();

if(!$receipt){
    die("Receipt not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Successful</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{ background:#e9f7ef; }
.success-box{ max-width:600px; margin:auto; background:#fff; padding:40px; border-radius:15px; text-align:center; }
</style>
</head>
<body>
<div class="container my-5">
  <div class="success-box shadow">
    <i class="bi bi-check-circle-fill text-success" style="font-size:70px;"></i>
    <h2 class="text-success mt-3">Payment Successful</h2>
    <p>Your payment has been processed successfully.</p>

    <p><strong>Receipt ID:</strong> <?= $receipt['Receipt_ID'] ?></p>
    <p><strong>Student ID:</strong> <?= $receipt['Student_ID'] ?></p>
    <p><strong>Month:</strong> <?= $receipt['Month'] ?></p>
    <p><strong>Amount Paid:</strong> <?= $receipt['Amount'] ?> LKR</p>
    <p><strong>Payment Method:</strong> <?= $receipt['Payment_Method'] ?></p>
    <p><strong>Date:</strong> <?= $receipt['Date_Issued'] ?></p>

    <div class="mt-4">
      <a href="receipt.php?receipt_id=<?= $receipt['Receipt_ID'] ?>" class="btn btn-primary">View Full Receipt</a>
      <a href="parentdashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>