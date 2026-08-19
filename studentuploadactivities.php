<?php
require_once('dbconnect.php'); // Database connection

/* HANDLE FILE UPLOAD */
if(isset($_POST['upload'])){

  $activity_id = $_POST['activity_id'];

  $file = $_FILES['file']['name'];
  $tmp = $_FILES['file']['tmp_name'];

  $folder = "uploads/";

  if(!is_dir($folder)){
      mkdir($folder,0777,true);
  }

  $filepath = $folder . time() . "_" . $file;

  if(move_uploaded_file($tmp,$filepath)){

      $stmt = $conn->prepare("INSERT INTO student_activity_uploads (Activity_ID, File_Name) VALUES (?,?)");
      $stmt->bind_param("is",$activity_id,$filepath);
      $stmt->execute();
      $stmt->close();
  }
}

/* FETCH TEACHER ACTIVITIES */
$activities = [];
$result = $conn->query("SELECT Activity_ID, Title, Description, Activity_Date, Created_By FROM teacher_activities ORDER BY Activity_Date ASC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $activities[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Homework</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background-color: pink;
  font-family: 'Segoe UI', sans-serif;
}

.card {
  border-radius: 18px;
}

.btn {
  transition: all 0.3s ease;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}
</style>
</head>

<body>

<div class="container mt-5">

<div class="text-center mb-4">
  <h2 class="fw-bold text-primary">
     Student Activities
  </h2>
  <p class="text-muted">View your teacher's activities and upload your work</p>
</div>

<div class="card shadow border-0">
  <div class="card-header bg-primary text-white fw-bold">
    <i class="bi bi-journal-text"></i> Activities List
  </div>

  <div class="card-body">
    <ul class="list-group">

<?php foreach ($activities as $act): ?>

<li class="list-group-item rounded-3 mb-3">

<div class="mb-2">
<strong><?= htmlspecialchars($act['Title']) ?></strong><br>
<?= nl2br(htmlspecialchars($act['Description'])) ?><br>
<small class="text-muted">
Date: <?= htmlspecialchars($act['Activity_Date']) ?> |
Created By: <?= htmlspecialchars($act['Created_By']) ?>
</small>
</div>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="activity_id" value="<?= $act['Activity_ID'] ?>">

<div class="d-flex flex-column flex-md-row gap-2 align-items-md-center">

<input type="file" name="file" class="form-control" required>

<button type="submit" name="upload" class="btn btn-success rounded-pill px-4">
<i class="bi bi-upload"></i> Upload
</button>

</div>

</form>

</li>

<?php endforeach; ?>

<?php if(empty($activities)) echo "<li class='list-group-item'>No activities available.</li>"; ?>

    </ul>
  </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>