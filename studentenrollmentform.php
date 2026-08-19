<?php
require_once('dbconnect.php'); // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data safely
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $parent_name = mysqli_real_escape_string($conn, $_POST['parent_name']);
    $relationship = mysqli_real_escape_string($conn, $_POST['relationship']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo_name = time() . '_' . $_FILES['photo']['name'];
        $photo_tmp = $_FILES['photo']['tmp_name'];
        $photo_folder = 'uploads/' . $photo_name;

        if (!file_exists('uploads')) {
            mkdir('uploads', 0777, true);
        }

        move_uploaded_file($photo_tmp, $photo_folder);
    } else {
        $photo_folder = null;
    }

    // Insert parent info first (optional: create a parent table)
    // For simplicity, let's assume Parent_ID = NULL
    $parent_id = NULL;

    // Admission date: today
    $admission_date = date('Y-m-d');

    // Class_ID (optional, leave NULL or select default)
    $class_id = NULL;

    // Insert into student_details
    $stmt = $conn->prepare("INSERT INTO student_details 
        (First_Name, Last_Name, Date_of_Birth, Gender, Address, Parent_ID, Admission_Date, Class_ID) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssiis", $first_name, $last_name, $dob, $gender, $address, $parent_id, $admission_date, $class_id);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success text-center'>Student details saved successfully!</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $stmt->error . "</div>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Enrollment Form | Co-Op Preschool</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Student Enrollment Form</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Date of Birth</label>
            <input type="date" name="dob" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Gender</label><br>
            <input type="radio" name="gender" value="Male" required> Male
            <input type="radio" name="gender" value="Female"> Female
        </div>
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Parent Name</label>
            <input type="text" name="parent_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Relationship</label>
            <input type="text" name="relationship" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Student Photo</label>
            <input type="file" name="photo" class="form-control" accept="image/*" required>
        </div>
        <div class="text-center">
            <button type="reset" class="btn btn-secondary me-2">Reset</button>
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>
</div>
</body>
</html>