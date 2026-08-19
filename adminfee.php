<?php
include "dbconnect.php";

// ===== Save Fee Structure =====
if(isset($_POST['save_fee'])){
    $fee_name = $_POST['FeeName'];
    $amount = $_POST['Fee'];
    $extra = $_POST['extraCharges'];
    $total = $amount + $extra;
    $student_id = 10; // example student
    $month = date('F'); // current month

    $stmt = $conn->prepare("INSERT INTO fees_info (Student_ID, Amount, Month, Status, Payment_Date) VALUES (?, ?, ?, 'Pending', NULL)");
    $stmt->bind_param("ids", $student_id, $total, $month);
    $stmt->execute();
    $stmt->close();
}

// ===== Generate Invoice =====
if(isset($_POST['generate_invoice'])){
    $student_id = 10; // example student
    $month = $_POST['invoiceMonth'];

    // Fetch pending fees for the month
    $stmt = $conn->prepare("SELECT * FROM fees_info WHERE Student_ID=? AND Month=? AND Status='Pending'");
    $stmt->bind_param("is", $student_id, $month);
    $stmt->execute();
    $result = $stmt->get_result();

    $total_amount = 0;
    $fee_ids = [];
    while($row = $result->fetch_assoc()){
        $total_amount += $row['Amount'];
        $fee_ids[] = $row['Fee_ID'];
    }
    $stmt->close();

    if($total_amount > 0){
        $invoice_no = "INV" . rand(1000,9999);

        // Optionally, you can insert a receipt row here (unpaid)
        foreach($fee_ids as $fee_id){
            $stmt = $conn->prepare("INSERT INTO receipt_info (Fee_ID, Student_ID, Amount, Payment_Method, Issued_by, Date_Issued)
                                    VALUES (?, ?, ?, '', 'Admin', NULL)");
            $stmt->bind_param("iid", $fee_id, $student_id, $total_amount);
            $stmt->execute();
            $stmt->close();
        }

        $message_invoice = "Invoice $invoice_no generated. Total: $total_amount LKR";
    } else {
        $message_invoice = "No pending fees for this month.";
    }
}

// ===== Record Payment =====
if(isset($_POST['record_payment'])){
    $fee_id = $_POST['paymentInvoiceNo'];
    $amount_paid = $_POST['amountPaid'];
    $payment_method = $_POST['paymentMethod'];
    $payment_date = $_POST['paymentDate'];
    $student_id = 10;

    // Update fee status
    $stmt = $conn->prepare("UPDATE fees_info SET Status='Paid', Payment_Date=? WHERE Fee_ID=?");
    $stmt->bind_param("si", $payment_date, $fee_id);
    $stmt->execute();
    $stmt->close();

    // Insert receipt
    $stmt = $conn->prepare("INSERT INTO receipt_info (Fee_ID, Student_ID, Amount, Payment_Method, Issued_by, Date_Issued)
                            VALUES (?, ?, ?, ?, 'Admin', ?)");
    $stmt->bind_param("iids", $fee_id, $student_id, $amount_paid, $payment_method, $payment_date);
    $stmt->execute();
    $stmt->close();

    $message_payment = "Payment recorded successfully for Invoice $fee_id.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fee & Payment Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body style="background-color:pink;">
<div class="container mt-4">
<h2 class="text-center">Fee Management</h2>

<!-- Set Fee Structure -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white"><h4>Set Fee Structure </h4></div>
    <div class="card-body">
      <?php if(isset($message_fee)) echo "<div class='alert alert-success'>$message_fee</div>"; ?>
      <form method="POST">
        <div class="row g-4">
          <div class="col-md-4">
            <label class="form-label">Fee Name</label>
            <input type="text" class="form-control" name="FeeName" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Fee</label>
            <input type="number" class="form-control" name="Fee" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Extra Charges</label>
            <input type="number" class="form-control" name="extraCharges">
          </div>
        </div>
        <button type="submit" name="save_fee" class="btn btn-success mt-3">Save Fee</button>
      </form>
    </div>
</div>

<!-- Generate Invoice -->
<div class="card mb-4">
    <div class="card-header bg-success text-white"><h4>Generate Invoice </h4></div>
    <div class="card-body">
      <?php if(isset($message_invoice)) echo "<div class='alert alert-info'>$message_invoice</div>"; ?>
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Month</label>
            <input type="month" class="form-control" name="invoiceMonth" required>
          </div>
        </div>
        <button type="submit" name="generate_invoice" class="btn btn-primary mt-3">Generate Invoice</button>
      </form>
    </div>
</div>

<!-- Record Payment -->
<div class="card mb-4">
    <div class="card-header bg-warning"><h4>Record Payment</h4></div>
    <div class="card-body">
      <?php if(isset($message_payment)) echo "<div class='alert alert-success'>$message_payment</div>"; ?>
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Invoice No (Fee ID)</label>
            <input type="number" class="form-control" name="paymentInvoiceNo" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Amount Paid</label>
            <input type="number" class="form-control" name="amountPaid" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Payment Method</label>
            <select class="form-select" name="paymentMethod" required>
              <option value="">Select</option>
              <option>Cash</option>
              <option>Card</option>
              <option>Online</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Date</label>
            <input type="date" class="form-control" name="paymentDate" required>
          </div>
        </div>
        <button type="submit" name="record_payment" class="btn btn-success mt-3">Save Payment</button>
      </form>
    </div>
</div>

<!-- Payment Reports -->
<div class="card">
    <div class="card-header bg-info text-white"><i class="bi bi-bar-chart"></i> Payment Reports</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-hover">
        <thead class="table-light">
          <tr>
            <th>Invoice No (Fee ID)</th>
            <th>Student</th>
            <th>Month</th>
            <th>Amount</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = $conn->query("SELECT * FROM fees_info WHERE Student_ID=10 ORDER BY Fee_ID ASC");
          while($row = $result->fetch_assoc()){
              echo "<tr>
                      <td>{$row['Fee_ID']}</td>
                      <td>Student {$row['Student_ID']}</td>
                      <td>{$row['Month']}</td>
                      <td>{$row['Amount']}</td>
                      <td><span class='badge ".($row['Status']=='Paid'?'bg-success':'bg-danger')."'>".$row['Status']."</span></td>
                    </tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
</div>

</div>
</body>
</html>