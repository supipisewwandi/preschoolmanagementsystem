<?php
include "dbconnect.php";

// Handle date selection
$selected_date = isset($_POST['attendance_date']) ? $_POST['attendance_date'] : date('Y-m-d');

// Handle attendance save
if(isset($_POST['saveAttendance'])){
    $date = $_POST['attendance_date'];
    foreach($_POST['status'] as $teacher_id => $status){
        $check = $conn->query("SELECT * FROM teacher_attendance WHERE Teacher_ID=$teacher_id AND Attendance_Date='$date'");
        if($check->num_rows > 0){
            $conn->query("UPDATE teacher_attendance SET Status='$status' WHERE Teacher_ID=$teacher_id AND Attendance_Date='$date'");
        } else {
            $conn->query("INSERT INTO teacher_attendance (Teacher_ID, Attendance_Date, Status) VALUES ($teacher_id, '$date', '$status')");
        }
    }
    echo "<script>alert('Attendance saved successfully!'); window.location.href='teachersattendance.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Attendance</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
body{ font-family:'Poppins',sans-serif; background:linear-gradient(135deg,#ffe6f0,#fbc2eb,#fad0c4); min-height:100vh;}
.page-header{background: linear-gradient(135deg,#e84393,#fd79a8); color:white; padding:20px 30px; border-radius:20px; box-shadow:0 15px 40px rgba(0,0,0,0.15); margin-bottom:30px; text-align:center;}
.main-card{border:none; border-radius:25px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); box-shadow:0 25px 60px rgba(0,0,0,0.1); padding:30px; animation: fadeIn 0.6s ease-in-out;}
.table tbody tr{transition:0.3s;}
.table tbody tr:hover{background:#fff5fa; transform:scale(1.01);}
.btn-save{background:linear-gradient(135deg,#e84393,#d63384); color:white; border:none; border-radius:50px; padding:10px 25px; font-weight:600; transition:0.3s;}
.btn-save:hover{transform:scale(1.05); box-shadow:0 10px 25px rgba(232,67,147,0.4);}
input[type="radio"]{transform:scale(1.2); accent-color:#e84393;}
@keyframes fadeIn{from{opacity:0; transform:translateY(20px);} to{opacity:1; transform:translateY(0);}}
</style>
</head>

<body>
<div class="container my-5">
  <div class="page-header">
    <h3>Teacher Attendance</h3>
  </div>

  <div class="main-card">
    <!-- Date Selection -->
    <form method="POST" action="">
      <div class="row mb-3">
        <div class="col-md-4">
          <input type="date" name="attendance_date" class="form-control" value="<?php echo $selected_date; ?>" onchange="this.form.submit()">
        </div>
      </div>
    </form>

    <!-- Attendance Form -->
    <form method="POST" action="">
      <input type="hidden" name="attendance_date" value="<?php echo $selected_date; ?>">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Teacher Name</th>
            <th>Present</th>
            <th>Absent</th>
            <th>Attendance %</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $teachers = $conn->query("SELECT * FROM teacher_details");
          $count = 1;
          while($teacher = $teachers->fetch_assoc()){
              // Get today's attendance
              $att = $conn->query("SELECT Status FROM teacher_attendance WHERE Teacher_ID=".$teacher['Teacher_ID']." AND Attendance_Date='$selected_date'");
              $status = ($att->num_rows > 0) ? $att->fetch_assoc()['Status'] : '';

              // Calculate attendance percentage
              $total_days = $conn->query("SELECT COUNT(*) AS total FROM teacher_attendance WHERE Teacher_ID=".$teacher['Teacher_ID'])->fetch_assoc()['total'];
              $present_days = $conn->query("SELECT COUNT(*) AS present FROM teacher_attendance WHERE Teacher_ID=".$teacher['Teacher_ID']." AND Status='Present'")->fetch_assoc()['present'];
              $percentage = $total_days > 0 ? round(($present_days/$total_days)*100,2) : 0;

              echo "<tr>
                <td>".$count++."</td>
                <td>".$teacher['Teacher_Name']."</td>
                <td><input type='radio' name='status[".$teacher['Teacher_ID']."]' value='Present' ".($status=='Present'?'checked':'')."></td>
                <td><input type='radio' name='status[".$teacher['Teacher_ID']."]' value='Absent' ".($status=='Absent'?'checked':'')."></td>
                <td>".$percentage."%</td>
              </tr>";
          }
          ?>
        </tbody>
      </table>
      <div class="text-center">
        <button type="submit" name="saveAttendance" class="btn btn-save">Save Attendance</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>