<?php
include "dbconnect.php";

// Fetch students
$students = $conn->query("SELECT Student_ID, First_Name, Last_Name FROM student_details ORDER BY First_Name, Last_Name")->fetch_all(MYSQLI_ASSOC);

// Handle attendance save/update
if(isset($_POST['save'])) {
    $date = $_POST['attendance_date'];
    foreach($_POST['status'] as $student_id => $status) {
        // Check if record exists
        $stmt = $conn->prepare("SELECT * FROM attendance_info WHERE Student_ID=? AND Attendance_Date=?");
        $stmt->bind_param("is", $student_id, $date);
        $stmt->execute();
        $res = $stmt->get_result();

        if($res->num_rows > 0){
            // Update
            $stmt = $conn->prepare("UPDATE attendance_info SET Status=? WHERE Student_ID=? AND Attendance_Date=?");
            $stmt->bind_param("sis", $status, $student_id, $date);
            $stmt->execute();
        } else {
            // Insert
            $stmt = $conn->prepare("INSERT INTO attendance_info (Student_ID, Attendance_Date, Status) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $student_id, $date, $status);
            $stmt->execute();
        }
    }
    $success = "Attendance saved successfully!";
}

// Selected date (default today)
$selectedDate = $_POST['attendance_date'] ?? date('Y-m-d');

// Get existing attendance for the date
$attendanceRecords = [];
$stmt = $conn->prepare("SELECT Student_ID, Status FROM attendance_info WHERE Attendance_Date=?");
$stmt->bind_param("s", $selectedDate);
$stmt->execute();
$result = $stmt->get_result();
while($row = $result->fetch_assoc()){
    $attendanceRecords[$row['Student_ID']] = $row['Status'];
}

// Function to calculate attendance percentage
function getAttendancePercentage($conn, $student_id){
    $stmt = $conn->prepare("SELECT COUNT(*) as total, SUM(CASE WHEN Status='Present' THEN 1 ELSE 0 END) as present_count FROM attendance_info WHERE Student_ID=?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res['total'] == 0) return 0;
    return round(($res['present_count'] / $res['total']) * 100);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Attendance | Teacher</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body{ font-family:'Poppins',sans-serif; background: linear-gradient(135deg,#ffe6f0,#fbc2eb,#fad0c4); min-height:100vh; }
.page-header{ background: linear-gradient(135deg,#e84393,#fd79a8); color:white; padding:20px 30px; border-radius:20px; box-shadow:0 15px 40px rgba(0,0,0,0.15); margin-bottom:30px; }
.main-card{ border:none; border-radius:25px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); box-shadow:0 25px 60px rgba(0,0,0,0.1); padding:30px; animation: fadeIn 0.6s ease-in-out; }
.date-card{ background:#fff0f6; border-radius:15px; padding:20px; box-shadow:0 5px 20px rgba(0,0,0,0.05); }
.table{ border-radius:15px; overflow:hidden; }
.table thead{ background:linear-gradient(135deg,#ff9a9e,#fecfef); color:#333; font-weight:600; }
.table tbody tr{ transition:0.3s; }
.table tbody tr:hover{ background:#fff5fa; transform:scale(1.01); }
.percent-badge{ background:#e84393 !important; font-weight:500; padding:6px 10px; border-radius:50px; }
.btn-save{ background:linear-gradient(135deg,#e84393,#d63384); color:white; border:none; border-radius:50px; padding:10px 25px; font-weight:600; transition:0.3s; }
.btn-save:hover{ transform:scale(1.05); box-shadow:0 10px 25px rgba(232,67,147,0.4); }
input[type="radio"]{ transform:scale(1.2); accent-color:#e84393; }
@keyframes fadeIn{ from{opacity:0; transform:translateY(20px);} to{opacity:1; transform:translateY(0);} }
</style>
</head>

<body>

<div class="container my-5">

  <div class="page-header d-flex justify-content-center align-items-center">
    <h3>Student Attendance</h3>
  </div>

  <div class="main-card">

    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

    <form method="post">

      <div class="row mb-4">
        <div class="col-md-4">
          <div class="date-card">
            <label class="form-label fw-semibold">Select Date</label>
            <input type="date" name="attendance_date" class="form-control shadow-sm" value="<?= $selectedDate ?>" onchange="this.form.submit()">
          </div>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-bordered text-center align-middle shadow-sm">
          <thead>
            <tr>
              <th>#</th>
              <th class="text-start ps-3">Student Name</th>
              <th>Present</th>
              <th>Absent</th>
              <th>Late</th>
              <th>Attendance %</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($students as $i => $s): 
                $status = $attendanceRecords[$s['Student_ID']] ?? "Present";
                $percent = getAttendancePercentage($conn, $s['Student_ID']);
            ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td class="text-start ps-3 fw-medium"><?= $s['First_Name']." ".$s['Last_Name'] ?></td>
              <td><input type="radio" name="status[<?= $s['Student_ID'] ?>]" value="Present" <?= $status=="Present"?"checked":"" ?>></td>
              <td><input type="radio" name="status[<?= $s['Student_ID'] ?>]" value="Absent" <?= $status=="Absent"?"checked":"" ?>></td>
              <td><input type="radio" name="status[<?= $s['Student_ID'] ?>]" value="Late" <?= $status=="Late"?"checked":"" ?>></td>
              <td><span class="badge percent-badge"><?= $percent ?>%</span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="text-end mt-4">
        <button class="btn btn-save" type="submit" name="save">Save Attendance</button>
      </div>

    </form>

  </div>

</div>

</body>
</html>