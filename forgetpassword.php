
<?php
include "dbconnect.php";

$message="";
if(isset($_POST['reset'])){

    $username = $_POST['username'];
    $newpass = $_POST['password'];
    $confirmpass = $_POST['confirm'];

    if($newpass != $confirmpass){
        $message="Passwords do not match!";
    }
    else{

        $hashed = password_hash($newpass, PASSWORD_DEFAULT);

        $sql="UPDATE user_account 
              SET Password='$hashed' 
              WHERE User_Name='$username'";

        $result=mysqli_query($conn,$sql);

        if(mysqli_affected_rows($conn)>0){
            $message="Password successfully updated!";
        }
        else{
            $message="User not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>

body{
background:linear-gradient(135deg,#ff9ecf,#ffc0cb);
font-family:'Nunito',sans-serif;
}

.card{
border-radius:15px;
}

.reset-btn{
background:#ff4da6;
border:none;
}

.reset-btn:hover{
background:#ff1a8c;
}

.eye-icon{
cursor:pointer;
}

</style>

</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

<div class="card p-4 shadow" style="width:380px;">

<h2 class="text-center mb-3 text-danger">FORGOT PASSWORD</h2>

<p class="text-center text-muted" style="font-size:14px;">
Enter your username and create a new password
</p>

<?php
if($message!=""){
echo "<div class='alert alert-info'>$message</div>";
}
?>

<form method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>New Password</label>
<div class="input-group">
<input type="password" name="password" id="password" class="form-control" required>
<span class="input-group-text eye-icon" onclick="togglePassword('password','eye1')">
<i class="bi bi-eye" id="eye1"></i>
</span>
</div>
</div>

<div class="mb-3">
<label>Confirm Password</label>
<div class="input-group">
<input type="password" name="confirm" id="confirm" class="form-control" required>
<span class="input-group-text eye-icon" onclick="togglePassword('confirm','eye2')">
<i class="bi bi-eye" id="eye2"></i>
</span>
</div>
</div>

<button type="submit" name="reset" class="btn reset-btn text-white w-100">
Reset Password
</button>

<a href="login.php" class="btn btn-outline-danger w-100 mt-2">
Back to Login
</a>

</form>

</div>

</div>

<script>

function togglePassword(fieldId,iconId){

var field = document.getElementById(fieldId);
var icon = document.getElementById(iconId);

if(field.type === "password"){
field.type = "text";
icon.classList.remove("bi-eye");
icon.classList.add("bi-eye-slash");
}else{
field.type = "password";
icon.classList.remove("bi-eye-slash");
icon.classList.add("bi-eye");
}

}

</script>

</body>
</html>

