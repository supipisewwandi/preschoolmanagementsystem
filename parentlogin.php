<?php
session_start();
require_once("dbconnect.php");

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM parent_details WHERE Email=? AND Password=?";
$stmt=$conn->prepare($sql);
$stmt->bind_param("ss",$email,$password);
$stmt->execute();
$result=$stmt->get_result();

if($result->num_rows>0){

$row=$result->fetch_assoc();
$_SESSION['parent_id']=$row['Parent_ID'];

header("Location: parent_dashboard.php");
}
else{
echo "Invalid Login";
}
}
?>

<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>