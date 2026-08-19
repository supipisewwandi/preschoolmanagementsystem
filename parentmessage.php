<?php
include "dbconnect.php"; // Database connection

// Fetch all messages
$result = $conn->query("SELECT * FROM chats ORDER BY created_at ASC");
$messages = $result->fetch_all(MYSQLI_ASSOC);

// Handle sending messages
if(isset($_POST['send'])) {
    $msg = trim($_POST['parent_message']);
    if($msg != ''){
        $stmt = $conn->prepare("INSERT INTO chats (sender, message, message_type, created_at) VALUES ('parent', ?, 'text', NOW())");
        $stmt->bind_param("s", $msg);
        $stmt->execute();
        header("Location: ".$_SERVER['PHP_SELF']); exit;
    }
}

if(isset($_POST['sendMessage'])) {
    $msg = trim($_POST['teacher_message']);
    if($msg != ''){
        $stmt = $conn->prepare("INSERT INTO chats (sender, message, message_type, created_at) VALUES ('teacher', ?, 'text', NOW())");
        $stmt->bind_param("s", $msg);
        $stmt->execute();
        header("Location: ".$_SERVER['PHP_SELF']); exit;
    }
}

// Handle delete
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM chats WHERE id=$id");
    header("Location: ".$_SERVER['PHP_SELF']); exit;
}

// Handle update/edit
if(isset($_POST['update'])){
    $id = intval($_POST['id']);
    $edit_msg = trim($_POST['edit_message']);
    $conn->query("UPDATE chats SET message='". $conn->real_escape_string($edit_msg) ."', message_type='edited' WHERE id=$id");
    header("Location: ".$_SERVER['PHP_SELF']); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Parent & Teacher Chat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f4f6fb; font-family:Arial, sans-serif; }
.chat-container { max-width: 700px; margin: 30px auto; }
.chat-box { height:400px; overflow-y:auto; background:white; padding:15px; border-radius:10px; }
.msg-left { background:#e8f0ff; padding:10px; border-radius:15px; margin-bottom:10px; width:70%; }
.msg-right { background:#d4ffd9; padding:10px; border-radius:15px; margin-bottom:10px; margin-left:auto; width:70%; position:relative; }
.edit-icon { position:absolute; top:5px; right:10px; cursor:pointer; display:none; font-size:13px; color:#007bff; }
.msg-right:hover .edit-icon { display:block; }
.msg-actions { font-size:12px; margin-top:5px; }
input.form-control { border-radius:20px; }
button.btn { border-radius:20px; }
</style>
</head>
<body>

<div class="container chat-container">
<div class="card shadow">
    <div class="card-header bg-primary text-white text-center">
        <h4>Parent & Teacher Chat</h4>
    </div>

    <div class="card-body chat-box" id="chatBox">
        <?php foreach($messages as $msg): ?>
            <?php if($msg['sender']=="teacher"): ?>
                <div class="msg-left">
                    <strong>Teacher</strong><br>
                    <?php echo htmlspecialchars($msg['message']); ?>
                    <?php if($msg['message_type']=="edited"){ ?><span class="text-muted small">(edited)</span><?php } ?>
                    <div class="small text-muted"><?php echo date("h:i A",strtotime($msg['created_at'])); ?></div>
                </div>
            <?php else: ?>
                <div class="msg-right">
                    <span class="edit-icon" onclick="editMessage(<?php echo $msg['id']; ?>)"> Edit</span>
                    <div id="msg-text-<?php echo $msg['id']; ?>">
                        <strong>You</strong><br>
                        <?php echo htmlspecialchars($msg['message']); ?>
                        <?php if($msg['message_type']=="edited"){ ?><span class="text-muted small">(edited)</span><?php } ?>
                        <div class="small text-muted text-end"><?php echo date("h:i A",strtotime($msg['created_at'])); ?></div>
                        <div class="msg-actions text-end">
                            <a href="?delete=<?php echo $msg['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete message?')">Delete</a>
                        </div>
                    </div>
                    <div id="msg-edit-<?php echo $msg['id']; ?>" style="display:none;">
                        <form method="POST">
                            <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                            <input type="text" name="edit_message" value="<?php echo htmlspecialchars($msg['message']); ?>" class="form-control mb-2" required>
                            <button name="update" class="btn btn-sm btn-success">Save</button>
                            <button type="button" class="btn btn-sm btn-secondary" onclick="cancelEdit(<?php echo $msg['id']; ?>)">Cancel</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <div class="card-footer">
        <!-- Parent Send Message -->
        <form method="POST" class="mb-2">
            <div class="input-group">
                <input type="text" name="parent_message" class="form-control" placeholder="Type message..." required>
                <button class="btn btn-primary" name="send">Send</button>
            </div>
        </form>
        
<script>
function editMessage(id){
    document.getElementById("msg-text-"+id).style.display="none";
    document.getElementById("msg-edit-"+id).style.display="block";
}
function cancelEdit(id){
    document.getElementById("msg-text-"+id).style.display="block";
    document.getElementById("msg-edit-"+id).style.display="none";
}

/* AUTO REFRESH MESSAGES */
setInterval(function(){
    fetch(location.href)
    .then(response => response.text())
    .then(data => {
        let parser = new DOMParser();
        let htmlDoc = parser.parseFromString(data,'text/html');
        document.getElementById("chatBox").innerHTML = htmlDoc.getElementById("chatBox").innerHTML;
    });
}, 3000);
</script>

</body>
</html>