<?php
require_once('dbconnect.php');

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fee_id = $_POST['fee_id'];
    $amount = $_POST['amount'];
    $method = $_POST['payment_method'];
    $date = date("Y-m-d");

    // Update fee status to Paid
    $sql = "UPDATE fees_info 
            SET Status='Paid', Payment_Method=?, Payment_Date=? 
            WHERE Fee_ID=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $method, $date, $fee_id);

    if($stmt->execute()){
        echo "<script>
        alert('Payment Successful!');
        window.location='adminfee.php';
        </script>";
    } else {
        echo "Payment Failed";
    }

}
?>