<?php
require_once('dbconnect.php');

// Get receipt ID from URL
$receipt_id = $_GET['receipt_id'] ?? 0;
if(!$receipt_id){
    die("Invalid receipt ID.");
}

// Fetch receipt info along with fee details
$stmt = $conn->prepare("
    SELECT r.Receipt_ID, r.Amount, r.Payment_Method, r.Date_Issued, r.Issued_by,
           f.Month, f.Student_ID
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
<title>Payment Receipt</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{ background:#f4f6f9; }
.receipt-box{
    max-width:600px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:12px;
}
</style>
</head>
<body>

<div class="container my-5">
  <div class="receipt-box shadow">
    <h3 class="text-center">Payment Receipt</h3>
    <hr>

    <p><strong>Receipt No:</strong> <?= $receipt['Receipt_ID'] ?></p>
    <p><strong>Student ID:</strong> <?= $receipt['Student_ID'] ?></p>
    <p><strong>Month:</strong> <?= $receipt['Month'] ?></p>

    <table class="table mt-3">
      <tr>
        <th>Description</th>
        <th>Amount (LKR)</th>
      </tr>
      <tr>
        <td>Monthly Fee</td>
        <td><?= $receipt['Amount'] ?></td>
      </tr>
      <tr class="table-success">
        <th>Total Paid</th>
        <th><?= $receipt['Amount'] ?></th>
      </tr>
    </table>

    <p><strong>Payment Method:</strong> <?= $receipt['Payment_Method'] ?></p>
    <p><strong>Payment Date:</strong> <?= $receipt['Date_Issued'] ?></p>
    <p><strong>Issued By:</strong> <?= $receipt['Issued_by'] ?></p>

    <div class="text-center mt-4">
      <button class="btn btn-primary" onclick="window.print()">Print Receipt</button>
      <a href="parentdashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>