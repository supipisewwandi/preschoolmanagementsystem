<?php
require_once "dbconnect.php";

// Automatically set student ID to 10
$student_id = 10;

// Fetch student info
$sql = "SELECT 
            s.Student_ID,
            s.First_Name,
            s.Last_Name,
            s.Date_of_Birth,
            s.Gender,
            s.Address AS Student_Address,
            s.Admission_Date,
            s.Class_ID,
            p.Parent_Name,
            p.Phone AS Parent_Phone,
            p.Email_Address AS Parent_Email,
            p.Address AS Parent_Address,
            c.Class_Name
        FROM student_details s
        LEFT JOIN parent_details p ON s.Parent_ID = p.Parent_ID
        LEFT JOIN classes_details c ON s.Class_ID = c.Class_ID
        WHERE s.Student_ID = $student_id";

$result = $conn->query($sql);

if($result && $result->num_rows > 0){
    $student = $result->fetch_assoc();
} else {
    die("Student not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Child Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- Bootstrap CSS & Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { font-family: 'Nunito', sans-serif; background-color: #fce4ec; padding-top: 70px; }
.section { background: #fff; border-radius: 12px; padding: 25px; margin-bottom: 25px; box-shadow: 0 6px 15px rgba(0,0,0,0.1); }
.section h3 { cursor: pointer; display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
.section-content { transition: 0.3s; }
.profile-header { display: flex; align-items: center; gap: 25px; padding-bottom: 20px; border-bottom: 1px solid #f0cce6; }
.profile-header img { width: 140px; height: 140px; border-radius: 50%; border: 4px solid #ec407a; cursor: pointer; }
input.editable, select.editable { border: 2px solid #ec407a; background-color: #fff0f6; border-radius: 6px; pointer-events: auto; }
</style>
</head>
<body>
<h1 class= "text-center"> Child profile</h1>
<!-- Toolbar -->
<div class="toolbar position-fixed top-0 w-100 d-flex justify-content-end p-3 bg-pink" style="z-index:1000;">
    <button class="btn btn-primary me-2" id="editSaveBtn">Edit Profile</button>
    <button class="btn btn-secondary" id="cancelBtn" style="display:none;">Cancel</button>
</div>

<div class="container">

    <!-- Profile Overview -->
    <div class="section profile-header">
        <img id="profileImage" src="images/pre1.jpg" alt="Student Photo">
        <input type="file" id="imageInput" accept="image/*" hidden>
        <div>
            <h2><input id="name" value="<?= htmlspecialchars($student['First_Name'].' '.$student['Last_Name']) ?>" disabled></h2>
            <p>Student ID: <input id="studentId" value="STU<?= $student['Student_ID'] ?>" disabled></p>
            <p>Class: 
                <input id="classDisplay" value="<?= htmlspecialchars($student['Class_Name']) ?>" disabled>
                <select id="classSelect" class="editable" style="display:none;">
                    <option value="Rose" <?= $student['Class_Name']=="Rose"?"selected":"" ?>>Rose</option>
                    <option value="Lily" <?= $student['Class_Name']=="Lily"?"selected":"" ?>>Lily</option>
                    <option value="Orchid" <?= $student['Class_Name']=="Orchid"?"selected":"" ?>>Orchid</option>
                    <option value="Sunflower" <?= $student['Class_Name']=="Sunflower"?"selected":"" ?>>Sunflower</option>
                </select>
            </p>
        </div>
    </div>

    <!-- Personal Details -->
    <div class="section">
        <h3 onclick="toggleSection(this)">Personal Details <i class="bi bi-caret-down-fill"></i></h3>
        <div class="section-content">
            <table>
                <tr><th>Date of Birth</th><td><input id="dob" type="date" value="<?= $student['Date_of_Birth'] ?>" disabled></td></tr>
                <tr><th>Gender</th>
                    <td>
                        <input id="genderDisplay" value="<?= $student['Gender'] ?>" disabled>
                        <select id="genderSelect" class="editable" style="display:none;">
                            <option value="Male" <?= $student['Gender']=="Male"?"selected":"" ?>>Male</option>
                            <option value="Female" <?= $student['Gender']=="Female"?"selected":"" ?>>Female</option>
                        </select>
                    </td>
                </tr>
                <tr><th>Address</th><td><input id="address" value="<?= htmlspecialchars($student['Student_Address']) ?>" disabled></td></tr>
                <tr><th>Admission Date</th><td><input id="admission" type="date" value="<?= $student['Admission_Date'] ?>" disabled></td></tr>
            </table>
        </div>
    </div>

    <!-- Parent / Guardian Details -->
    <div class="section">
        <h3 onclick="toggleSection(this)">Parent / Guardian Details <i class="bi bi-caret-down-fill"></i></h3>
        <div class="section-content">
            <table>
                <tr><th>Parent Name</th><td><input id="parent" value="<?= htmlspecialchars($student['Parent_Name']) ?>" disabled></td></tr>
                <tr><th>Phone</th><td><input id="contact" value="<?= $student['Parent_Phone'] ?>" disabled></td></tr>
                <tr><th>Email</th><td><input id="email" value="<?= $student['Parent_Email'] ?>" disabled></td></tr>
                <tr><th>Address</th><td><input id="parentAddress" value="<?= htmlspecialchars($student['Parent_Address']) ?>" disabled></td></tr>
            </table>
        </div>
    </div>

</div>

<script>
// Collapsible sections
function toggleSection(el){
    const content = el.nextElementSibling;
    if(content.style.display === "" || content.style.display === "none") content.style.display = "block";
    else content.style.display = "none";
}

// Edit / Save toggle
let editMode = false;
const editBtn = document.getElementById("editSaveBtn");
const cancelBtn = document.getElementById("cancelBtn");
const profileImage = document.getElementById("profileImage");
const imageInput = document.getElementById("imageInput");
const inputs = document.querySelectorAll("input, select");

// Store original values
let originalData = {};
inputs.forEach(i => originalData[i.id] = i.value);
originalData['profileImage'] = profileImage.src;

editBtn.onclick = ()=>{
    editMode = !editMode;
    inputs.forEach(i=>{
        i.disabled = !editMode;
        if(editMode) i.classList.add("editable"); else i.classList.remove("editable");
    });

    document.getElementById("classDisplay").style.display = editMode ? "none" : "inline-block";
    document.getElementById("classSelect").style.display = editMode ? "inline-block" : "none";

    document.getElementById("genderDisplay").style.display = editMode ? "none" : "inline-block";
    document.getElementById("genderSelect").style.display = editMode ? "inline-block" : "none";

    profileImage.style.cursor = editMode ? "pointer" : "default";
    cancelBtn.style.display = editMode ? "inline-block" : "none";
    editBtn.textContent = editMode ? "Save Profile" : "Edit Profile";

    if(!editMode){
        // Sync dropdowns
        document.getElementById("classDisplay").value = document.getElementById("classSelect").value;
        document.getElementById("genderDisplay").value = document.getElementById("genderSelect").value;

        // For now, just log updated values
        const updatedData = {};
        inputs.forEach(i=> updatedData[i.id] = i.value );
        updatedData['profileImage'] = profileImage.src;
        console.log("Updated Student Data:", updatedData);
        alert("Profile updated in browser. You can now send it to backend to save.");
    }
};

cancelBtn.onclick = ()=>{
    inputs.forEach(i=> i.value = originalData[i.id] );
    profileImage.src = originalData['profileImage'];
    editMode = false;
    inputs.forEach(i=> i.disabled = true);
    editBtn.textContent = "Edit Profile";
    cancelBtn.style.display = "none";
};

// Profile image upload
profileImage.onclick = ()=>{
    if(editMode) imageInput.click();
};
imageInput.onchange = ()=>{
    const file = imageInput.files[0];
    if(!file) return;
    const reader = new FileReader();
    reader.onload = ()=> profileImage.src = reader.result;
    reader.readAsDataURL(file);
};
</script>

</body>
</html>