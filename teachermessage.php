<?php
require_once('dbconnect.php');

/* DEMO LOGGED TEACHER */
$teacher_id = 2;
$teacher_role = "teacher";

/* SEND MESSAGE */
if(isset($_POST['sendMessage'])){

    $receiver = $_POST['receiver_type']; // parent or admin
    $class = $_POST['class'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    if(!empty($message)){

        $receiver_id = ($receiver=="admin") ? 1 : 3; // demo ids

        $full_message = "[".$class." | ".$subject."] ".$message;

        $stmt = $conn->prepare("
        INSERT INTO chats
        (sender_id,receiver_id,sender,receiver,message,message_type)
        VALUES (?,?,?,?,?,'text')
        ");

        $stmt->bind_param("iisss",
        $teacher_id,
        $receiver_id,
        $teacher_role,
        $receiver,
        $full_message
        );

        $stmt->execute();
        $stmt->close();
    }
}

/* FETCH MESSAGES */
$result = $conn->query("
SELECT * FROM chats
WHERE sender='teacher' OR receiver='teacher'
ORDER BY created_at ASC
");

$messages = [];

while($row=$result->fetch_assoc()){
$messages[]=$row;
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Teacher Messaging</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>

body{
font-family:Poppins;
background:pink;
padding:30px;
}

.message-container{
max-width:650px;
margin:auto;
background:white;
padding:30px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.message-list{
max-height:400px;
overflow-y:auto;
margin-top:20px;
}

.message-item{
padding:12px;
border-radius:12px;
margin-bottom:10px;
}

.teacher{
background:#d1f7d6;
}

.admin{
background:#f9e79f;
}

.parent{
background:#aed6f1;
}

.reply-form{
margin-top:10px;
display:flex;
gap:5px;
}

.reply-form input{
flex:1;
padding:8px;
border-radius:8px;
border:1px solid #ccc;
}

.reply-form button{
padding:8px 12px;
border:none;
background:#38f9d7;
border-radius:8px;
}

</style>

</head>

<body>

<div class="message-container">

<h2 class="text-center">Class Messaging</h2>

<!-- SEND MESSAGE -->

<form method="POST" class="mb-4">

<div class="mb-2">
<label>Send To</label>

<select name="receiver_type" class="form-select" required>
<option value="">Select Receiver</option>
<option value="parent">Parents</option>
<option value="admin">Admin</option>
</select>

</div>

<div class="mb-2">

<label>Class</label>

<select name="class" class="form-select" required>
<option value="">Select Class</option>
<option>Rose</option>
<option>Lily</option>
<option>Orchid</option>
<option>Sunflower</option>
</select>

</div>

<div class="mb-2">

<label>Subject</label>

<select name="subject" class="form-select" required>

<option>General Notice</option>
<option>Attendance</option>
<option>Homework</option>
<option>Exam / Test</option>
<option>Meeting</option>
<option>Events</option>
<option>Fee Reminder</option>
<option>Urgent Notice</option>
<option>Other</option>

</select>

</div>

<div class="mb-2">

<label>Message</label>

<textarea name="message"
class="form-control"
rows="3"
required
placeholder="Type your message..."></textarea>

</div>

<button class="btn btn-success w-100" name="sendMessage">
Send
</button>

</form>

<!-- MESSAGE LIST -->

<div class="message-list">

<?php foreach($messages as $msg): ?>

<div class="message-item <?php echo $msg['sender']; ?>">

<strong>

<?php echo ucfirst($msg['sender']); ?>

</strong>

<br>

<?php echo htmlspecialchars($msg['message']); ?>

<div class="text-muted small">

<?php echo date("h:i A",strtotime($msg['created_at'])); ?>

</div>

<!-- Reply -->

<?php if($msg['sender']!='teacher'): ?>

<form method="POST" class="reply-form">

<input type="hidden" name="receiver_type" value="<?php echo $msg['sender']; ?>">

<input type="hidden" name="class" value="Reply">

<input type="hidden" name="subject" value="Reply">

<input type="text" name="message" placeholder="Reply..." required>

<button name="sendMessage">
Reply
</button>

</form>

<?php endif; ?>

</div>

<?php endforeach; ?>

</div>

</div>

</body>
</html>