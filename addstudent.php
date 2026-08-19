<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'dbconnect.php';

/* ADD OR UPDATE STUDENT */
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $admission_date = $_POST['admission_date'];
    $class_id = $_POST['class_id'];

    // Handle Parent Name input
    $parent_name = trim($_POST['parent_name']);
    $parent_id = NULL;

    if(!empty($parent_name)){
        // Check if parent already exists
        $stmt = $conn->prepare("SELECT Parent_ID FROM parent_details WHERE Parent_Name=?");
        $stmt->bind_param("s", $parent_name);
        $stmt->execute();
        $res = $stmt->get_result();
        if($res->num_rows > 0){
            $parent_id = $res->fetch_assoc()['Parent_ID'];
        } else {
            // Insert new parent
            $stmt_insert = $conn->prepare("INSERT INTO parent_details (Parent_Name) VALUES (?)");
            $stmt_insert->bind_param("s", $parent_name);
            $stmt_insert->execute();
            $parent_id = $stmt_insert->insert_id;
        }
    }

    if(isset($_POST['update'])){ // UPDATE
        $student_id = $_POST['student_id'];
        $stmt = $conn->prepare("UPDATE student_details 
                                SET First_Name=?, Last_Name=?, Date_of_Birth=?, Gender=?, Address=?, Parent_ID=?, Admission_Date=?, Class_ID=? 
                                WHERE Student_ID=?");
        $stmt->bind_param("sssssiisi", $first_name, $last_name, $dob, $gender, $address, $parent_id, $admission_date, $class_id, $student_id);
        $stmt->execute();
    } else { // ADD
        $stmt = $conn->prepare("INSERT INTO student_details
                                (First_Name, Last_Name, Date_of_Birth, Gender, Address, Parent_ID, Admission_Date, Class_ID)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssiis", $first_name, $last_name, $dob, $gender, $address, $parent_id, $admission_date, $class_id);
        $stmt->execute();
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* DELETE STUDENT */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM student_details WHERE Student_ID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

/* LOAD STUDENT FOR EDIT */
$student = null;
if(isset($_GET['edit'])){
    $edit_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM student_details WHERE Student_ID=?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Student Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #fce4ec; padding-top: 40px; }
.card-custom { border-radius: 20px; box-shadow: 0 6px 18px rgba(0,0,0,0.1); }
.btn-pink { background-color: #ff66a3; color: white; }
</style>
</head>
<body>
<div class="container mb-5">

<!-- ADD / EDIT STUDENT -->
<div class="card card-custom p-4 mb-4">
<h2 class="text-center"><b>Student Enrollment</b></h2>
<h4 class="text-primary fw-bold mb-3"><?php echo $student ? "Edit Student" : "Add Student"; ?></h4>

<form method="POST">
<div class="row g-3">

<div class="col-md-6">
<label class="fw-bold">First Name</label>
<input type="text" name="first_name" class="form-control" 
       value="<?php echo htmlspecialchars($student['First_Name'] ?? ''); ?>" required>
</div>

<div class="col-md-6">
<label class="fw-bold">Last Name</label>
<input type="text" name="last_name" class="form-control" 
       value="<?php echo htmlspecialchars($student['Last_Name'] ?? ''); ?>" required>
</div>

<div class="col-md-6">
<label class="fw-bold">Date of Birth</label>
<input type="date" name="dob" class="form-control" 
       value="<?php echo $student['Date_of_Birth'] ?? ''; ?>" required>
</div>

<div class="col-md-6">
<label class="fw-bold d-block">Gender</label>
<input type="radio" name="gender" value="Male" <?php echo ($student['Gender'] ?? '')=='Male'?'checked':''; ?> required> Male
<input type="radio" name="gender" value="Female" <?php echo ($student['Gender'] ?? '')=='Female'?'checked':''; ?>> Female
</div>

<div class="col-md-6">
<label class="fw-bold">Address</label>
<input type="text" name="address" class="form-control" 
       value="<?php echo htmlspecialchars($student['Address'] ?? ''); ?>" required>
</div>

<div class="col-md-6">
<label class="fw-bold">Parent Name</label>
<input type="text" name="parent_name" class="form-control"
    value="<?php 
        if(isset($student['Parent_ID'])){
            $p_res = $conn->query("SELECT Parent_Name FROM parent_details WHERE Parent_ID=".$student['Parent_ID']);
            echo htmlspecialchars($p_res->fetch_assoc()['Parent_Name'] ?? '');
        } 
    ?>">
</div>

<div class="col-md-6">
<label class="fw-bold">Admission Date</label>
<input type="date" name="admission_date" class="form-control" 
       value="<?php echo $student['Admission_Date'] ?? ''; ?>" required>
</div>

<div class="col-md-6">
<label class="fw-bold">Class</label>
<select name="class_id" class="form-select" required>
<option value="">-- Select Class --</option>
<?php
$classes = $conn->query("SELECT Class_ID, Class_Name FROM classes_details ORDER BY Class_Name");
while($c = $classes->fetch_assoc()):
?>
<option value="<?php echo $c['Class_ID']; ?>" 
    <?php echo (isset($student['Class_ID']) && $student['Class_ID']==$c['Class_ID'])?'selected':''; ?>>
    <?php echo htmlspecialchars($c['Class_Name']); ?>
</option>
<?php endwhile; ?>
</select>
</div>

</div>

<div class="text-center mt-4">
<?php if($student): ?>
    <input type="hidden" name="student_id" value="<?php echo $student['Student_ID']; ?>">
    <button type="submit" name="update" class="btn btn-primary px-4">Update Student</button>
<?php else: ?>
    <button type="submit" class="btn btn-pink px-4">Add Student</button>
<?php endif; ?>
</div>

</form>
</div>

<! STUDENT LIST >
<div class="card card-custom p-4">
<h4 class="text-primary fw-bold mb-3">Student List</h4>

<table class="table table-bordered table-striped text-center">
<thead class="table-dark">
<tr>
<th>Student Name</th>
<th>Date of Birth</th>
<th>Gender</th>
<th>Address</th>
<th>Parent</th>
<th>Admission Date</th>
<th>Class</th>
<th>Actions</th>
</tr>
</thead>
<tbody>

<?php
$result = $conn->query("
SELECT s.*, p.Parent_Name, c.Class_Name
FROM student_details s
LEFT JOIN parent_details p ON s.Parent_ID = p.Parent_ID
LEFT JOIN classes_details c ON s.Class_ID = c.Class_ID
ORDER BY s.Student_ID DESC
");
while($row = $result->fetch_assoc()):
?>
<tr>
<td><?php echo htmlspecialchars($row['First_Name'].' '.$row['Last_Name']); ?></td>
<td><?php echo $row['Date_of_Birth']; ?></td>
<td><?php echo $row['Gender']; ?></td>
<td><?php echo htmlspecialchars($row['Address']); ?></td>
<td><?php echo htmlspecialchars($row['Parent_Name']); ?></td>
<td><?php echo $row['Admission_Date']; ?></td>
<td><?php echo htmlspecialchars($row['Class_Name']); ?></td>
<td>
<a href="?edit=<?php echo $row['Student_ID']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?delete=<?php echo $row['Student_ID']; ?>" class="btn btn-danger btn-sm" 
   onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>

</div>
</body>
</html>