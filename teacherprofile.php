<?php
require_once('dbconnect.php'); // Database connection

$teacher_id = 1; // Set the teacher ID you want to edit

// Ensure uploads folder exists
if (!is_dir('uploads')) mkdir('uploads', 0777, true);

// Initialize teacher data
$teacher = [
    'Teacher_Name' => '',
    'Phone' => '',
    'Email_Address' => '',
    'Address' => '',
    'Qualification' => '',
    'Photo' => 'teacher.jpg'
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect form data
    $name = $_POST['Teacher_Name'];
    $phone = $_POST['Phone'];
    $email = $_POST['Email_Address'];
    $qualification = $_POST['Qualification'];
    $address = $_POST['Address'];

    $photo = $_POST['existing_photo']; // keep existing photo by default

    // Handle image upload
    if (isset($_FILES['Photo']) && $_FILES['Photo']['error'] === 0) {
        $ext = pathinfo($_FILES['Photo']['name'], PATHINFO_EXTENSION);
        $newFileName = "teacher_{$teacher_id}." . $ext;
        $uploadPath = 'uploads/' . $newFileName;

        if (move_uploaded_file($_FILES['Photo']['tmp_name'], $uploadPath)) {
            $photo = $newFileName;
        }
    }

    // Update database
    $stmt = $conn->prepare("UPDATE teacher_details SET Teacher_Name=?, Phone=?, Email_Address=?, Address=?, Qualification=?, Photo=? WHERE Teacher_ID=?");
    $stmt->bind_param("sissssi", $name, $phone, $email, $address, $qualification, $photo, $teacher_id);
    $stmt->execute();
    $stmt->close();

    // Reload updated data
}

// Fetch teacher data
$stmt = $conn->prepare("SELECT * FROM teacher_details WHERE Teacher_ID=?");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $teacher = $result->fetch_assoc();
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Profile</title>
<style>
body { font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background:white; margin:0; padding:0; }
.container { max-width: 800px; margin:40px auto; background:#fff; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.1); overflow:hidden; }
.header { background:pink; color:#fff; padding:25px; text-align:center; }
.header h1 { margin:0; font-size:26px; }
.header p { margin:5px 0 0; opacity:0.9; }
.profile { display:flex; gap:30px; padding:30px; }
.profile img { width:160px; height:160px; border-radius:50%; object-fit:cover; border:4px solid #ecf0f1; cursor:pointer; }
.details { flex:1; }
.details label { font-weight:600; color:#2c3e50; display:block; margin-top:15px; }
.details input, .details textarea, .details select { width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc; font-size:14px; }
.details textarea { resize:vertical; }
.actions { text-align:right; padding:20px 30px 30px; }
.actions button { background:#2c3e50; color:#fff; border:none; padding:10px 22px; border-radius:6px; font-size:14px; cursor:pointer; }
.actions button:hover { background:#1f2f3d; }
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Teacher Profile</h1>
        <p>Edit and manage Your Information</p>
    </div>

    <div class="profile">
        <div>
            <img src="uploads/<?php echo htmlspecialchars($teacher['Photo']); ?>" alt="Teacher Photo" id="profilePic" onclick="openFilePicker()">
            <input type="file" id="photoInput" name="Photo" accept="image/*" style="display:none" onchange="previewPhoto(event)">
        </div>

        <div class="details" id="details">
            <label>Full Name</label>
            <input type="text" id="Teacher_Name" value="<?php echo htmlspecialchars($teacher['Teacher_Name']); ?>" disabled>

            <label>Phone</label>
            <input type="text" id="Phone" value="<?php echo htmlspecialchars($teacher['Phone']); ?>" disabled>

            <label>Email</label>
            <input type="email" id="Email_Address" value="<?php echo htmlspecialchars($teacher['Email_Address']); ?>" disabled>

            <label>Qualification</label>
            <select id="Qualification" disabled>
                <option <?php if($teacher['Qualification']=='Degree') echo 'selected'; ?>>Degree</option>
                <option <?php if($teacher['Qualification']=='Diploma') echo 'selected'; ?>>Diploma</option>
                <option <?php if($teacher['Qualification']=='A/L') echo 'selected'; ?>>A/L</option>
            </select>

            <label>Address</label>
            <textarea id="Address" rows="4" disabled><?php echo htmlspecialchars($teacher['Address']); ?></textarea>
        </div>
    </div>

    <div class="actions">
        <button onclick="enableEdit()">Edit Profile</button>
        <button onclick="saveProfile()" id="saveBtn" style="display:none;">Save Changes</button>
    </div>

    <!-- Hidden form for submission -->
    <form id="saveForm" method="post" enctype="multipart/form-data" style="display:none;">
        <input type="hidden" name="Teacher_Name" id="formTeacher_Name">
        <input type="hidden" name="Phone" id="formPhone">
        <input type="hidden" name="Email_Address" id="formEmail">
        <input type="hidden" name="Qualification" id="formQualification">
        <input type="hidden" name="Address" id="formAddress">
        <input type="hidden" name="existing_photo" id="formPhotoExisting" value="<?php echo $teacher['Photo']; ?>">
        <input type="file" name="Photo" id="formPhoto" style="display:none;">
    </form>
</div>

<script>
function enableEdit() {
    const fields = document.querySelectorAll('#details input, #details textarea, #details select');
    fields.forEach(field => field.disabled = false);
    document.getElementById('saveBtn').style.display = 'inline-block';
}

function openFilePicker() {
    if (document.getElementById('saveBtn').style.display === 'none') {
        alert('Click "Edit Profile" first');
        return;
    }
    document.getElementById('photoInput').click();
}

function previewPhoto(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function () {
        document.getElementById('profilePic').src = reader.result;
        // Copy file to hidden form
        document.getElementById('formPhoto').files = event.target.files;
    };
    reader.readAsDataURL(file);
}

function saveProfile() {
    // Copy data to hidden form
    document.getElementById('formTeacher_Name').value = document.getElementById('Teacher_Name').value;
    document.getElementById('formPhone').value = document.getElementById('Phone').value;
    document.getElementById('formEmail').value = document.getElementById('Email_Address').value;
    document.getElementById('formQualification').value = document.getElementById('Qualification').value;
    document.getElementById('formAddress').value = document.getElementById('Address').value;

    document.getElementById('saveForm').submit();
}
</script>

</body>
</html>