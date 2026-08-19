<?php
require_once('dbconnect.php');

// Hardcode Student_ID = 10
$student_id = 10;

// Get POST data from payment.php
$fee_id = $_POST['fee_id'] ?? 0;
$amount = $_POST['amount'] ?? 0;
$payment_method = $_POST['payment_method'] ?? '';

// Simple validation
if(!$fee_id || !$amount || !$payment_method){
    die("Invalid payment data.");
}

// Simulate payment success (later you can integrate real gateway)
$payment_success = true; // change to false to test failure

if($payment_success){
    // 1️⃣ Update fees_info to Paid
    $stmt = $conn->prepare("UPDATE fees_info SET Status='Paid', Payment_Date=NOW() WHERE Fee_ID=?");
    $stmt->bind_param("i", $fee_id);
    $stmt->execute();

    // 2️⃣ Insert new receipt into receipt_info
    $stmt = $conn->prepare("INSERT INTO receipt_info (Fee_ID, Student_ID, Amount, Payment_Method, Issued_by, Status, Date_Issued)
                            VALUES (?, ?, ?, ?, 'Admin', 'Success', NOW())");
    $stmt->bind_param("iids", $fee_id, $student_id, $amount, $payment_method);
    $stmt->execute();

    // Get the inserted receipt ID
    $receipt_id = $conn->insert_id;

    // 3️⃣ Redirect to paymentsuccess.php
    header("Location: paymentsuccess.php?receipt_id=".$receipt_id);
    exit;

} else {
    // Insert failed receipt
    $stmt = $conn->prepare("INSERT INTO receipt_info (Fee_ID, Student_ID, Amount, Payment_Method, Issued_by, Status, Date_Issued)
                            VALUES (?, ?, ?, ?, 'Admin', 'Failed', NOW())");
    $stmt->bind_param("iids", $fee_id, $student_id, $amount, $payment_method);
    $stmt->execute();

    // Redirect to paymentfailure.php
    header("Location: paymentfailure.php");
    exit;
}