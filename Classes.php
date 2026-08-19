<?php
include "dbconnect.php";

/* ADD CLASS */
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $teacher = $_POST['teacher'];
    $capacity = $_POST['capacity'];

    $conn->query("INSERT INTO classes_details
        (Class_Name, Teacher_ID, Capacity)
        VALUES ('$name', '$teacher', '$capacity')");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* UPDATE CLASS */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $teacher = $_POST['teacher'];
    $capacity = $_POST['capacity'];

    $conn->query("UPDATE classes_details SET
        Class_Name='$name',
        Teacher_ID='$teacher',
        Students='$capacity'
        WHERE Class_ID=$id");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM classes_details WHERE Class_ID=$id");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* SEARCH */
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT classes_details.*, teacher_details.Teacher_Name
            FROM classes_details
            LEFT JOIN teacher_details
            ON classes_details.Teacher_ID = teacher_details.Teacher_ID
            WHERE Class_Name LIKE '%$search%'";
} else {
    $sql = "SELECT classes_details.*, teacher_details.Teacher_Name
            FROM classes_details
            LEFT JOIN teacher_details
            ON classes_details.Teacher_ID = teacher_details.Teacher_ID";
}

$result = $conn->query($sql);

/* DASHBOARD STATS */
$totalClasses = $conn->query("SELECT COUNT(*) t FROM classes_details")->fetch_assoc()['t'];
$totalCapacity = $conn->query("SELECT SUM(Capacity) s FROM classes_details")->fetch_assoc()['s'];

/* TEACHERS FOR DROPDOWN */
$teachers = $conn->query("SELECT * FROM teacher_details");
?>

<!DOCTYPE html>
<html>
<head>
<title>Class Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f8d7da; }
.dashboard { background:white; padding:20px; border-radius:10px; text-align:center; box-shadow:0 3px 10px rgba(0,0,0,0.1); }
.class-card { border-radius:10px; }
</style>
</head>
<body class="container">
<br>
<h1 class="text-center text-primary">Class Management</h1>

<!-- DASHBOARD -->
<div class="row mb-4">
<div class="col-md-3">
<div class="dashboard">
<h6>Total Classes</h6>
<h2><?php echo $totalClasses; ?></h2>
</div>
</div>
<div class="col-md-3">
<div class="dashboard">
<h6>Total Students</h6>
<h2><?php echo $totalCapacity; ?></h2>
</div>
</div>
</div>

<!-- SEARCH -->
<form class="d-flex mb-3">
<input name="search" class="form-control me-2" placeholder="Search class name">
<button class="btn btn-primary">Search</button>
</form>

<!-- ADD BUTTON -->
<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
+ Add Class
</button>

<!-- CLASS CARDS -->
<div class="row g-4">
<?php while($row = $result->fetch_assoc()){ ?>
<div class="col-md-4">
<div class="card shadow p-3 class-card">
<h5><?php echo $row['Class_Name']; ?></h5>
<p><b>Teacher Name:</b> <?php echo $row['Teacher_Name']; ?></p>
<p>Student: <?php echo $row['Capacity']; ?></p>
<div class="d-flex gap-2">
<!-- Edit Button triggers modal with prefilled values -->
<button class="btn btn-warning btn-sm" data-bs-toggle="modal"
data-bs-target="#editModal<?php echo $row['Class_ID']; ?>">Edit</button>

<a href="?delete=<?php echo $row['Class_ID']; ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Delete this class?')">Delete</a>
</div>
</div>
</div>

<!-- EDIT MODAL FOR THIS CLASS -->
<div class="modal fade" id="editModal<?php echo $row['Class_ID']; ?>">
<div class="modal-dialog">
<div class="modal-content p-3">
<h5>Edit Class</h5>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['Class_ID']; ?>">
<input name="name" class="form-control mb-2" value="<?php echo $row['Class_Name']; ?>" required>
<select name="teacher" class="form-control mb-2">
<?php
$teachers2 = $conn->query("SELECT * FROM teacher_details");
while($t=$teachers2->fetch_assoc()){
$selected = ($t['Teacher_ID']==$row['Teacher_ID']) ? "selected" : "";
?>
<option value="<?php echo $t['Teacher_ID']; ?>" <?php echo $selected; ?>>
<?php echo $t['Teacher_Name']; ?>
</option>
<?php } ?>
</select>
<input name="Students" class="form-control mb-2" value="<?php echo $row['Capacity']; ?>">
<button name="update" class="btn btn-success w-100">Update</button>
</form>
</div>
</div>
</div>

<?php } ?>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content p-3">
<h5>Add Class</h5>
<form method="POST">
<input name="name" class="form-control mb-2" placeholder="Class Name" required>
<select name="teacher" class="form-control mb-2">
<?php
$teachers3 = $conn->query("SELECT * FROM teacher_details");
while($t=$teachers3->fetch_assoc()){
?>
<option value="<?php echo $t['Teacher_ID']; ?>"><?php echo $t['Teacher_Name']; ?></option>
<?php } ?>
</select>
<input name="Students" class="form-control mb-2" placeholder="Students">
<button name="add" class="btn btn-primary w-100">Save</button>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>