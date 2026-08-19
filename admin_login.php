<?php
session_start();
include 'dbconnect.php';

$message = "";

/* AUTO REDIRECT IF ADMIN ALREADY LOGGED IN */
if(isset($_SESSION['role']) && strtolower($_SESSION['role']) == "admin"){
    header("Location: admindashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Only check users with role = admin
    $stmt = $conn->prepare("SELECT User_ID, Password, Role FROM user_account WHERE User_Name=? AND Role='admin'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if (password_verify($password, $row['Password'])) {

            // Store session
            $_SESSION['username'] = $username;
            $_SESSION['userid'] = $row['User_ID'];
            $_SESSION['role'] = $row['Role'];

            // Redirect to admin dashboard
            header("Location: admindashboard.php");
            exit();

        } else {
            $message = "<div class='alert alert-danger text-center'>Invalid Password</div>";
        }

    } else {
        $message = "<div class='alert alert-danger text-center'>Admin not found</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    background:#fce4ec;
    padding-top:120px;
}

.card{
    max-width:400px;
    margin:auto;
    border-radius:15px;
}

.password-box{
    position:relative;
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
<body>

<div class="card p-4 shadow">

<h3 class="text-center mb-3">Admin Login</h3>

<?php if(!empty($message)) echo $message; ?>

<form action="admin_login.php" method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3 password-box">
<label>Password</label>
<input type="password" name="password" id="password" class="form-control" required>
<i class="fa fa-eye" onclick="togglePassword(this)"></i>
</div>

<button type="submit" class="btn btn-primary w-100">Login</button>

</form>

</div>

<script>
function togglePassword(icon){
    let input = document.getElementById("password");
    if(input.type === "password"){
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

</body>
</html>