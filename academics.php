<?php
require_once('dbconnect.php'); // Database connection

// Fetch teacher activities from database
$activities = [];
$result = $conn->query("SELECT Activity_ID, Title, Description, Activity_Date, Created_By FROM teacher_activities ORDER BY Activity_Date ASC");

if ($result) {
    while ($row = $result->fetch_assoc()) {        $activities[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Homework</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background-color:pink;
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

<!-- PAGE TITLE -->
<div class="text-center mb-4">
  <h2 class="fw-bold text-primary">
    Upload your activities
  </h2>

</div>

<!-- ACTIVITIES LIST -->
<div class="card shadow border-0">
  <div class="card-header bg-primary text-white fw-bold">
    Activities List
  </div>

  <div class="card-body">
    <ul class="list-group" id="teacherActivityList">
      <?php foreach ($activities as $index => $act): ?>
      <li class="list-group-item rounded-3 mb-3">
        <div class="mb-2">
          <strong><?= htmlspecialchars($act['Title']) ?></strong><br>
          <?= nl2br(htmlspecialchars($act['Description'])) ?><br>
          <small class="text-muted">Date: <?= htmlspecialchars($act['Activity_Date']) ?> | Created By: <?= htmlspecialchars($act['Created_By']) ?></small>
        </div>

        <!-- Upload section -->
        <div class="d-flex flex-column flex-md-row gap-2 align-items-md-center">
          <input type="file" class="form-control" id="file<?= $index ?>">
          <button class="btn btn-success rounded-pill px-4" onclick="uploadWork(<?= $index ?>)">
            <i class="bi bi-upload"></i> Upload
          </button>
        </div>

        <div class="mt-2 text-success d-none" id="status<?= $index ?>">
          <i class="bi bi-check-circle-fill"></i> Homework uploaded successfully
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

</div>

<!-- JavaScript -->
<script>
function uploadWork(index) {
  const fileInput = document.getElementById("file" + index);
  const status = document.getElementById("status" + index);

  if (fileInput.files.length === 0) {
    alert("Please select a file before uploading.");
    return;
  }

  status.classList.remove("d-none");
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>