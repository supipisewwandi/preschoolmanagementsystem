<?php
require_once('dbconnect.php');


$admin_id = 1;
$admin_role = "admin";


if(isset($_POST['sendMessage'])){

    $receiver_type = $_POST['receiver_type']; // teacher or parent
    $class = $_POST['class'];
    $subject = $_POST['subject'];
    $message = trim($_POST['message']);

    if(!empty($message)){

        // For demo: map receiver type to id
        $receiver_id = ($receiver_type == "teacher") ? 2 : 3;

        $full_message = "[".$class." | ".$subject."] ".$message;

        $stmt = $conn->prepare("
            INSERT INTO chats
            (sender_id, receiver_id, sender, receiver, message, message_type, created_at)
            VALUES (?,?,?,?,?,'text', NOW())
        ");

        $stmt->bind_param(
            "iisss",
            $admin_id,
            $receiver_id,
            $admin_role,
            $receiver_type,
            $full_message
        );

        $stmt->execute();
        $stmt->close();
    }
}

/* FETCH MESSAGES */
$result = $conn->query("
    SELECT * FROM chats
    WHERE sender='admin' OR receiver='admin'
    ORDER BY created_at ASC
");

$messages = [];
while($row = $result->fetch_assoc()){
    $messages[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Chat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    font-family:Poppins;
    padding:30px;
    background:pink;
}
.chat-container{
    max-width:700px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}
.message-list{
    max-height:400px;
    overflow-y:auto;
    margin-bottom:20px;
}
.message-item{
    padding:12px;
    border-radius:12px;
    margin-bottom:10px;
}
.admin{
    background:#0d6efd;
    color:white;
    text-align:right;
}
.teacher{
    background:#e9ecef;
}
.parent{
    background:#aed6f1;
}
.reply-form{
    display:flex;
    gap:5px;
    margin-top:5px;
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

<div class="chat-container">
<h2 class="text-center">Admin Messaging</h2>

<!-- SEND MESSAGE FORM -->
<form method="POST" class="mb-4">
<div class="mb-2">
<label>Send To</label>
<select name="receiver_type" class="form-select" required>
    <option value="">Select Receiver</option>
    <option value="teacher">Teacher</option>
    <option value="parent">Parent</option>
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
<textarea name="message" class="form-control" rows="3" required placeholder="Type your message..."></textarea>
</div>

<button class="btn btn-primary w-100" name="sendMessage">Send</button>
</form>

<!-- MESSAGE LIST -->
<div class="message-list">
<?php foreach($messages as $msg): ?>
<div class="message-item <?php echo $msg['sender']; ?>">
<strong><?php echo ucfirst($msg['sender']); ?></strong><br>
<?php echo htmlspecialchars($msg['message']); ?>
<div class="text-muted small"><?php echo date("h:i A",strtotime($msg['created_at'])); ?></div>

<!-- Reply form only for messages not sent by admin -->
<?php if($msg['sender'] != 'admin'): ?>
<form method="POST" class="reply-form">
<input type="hidden" name="receiver_type" value="<?php echo $msg['sender']; ?>">
<input type="hidden" name="class" value="Reply">
<input type="hidden" name="subject" value="Reply">
<input type="text" name="message" placeholder="Reply..." required>
<button name="sendMessage">Reply</button>
</form>
<?php endif; ?>

</div>
<?php endforeach; ?>
</div>

</div>
</body>
</html>