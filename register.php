<?php
include 'dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.html");
    exit;
}

$username = trim($_POST['username']);
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

/* Password rules */
$pattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).{8,}$/";

if (!preg_match($pattern, $password)) {
    die("Password does not meet requirements.");
}

if ($password !== $confirm) {
    die("Passwords do not match.");
}

/* Check existing user */
$check = $conn->prepare("SELECT User_ID FROM user_account WHERE User_Name=?");
$check->bind_param("s", $username);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("Username already exists.");
}

/* Profile upload */
$profilePath = null;
if (!empty($_FILES['profile']['name'])) {
    $folder = "uploads/";
    if (!is_dir($folder)) mkdir($folder);
    $profilePath = $folder . time() . "_" . basename($_FILES['profile']['name']);
    move_uploaded_file($_FILES['profile']['tmp_name'], $profilePath);
}

/* Hash password */
$hashed = password_hash($password, PASSWORD_DEFAULT);

/* Default role handled by DB (parent) */
$stmt = $conn->prepare(
  "INSERT INTO user_account (User_Name, Password, Role) VALUES (?, ?, 'parent')"
);
$stmt->bind_param("ss", $username, $hashed);

if ($stmt->execute()) {
    header("Location: login.php");
} else {
    die("Registration failed.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome for eye icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.password-box{
    position: relative;
}

.password-box i{
    position:absolute;
    right:15px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
}
</style>

</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 mx-auto" style="max-width:400px;">

<h3 class="text-center mb-4">Register</h3>

<form action="register.php" method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3 password-box">
<label class="form-label">Password</label>
<input type="password" name="password" id="password" class="form-control" required>
<i class="fa fa-eye" onclick="togglePassword('password', this)"></i>
</div>

<div class="mb-3 password-box">
<label class="form-label">Confirm Password</label>
<input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
<i class="fa fa-eye" onclick="togglePassword('confirm_password', this)"></i>
</div>

<div class="mb-3">
<label class="form-label">Profile Picture</label>
<input type="file" name="profile" class="form-control">
</div>

<button type="submit" class="btn btn-primary w-100">Register</button>
<p class="text-center mt-3">
          Already registered? <a href="login.php">Login</a>
        </p>
</form>

</div>
</div>

<script>
function togglePassword(fieldId, icon) {

    let input = document.getElementById(fieldId);

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } 
    else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }

}
</script>

</body>
</html>