<?php
require_once('dbconnect.php');

/* FETCH STUDENTS */
$students = $conn->query("SELECT Student_ID, First_Name, Last_Name FROM student_details");

/* FETCH TEACHERS */
$teachers = $conn->query("SELECT Teacher_ID, Teacher_Name FROM teacher_details");

/* SAVE REPORT */
if(isset($_POST['saveReport'])){

$student = $_POST['student'];
$teacher = $_POST['teacher'];
$date = $_POST['date'];

$writing = $_POST['writing'];
$reading = $_POST['reading'];
$speaking = $_POST['speaking'];
$counting = $_POST['counting'];

$remark = $_POST['remark'];

$stmt = $conn->prepare("INSERT INTO progresses_report
(Teacher_ID, Student_ID, Report_Date, Writing, Reading, Speaking, Counting, Remark)
VALUES (?,?,?,?,?,?,?,?)");

$stmt->bind_param("iissssss",$teacher,$student,$date,$writing,$reading,$speaking,$counting,$remark);

$stmt->execute();

echo "<script>alert('Report Saved Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Progress Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    font-family:'Nunito', sans-serif;
    background:#ffc0cb; 
}
</style>
<div class="container mt-4">
<h1 class="text-center mb-4 text-white">Student Progress Report</h1>

<div class="card p-4">
    
<form method="POST">

<div class="row mb-3">

<div class="col-md-6">

<h3><label><b>Student</b></label></h3>

<select name="student" class="form-control" required>

<option value=""><b>Select Student</b></option>

<?php
while($row = $students->fetch_assoc()){
echo "<option value='".$row['Student_ID']."'>".$row['First_Name']." ".$row['Last_Name']."</option>";
}
?>

</select>

</div>

<div class="col-md-6">

<h3><label><b>Teacher</b></label></h3>

<select name="teacher" class="form-control" required>

<option value="">Select Teacher</option>

<?php
while($row = $teachers->fetch_assoc()){
echo "<option value='".$row['Teacher_ID']."'>".$row['Teacher_Name']."</option>";
}
?>

</select>

</div>

</div>

<div class="mb-3">

<h3><b><label>Report Date</label></b></h3>

<input type="date" name="date" class="form-control" required>

</div>

<!-- Learning Assessment -->

<h3 class="mt-4"><b>Learning Assessment</b></h3>

<table class="table table-bordered text-center">

<tr>
<th><b>Learning Area<b></th>
<th><b>Grade<b></th>
</tr>

<tr>
<td><b>Writing</b></td>
<td>
<select name="writing" class="form-control">
<option></option>
<option>A+</option>
<option>A</option>
<option>B</option>
<option>C</option>
<option>D</option>
<option>F</option>
</select>
</td>
</tr>

<tr>
<td><b>Reading</b></td>
<td>
<select name="reading" class="form-control">
<option></option>
<option>A+</option>
<option>A</option>
<option>B</option>
<option>C</option>
<option>D</option>
<option>F</option>
</select>
</td>
</tr>

<tr>
<td><b>Speaking</b></td>
<td>
<select name="speaking" class="form-control">
<option></option>
<option>A+</option>
<option>A</option>
<option>B</option>
<option>C</option>
<option>D</option>
<option>F</option>
</select>
</td>
</tr>

<tr>
<td><b>Counting</td></b>
<td>
<select name="counting" class="form-control">
<option></option>
<option>A+</option>
<option>A</option>
<option>B</option>
<option>C</option>
<option>D</option>
<option>F</option>
</select>
</td>
</tr>
</div>
</div>

</table>

<div class="mb-3">

<h3><label>Teacher Remark</label><h3>

<textarea name="remark" class="form-control" rows="3"></textarea>

</div>

<button type="submit" name="saveReport" class="btn btn-success">
<b>Save Report</b>
</button>

</form>

</div>

</div>

</body>
</html>