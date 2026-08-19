<?php
include "dbconnect.php";
session_start();

// Handle logout action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    $userId = $_SESSION['User_ID'] ?? null;

    if ($userId) {
        // Optional: update last logout timestamp
        $conn->query("UPDATE user_account SET Last_Logout = NOW() WHERE User_ID = $userId");
    }

    // Destroy session
    session_unset();
    session_destroy();

    // Redirect to login page
    header("Location: login.php");
    exit;
}

// Get user info for cancel redirect
$userRole = $_SESSION['Role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Logout | Co-Op Preschool</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#ff9a9e,#fad0c4);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.logout-card{
    background:rgba(255,255,255,0.85);
    backdrop-filter: blur(10px);
    border-radius:20px;
    padding:40px;
    max-width:450px;
    width:100%;
    text-align:center;
    box-shadow:0 20px 50px rgba(0,0,0,0.15);
    animation: fadeIn 0.6s ease-in-out;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

.logout-icon{
    font-size:3.5rem;
    color:#e84393;
    margin-bottom:15px;
}

.btn-corporate{
    padding:10px 28px;
    border-radius:40px;
    font-weight:500;
    transition:0.3s;
}

.btn-cancel{
    background:#f8d7da;
    border:none;
}

.btn-cancel:hover{
    background:#f5c2c7;
}

.btn-logout{
    background:#e84393;
    color:white;
    border:none;
}

.btn-logout:hover{
    background:#d63384;
    transform:scale(1.05);
}
</style>
</head>

<body>

<div class="logout-card">
    <i class="bi bi-box-arrow-right logout-icon"></i>
    <h4 class="fw-semibold">Confirm Logout</h4>
    <p class="text-muted">Are you sure you want to log out?</p>

    <div class="d-flex justify-content-center gap-3 mt-4">
        <!-- Cancel button -->
        <button class="btn btn-corporate btn-cancel" onclick="cancelLogout()">Cancel</button>

        <!-- Logout button as a POST form -->
        <form method="POST" style="display:inline;">
            <input type="hidden" name="logout" value="1">
            <button type="submit" class="btn btn-corporate btn-logout">Logout</button>
        </form>
    </div>
</div>

<script>
function cancelLogout(){
    const role = "<?php echo $userRole; ?>";
    switch(role){
        case "admin": window.location.href = "admindashboard.php"; break;
        case "teacher": window.location.href = "teacherdashboard.php"; break;
        case "parent": window.location.href = "parentdashboard.php"; break;
        default: window.location.href = "index.php";
    }
}
</script>

</body>
</html>