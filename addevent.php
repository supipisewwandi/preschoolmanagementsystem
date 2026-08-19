<?php
include "dbconnect.php";

// Folder to store uploaded images
$uploadDir = 'uploads/';
if(!is_dir($uploadDir)){
    mkdir($uploadDir, 0777, true);
}

// ADD EVENT 
if(isset($_POST['add'])){
    $title = $_POST['title'];
    $desc = $_POST['desc'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $location = $_POST['location'];
    $created_by = 1; // admin user ID

    $imgName = null;
    if(isset($_FILES['imgInput']) && $_FILES['imgInput']['size'] > 0){
        $imgName = time().'_'.basename($_FILES['imgInput']['name']);
        move_uploaded_file($_FILES['imgInput']['tmp_name'], $uploadDir.$imgName);
    }

    $stmt = $conn->prepare("INSERT INTO event_details (Title, Description, Date, Time, Location, Created_by, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssis", $title, $desc, $date, $time, $location, $created_by, $imgName);
    $stmt->execute();
    $stmt->close();
}

// DELETE EVENT 
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    // Delete image file if exists
    $res = $conn->query("SELECT image FROM event_details WHERE Event_ID=$id");
    if($res && $row = $res->fetch_assoc()){
        if($row['image'] && file_exists($uploadDir.$row['image'])){
            unlink($uploadDir.$row['image']);
        }
    }

    $conn->query("DELETE FROM event_details WHERE Event_ID=$id");
}

//EDIT EVENT
if(isset($_POST['edit'])){
    $id = intval($_POST['id']);
    $title = $_POST['title'];
    $desc = $_POST['desc'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $location = $_POST['location'];

    if(isset($_FILES['imgInput']) && $_FILES['imgInput']['size'] > 0){
        // Delete old image
        $res = $conn->query("SELECT image FROM event_details WHERE Event_ID=$id");
        if($res && $row = $res->fetch_assoc()){
            if($row['image'] && file_exists($uploadDir.$row['image'])){
                unlink($uploadDir.$row['image']);
            }
        }

        // Upload new image
        $imgName = time().'_'.basename($_FILES['imgInput']['name']);
        move_uploaded_file($_FILES['imgInput']['tmp_name'], $uploadDir.$imgName);

        $stmt = $conn->prepare("UPDATE event_details SET Title=?, Description=?, Date=?, Time=?, Location=?, image=? WHERE Event_ID=?");
        $stmt->bind_param("ssssssi", $title, $desc, $date, $time, $location, $imgName, $id);
    } else {
        $stmt = $conn->prepare("UPDATE event_details SET Title=?, Description=?, Date=?, Time=?, Location=? WHERE Event_ID=?");
        $stmt->bind_param("sssssi", $title, $desc, $date, $time, $location, $id);
    }

    $stmt->execute();
    $stmt->close();
}

// FETCH EVENTS 
$events = [];
$result = $conn->query("SELECT * FROM event_details ORDER BY Date DESC");
while($row = $result->fetch_assoc()){
    $events[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Event Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background:pink; font-family:sans-serif; }
.card, .event-card { border-radius:1rem; box-shadow:0 8px 25px rgba(0,0,0,0.1); transition:0.3s; }
.card:hover, .event-card:hover { transform:translateY(-5px); }
.btn-gradient { background:linear-gradient(90deg,#6a11cb,#2575fc); color:white; border:none; transition:.3s; }
.btn-gradient:hover { background:linear-gradient(90deg,#2575fc,#6a11cb); }
label { font-weight:600; }
.form-control:focus { box-shadow:none; border-color:#2575fc; }
.event-card { background:white; margin-bottom:20px; padding:20px; border-radius:20px; display:flex; gap:15px; align-items:center; }
.event-img { width:120px; height:80px; object-fit:cover; border-radius:10px; }
.admin-actions { margin-top:10px; }
</style>
</head>
<body>
<div class="container mt-5">

<!-- Add Event Form -->
<div class="card p-4 mb-5 mx-auto" style="max-width:700px;">
<h3 class="text-center mb-4 text-primary">Add New Event</h3>
<form method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <label class="form-label">Event Title</label>
    <input type="text" class="form-control form-control-lg" name="title" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Event Date</label>
    <input type="date" class="form-control form-control-lg" name="date" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Event Time</label>
    <input type="time" class="form-control form-control-lg" name="time">
  </div>
  <div class="mb-3">
    <label class="form-label">Location</label>
    <input type="text" class="form-control form-control-lg" name="location">
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea class="form-control" name="desc" rows="3"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Event Image</label>
    <input type="file" class="form-control" name="imgInput" accept="image/*">
  </div>
  <button type="submit" name="add" class="btn btn-gradient btn-lg w-100">
    <i class="bi bi-plus-circle me-2"></i> Add Event
  </button>
</form>
</div>

<! Display Events >
<h2 class="text-center mb-4 fw-bold">Upcoming Events</h2>
<div>
<?php foreach($events as $e): ?>
<div class="event-card">
    <?php if($e['image'] && file_exists($uploadDir.$e['image'])): ?>
        <img src="<?php echo $uploadDir.$e['image']; ?>" class="event-img">
    <?php else: ?>
        <img src="https://via.placeholder.com/120x80?text=No+Image" class="event-img">
    <?php endif; ?>
    <div style="flex:1;">
        <h5 class="text-primary"><?php echo htmlspecialchars($e['Title']); ?></h5>
        <p><strong>Date:</strong> <?php echo $e['Date']; ?> <?php echo $e['Time']; ?></p>
        <p><strong>Location:</strong> <?php echo htmlspecialchars($e['Location']); ?></p>
        <p><?php echo htmlspecialchars($e['Description']); ?></p>
        <div class="admin-actions">
            <button class="btn btn-sm btn-warning" onclick="editEvent(<?php echo $e['Event_ID']; ?>)">Edit</button>
            <a href="?delete=<?php echo $e['Event_ID']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this event?')">Delete</a>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>

<! Edit Event Modal >
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" enctype="multipart/form-data" class="modal-content" id="editForm">
      <div class="modal-header">
        <h5 class="modal-title">Edit Event</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="editId">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" class="form-control" name="title" id="editTitle" required>
        </div>
        <div class="mb-3">
            <label>Date</label>
            <input type="date" class="form-control" name="date" id="editDate" required>
        </div>
        <div class="mb-3">
            <label>Time</label>
            <input type="time" class="form-control" name="time" id="editTime">
        </div>
        <div class="mb-3">
            <label>Location</label>
            <input type="text" class="form-control" name="location" id="editLocation">
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea class="form-control" name="desc" id="editDesc" rows="3"> </textarea>
        </div>
        <div class="mb-3">
            <label>Change Image</label>
            <input type="file" class="form-control" name="imgInput">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="edit" class="btn btn-primary">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editEvent(id){
    const events = <?php echo json_encode($events); ?>;
    const event = events.find(e => e.Event_ID == id);
    if(!event) return;

    document.getElementById('editId').value = event.Event_ID;
    document.getElementById('editTitle').value = event.Title;
    document.getElementById('editDate').value = event.Date;
    document.getElementById('editTime').value = event.Time;
    document.getElementById('editLocation').value = event.Location;
    document.getElementById('editDesc').value = event.Description;

    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}
</script>
</body>
</html>