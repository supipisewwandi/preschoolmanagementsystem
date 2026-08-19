<?php
include "dbconnect.php";

// Handle form submission
if(isset($_POST['save_note'])){
    $class = $_POST['class_name'];
    $subject = $_POST['subject'];
    $date = $_POST['note_date'];
    $note = $_POST['note_text'];

    // Prepare and execute SQL insert
    $stmt = $conn->prepare("INSERT INTO class_notes (class_name, subject, note_date, note_text) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $class, $subject, $date, $note);

    if($stmt->execute()){
        $success_msg = "Note Saved Successfully!";
    } else {
        $error_msg = "Error saving note: " . $stmt->error;
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Class Note</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

</head>
<body>
<div class="topbar">
    <h2><i class="bi bi-journal-plus me-2"></i> Add Class Note</h2>
    <a href="teacherdashboard.php" class="btn btn-outline-dark btn-sm">
        <i class="bi bi-arrow-left"></i> Back
    </a>
</div>

<div class="container d-flex justify-content-center align-items-center" style="min-height:85vh;">
  <div class="note-container">
    <h4 class="text-center mb-4"> Create New Note</h4>

    <?php if(isset($success_msg)) echo "<div class='alert alert-success'>$success_msg</div>"; ?>
    <?php if(isset($error_msg)) echo "<div class='alert alert-danger'>$error_msg</div>"; ?>

    <form method="post">
      <label>Class</label>
      <select name="class_name" class="form-select mb-3" required>
        <option selected disabled>Select Class</option>
        <option>Rose</option>
        <option>Lily</option>
        <option>Orchid</option>
        <option>Tulip</option>
      </select>

      <label>Subject</label>
      <select name="subject" class="form-select mb-3" required>
        <option selected disabled>Select Subject</option>
        <option>Mathematics</option>
        <option>English</option>
        <option>Art & Craft</option>
        <option>Music</option>
        <option>Environmental Studies</option>
      </select>

      <label>Date</label>
      <input name="note_date" class="form-control mb-3" type="date" required>

      <label>Note Description</label>
      <textarea name="note_text" class="form-control mb-4" rows="4" placeholder="Write class note here..." required></textarea>

      <div class="d-flex gap-3">
        <button name="save_note" class="btn btn-primary w-100">Save</button>
        <button type="reset" class="btn btn-outline-secondary w-100">Clear</button>
      </div>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>