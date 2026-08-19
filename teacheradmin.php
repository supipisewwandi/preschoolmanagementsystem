<?php
include "dbconnect.php";

$teacher = "Teacher1";
$admin = "Admin";

/* ===== SEND MESSAGE ===== */
if(isset($_POST['send_message'])){

    $sender = $teacher;
    $receiver = $admin;
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO chats (sender, receiver, message, is_read, created_at) VALUES (?, ?, ?, 0, NOW())");
    $stmt->bind_param("sss", $sender, $receiver, $message);
    $stmt->execute();
}

/* ===== MARK ADMIN MESSAGES AS READ ===== */
$conn->query("UPDATE chats SET is_read=1 WHERE receiver='$teacher'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Chat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.chat-box{
height:400px;
overflow-y:auto;
border:1px solid #ddd;
padding:15px;
background:#f9f9f9;
}

.teacher{
text-align:right;
}

.teacher .msg{
background:#28a745;
color:white;
padding:8px 12px;
border-radius:10px;
display:inline-block;
}

.admin .msg{
background:#e9ecef;
padding:8px 12px;
border-radius:10px;
display:inline-block;
}

</style>

</head>

<body class="container mt-4">

<h3>Teacher ↔ Admin Chat</h3>

<div class="chat-box mb-3">

<?php

$result = $conn->query("
SELECT * FROM chats
WHERE 
(sender='$teacher' AND receiver='Admin')
OR
(sender='Admin' AND receiver='$teacher')
ORDER BY created_at ASC
");

while($row = $result->fetch_assoc()){

if($row['sender']=="Admin"){

echo "<div class='admin mb-2'>
<strong>Admin</strong><br>
<div class='msg'>{$row['message']}</div>
<br><small>{$row['created_at']}</small>
</div>";

}else{

echo "<div class='teacher mb-2'>
<div class='msg'>{$row['message']}</div>
<br><small>{$row['created_at']}</small>
</div>";

}

}

?>

</div>

<form method="POST" class="d-flex">

<input type="text" name="message" class="form-control me-2" placeholder="Type message..." required>

<button type="submit" name="send_message" class="btn btn-success">
Send
</button>

</form>

</body>
</html>