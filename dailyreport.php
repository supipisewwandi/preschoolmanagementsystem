<?php
include "dbconnect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $class = $_POST['class'];
    $date = $_POST['date'];
    $present = $_POST['present'];
    $absent = $_POST['absent'];
    $activities = $_POST['activities'];
    $remarks = $_POST['remarks'];

    // Insert into database (meal_taken removed)
    $stmt = $conn->prepare("INSERT INTO daily_class_report (class, report_date, present, absent, activities, remarks) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiss", $class, $date, $present, $absent, $activities, $remarks);

    if ($stmt->execute()) {
        $message = "Report submitted successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Daily Class Report</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    margin-top: 20px;
    font-family: 'Poppins', sans-serif;
    background:pink;
}
main {
    display: flex;
    justify-content: center;
}
.report-container {
    background: #fff;
    width: 460px;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}
label { font-size: 14px; font-weight: 500; }
input, select, textarea {
    width: 100%;
    padding: 10px;
    margin: 6px 0 14px;
    border-radius: 8px;
    border: 1px solid #ccc;
}
textarea { height: 90px; resize: none; }
.row-flex { display: flex; gap: 10px; }
.row-flex > div { flex: 1; }
.radio-group { display: flex; gap: 20px; margin-bottom: 15px; }
.btn-submit { background: #8e44ad; color: #fff; }
.btn-submit:hover { background: #732d91; }
.footer-text {
    text-align: center;
    font-size: 12px;
    color: #777;
    margin-top: 15px;
}
.alert-success {
    text-align: center;
    margin-bottom: 15px;
}
</style>
</head>

<body>

<main>
<div class="report-container">

<h2 class="text-center mb-3">Daily Class Report</h2>

<?php if($message != ""): ?>
<div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<form method="post">

<div class="row-flex">
  <div>
    <h3><label>Class</label></h3>
    <select name="class" required>
      <option value="">Select</option>
      <option>Rose</option>
      <option>Lily</option>
      <option>Orchid</option>
      <option>Tulip</option>
    </select>
  </div>

  <div>
    <h3><label>Date</label></h3>
    <input type="date" name="date" required>
  </div>
</div>

<h3><label> Student Attendance</label></h3>
<div class="row-flex">
  <input type="number" name="present" placeholder="Present" min="0" required>
  <input type="number" name="absent" placeholder="Absent" min="0" required>
</div>

<h3><label>Activities</label></h3>
<textarea name="activities"></textarea>

<h3><label>Remarks</label></h3>
<textarea name="remarks"></textarea>

<div class="d-flex gap-2">
  <button type="submit" class="btn btn-submit w-100">Submit</button>
  <button type="reset" class="btn btn-secondary w-100">Clear</button>
</div>

</form>

</div>
</main>

</body>
</html>