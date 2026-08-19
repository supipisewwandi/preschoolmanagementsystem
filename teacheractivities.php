<?php
require_once('dbconnect.php'); // Your DB connection file

// Handle form submission
if(isset($_POST['addActivity'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $activityDate = $_POST['activityDate'];
    $createdBy = $_POST['createdBy'];

    $stmt = $conn->prepare("INSERT INTO teacher_activities (Title, Description, Activity_Date, Created_By) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $description, $activityDate, $createdBy);
    $stmt->execute();
    $stmt->close();

    header("Location: ".$_SERVER['PHP_SELF']); // refresh to show new activity
    exit;
}

// Fetch activities from DB
$activities = [];
$result = $conn->query("SELECT * FROM teacher_activities ORDER BY Activity_Date ASC");
if($result){
    while($row = $result->fetch_assoc()){
        $activities[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Activity Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #ffe6f0; font-family: 'Segoe UI', sans-serif; }
.btn { transition: all 0.3s ease; }
.btn:hover { transform: translateY(-2px); box-shadow: 0 6px 12px rgba(0,0,0,0.15); }
</style>
</head>
<body>

<div class="container mt-5">

<div class="card shadow-lg border-0 rounded-4">
  <div class="card-header text-white fw-bold fs-5" style="background:linear-gradient(135deg,#ff7eb3,#ff65a3);">
    <h4 class="text-center">Student Activities</h4>
  </div>

  <div class="card-body p-4">
    <form method="POST" id="activityForm">
      <div class="mb-3">
        <label class="form-label fw-semibold">Title</label>
        <input type="text" name="title" class="form-control rounded-pill" placeholder="Enter activity title" required>
      </div>
      <div class="mb-3">
        <label class="form-label fw-semibold">Description</label>
        <textarea name="description" class="form-control rounded-4" rows="3" placeholder="Enter activity description" required></textarea>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Activity Date</label>
        <input type="date" name="activityDate" class="form-control rounded-pill" required>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Created By</label>
        <input type="text" name="createdBy" class="form-control rounded-pill" value="Teacher" readonly>
      </div>
      <div class="d-flex justify-content-end gap-3">
        <button type="reset" class="btn btn-outline-secondary rounded-pill px-4">Clear</button>
        <button type="submit" name="addActivity" class="btn btn-success rounded-pill px-4">Add Activity</button>
      </div>
    </form>
  </div>
</div>

<div class="card mt-4 shadow border-0 rounded-4">
  <div class="card-header bg-warning text-white fw-bold">Activity List</div>
  <div class="card-body">
    <ul class="list-group">
      <?php foreach($activities as $act): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center rounded-3 mb-2">
        <span>
          <strong>ID <?= $act['Activity_ID'] ?> - <?= htmlspecialchars($act['Title']) ?>:</strong>
          <?= nl2br(htmlspecialchars($act['Description'])) ?><br>
          <small class="text-muted">Date: <?= $act['Activity_Date'] ?> | Created By: <?= htmlspecialchars($act['Created_By']) ?></small>
        </span>
      </li>
      <?php endforeach; ?>
      <?php if(empty($activities)) echo "<li class='list-group-item'>No activities yet.</li>"; ?>
    </ul>
  </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>