<?php
require_once('dbconnect.php');
session_start();

if(!isset($_SESSION['role']) || strtolower($_SESSION['role']) != "admin"){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['add_user'])){

    $username   = trim($_POST['username']);
    $password   = $_POST['password'];
    $role       = strtolower($_POST['role']);
    $parent_id  = !empty($_POST['parent_id']) ? $_POST['parent_id'] : NULL;
    $teacher_id = !empty($_POST['teacher_id']) ? $_POST['teacher_id'] : NULL;

    if(empty($username) || empty($password) || empty($role)){
        $message = "<div class='alert alert-danger'>All fields are required.</div>";
    } else {

        /* Check if username already exists */
        $check = $conn->prepare("SELECT User_ID FROM user_account WHERE User_Name=?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $message = "<div class='alert alert-danger'>Username already exists.</div>";
        } else {

            /* Hash password */
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            /* Insert with role-based IDs */
            $stmt = $conn->prepare("INSERT INTO user_account 
                (User_Name, Password, Role, Parent_ID, Teacher_ID) 
                VALUES (?, ?, ?, ?, ?)");

            $stmt->bind_param("sssii", $username, $hashed, $role, $parent_id, $teacher_id);

            if($stmt->execute()){
                $message = "<div class='alert alert-success'>User added successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error adding user.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin | Add User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<script>
function toggleFields(){
    let role = document.getElementById("role").value;

    document.getElementById("parentField").style.display = "none";
    document.getElementById("teacherField").style.display = "none";

    if(role === "parent"){
        document.getElementById("parentField").style.display = "block";
    }
    else if(role === "teacher"){
        document.getElementById("teacherField").style.display = "block";
    }
}
</script>

</head>
<body class="p-4">

<div class="container" style="max-width:600px;">
<h2 class="mb-4">Add User (Teacher / Parent)</h2>

<?php if(!empty($message)) echo $message; ?>

<form method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label>Role</label>
<select name="role" id="role" class="form-control" required onchange="toggleFields()">
<option value="">Select Role</option>
<option value="teacher">Teacher</option>
<option value="parent">Parent</option>
</select>
</div>

<!-- Parent ID -->
<div class="mb-3" id="parentField" style="display:none;">
<label>Parent ID</label>
<input type="number" name="parent_id" class="form-control">
</div>

<!-- Teacher ID -->
<div class="mb-3" id="teacherField" style="display:none;">
<label>Teacher ID</label>
<input type="number" name="teacher_id" class="form-control">
</div>

<button type="submit" name="add_user" class="btn btn-primary w-100">Add User</button>

</form>

<a href="admindashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>

</div>

</body>
</html>