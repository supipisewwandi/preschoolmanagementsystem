<?php
require_once('dbconnect.php');

// Handle AJAX requests (Add / Edit / Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $response = ['status' => 'fail'];

    if ($action === 'add' || $action === 'edit') {
        $id = isset($_POST['Teacher_ID']) ? intval($_POST['Teacher_ID']) : 0;
        $name = $conn->real_escape_string($_POST['Teacher_Name']);
        $phone = $conn->real_escape_string($_POST['Phone']);
        $email = $conn->real_escape_string($_POST['Email_Address']);
        $qualification = $conn->real_escape_string($_POST['Qualification']);
        $address = $conn->real_escape_string($_POST['Address']);

        $imageSQL = '';
        $imagePath = '';

        if(isset($_FILES['Image']) && $_FILES['Image']['error'] == 0){
            $ext = pathinfo($_FILES['Image']['name'], PATHINFO_EXTENSION);
            if(!is_dir('uploads')) mkdir('uploads', 0777, true);
            $imagePath = 'uploads/'.time().'_'.rand(1000,9999).'.'.$ext;
            if(move_uploaded_file($_FILES['Image']['tmp_name'], $imagePath)){
                $imageSQL = ", Image='".$conn->real_escape_string($imagePath)."'";
            }
        }

        if($action === 'add'){
            $sql = "INSERT INTO teacher_details (Teacher_Name, Phone, Email_Address, Qualification, Address, Image)
                    VALUES ('$name','$phone','$email','$qualification','$address', ".($imagePath ? "'$imagePath'" : "NULL").")";
            if($conn->query($sql)) $response['status']='success';
        } else if($action === 'edit' && $id>0){
            $sql = "UPDATE teacher_details SET
                    Teacher_Name='$name',
                    Phone='$phone',
                    Email_Address='$email',
                    Qualification='$qualification',
                    Address='$address'
                    $imageSQL
                    WHERE Teacher_ID=$id";
            if($conn->query($sql)) $response['status']='success';
        }
    } else if($action === 'delete' && isset($_POST['Teacher_ID'])){
        $id = intval($_POST['Teacher_ID']);
        $sql = "DELETE FROM teacher_details WHERE Teacher_ID=$id";
        if($conn->query($sql)) $response['status']='success';
    }

    echo json_encode($response);
    exit;
}

// Fetch all teachers
$result = $conn->query("SELECT * FROM teacher_details");
$teachers = [];
if($result){
    while($row = $result->fetch_assoc()){
        $teachers[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teachers Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<style>
body{font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color:#ffe6f0;}
header{background-color:#ff66aa;color:white;padding:10px 20px;font-size:1.5rem;font-weight:bold;text-align:center;}
.content{padding:20px;}
.card{border-radius:15px;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
.card-header{background-color:#ff66aa;color:white;font-weight:bold;font-size:1.2rem;border-top-left-radius:15px;border-top-right-radius:15px;}
.teacher-card{border-radius:12px;box-shadow:0 3px 5px rgba(0,0,0,0.1);}
.teacher-img{width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid #ff66aa;}
.teacher-name{font-weight:bold;color:#ff66aa;}
</style>
</head>
<body>
<br>
<header> Teachers Management </header>
<div class="container-fluid content">
    <div class="mb-3 text-end">
        <button class="btn btn-success" onclick="showModal('add')"><i class="bi bi-plus-circle"></i> Add Teacher</button>
    </div>
    <div class="row g-3" id="teacherContainer">
        <?php foreach($teachers as $teacher): ?>
        <div class="col-md-4" id="teacherCard<?= $teacher['Teacher_ID'] ?>">
            <div class="card teacher-card p-3 text-center">
                <img src="<?= !empty($teacher['Image']) ? htmlspecialchars($teacher['Image']) : 'https://via.placeholder.com/150' ?>" class="teacher-img mb-2" id="img<?= $teacher['Teacher_ID'] ?>">
                <h5 class="teacher-name" id="name<?= $teacher['Teacher_ID'] ?>"><?= htmlspecialchars($teacher['Teacher_Name']) ?></h5>
                <p>Phone: <span id="phone<?= $teacher['Teacher_ID'] ?>"><?= htmlspecialchars($teacher['Phone']) ?></span></p>
                <p>Email: <span id="email<?= $teacher['Teacher_ID'] ?>"><?= htmlspecialchars($teacher['Email_Address']) ?></span></p>
                <p>Qualification: <span id="qualification<?= $teacher['Teacher_ID'] ?>"><?= htmlspecialchars($teacher['Qualification']) ?></span></p>
                <p>Address: <span id="address<?= $teacher['Teacher_ID'] ?>"><?= htmlspecialchars($teacher['Address']) ?></span></p>
                <div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-warning btn-sm" onclick="showModal('edit', <?= $teacher['Teacher_ID'] ?>)">
                        <i class="bi bi-pencil-fill"></i> Edit
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="deleteTeacher(<?= $teacher['Teacher_ID'] ?>)">
                        <i class="bi bi-trash-fill"></i> Delete
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal for Add/Edit -->
<div class="modal fade" id="teacherModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background-color:#ff66aa;color:white;">
        <h5 class="modal-title" id="modalTitle">Add Teacher</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="teacherForm" enctype="multipart/form-data">
          <div class="mb-2"><label>Name</label><input type="text" class="form-control" id="modalName" required></div>
          <div class="mb-2"><label>Phone</label><input type="text" class="form-control" id="modalPhone"></div>
          <div class="mb-2"><label>Email</label><input type="email" class="form-control" id="modalEmail"></div>
          <div class="mb-2"><label>Qualification</label><input type="text" class="form-control" id="modalQualification"></div>
          <div class="mb-2"><label>Address</label><textarea class="form-control" id="modalAddress"></textarea></div>
          <div class="mb-2"><label>Image</label><input type="file" class="form-control" id="modalImage"></div>
          <input type="hidden" id="modalId">
          <input type="hidden" id="modalAction">
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" onclick="saveTeacher()">Save</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let modal = new bootstrap.Modal(document.getElementById('teacherModal'));

function showModal(action, id=0){
    document.getElementById('modalAction').value = action;
    document.getElementById('modalId').value = id;
    if(action==='add'){
        document.getElementById('modalTitle').innerText = 'Add Teacher';
        document.getElementById('modalName').value = '';
        document.getElementById('modalPhone').value = '';
        document.getElementById('modalEmail').value = '';
        document.getElementById('modalQualification').value = '';
        document.getElementById('modalAddress').value = '';
        document.getElementById('modalImage').value = '';
    } else if(action==='edit' && id){
        document.getElementById('modalTitle').innerText = 'Edit Teacher';
        document.getElementById('modalName').value = document.getElementById('name'+id).innerText;
        document.getElementById('modalPhone').value = document.getElementById('phone'+id).innerText;
        document.getElementById('modalEmail').value = document.getElementById('email'+id).innerText;
        document.getElementById('modalQualification').value = document.getElementById('qualification'+id).innerText;
        document.getElementById('modalAddress').value = document.getElementById('address'+id).innerText;
        document.getElementById('modalImage').value = '';
    }
    modal.show();
}

function saveTeacher(){
    let formData = new FormData();
    let id = document.getElementById('modalId').value;
    let action = document.getElementById('modalAction').value;
    formData.append('action', action);
    formData.append('Teacher_ID', id);
    formData.append('Teacher_Name', document.getElementById('modalName').value);
    formData.append('Phone', document.getElementById('modalPhone').value);
    formData.append('Email_Address', document.getElementById('modalEmail').value);
    formData.append('Qualification', document.getElementById('modalQualification').value);
    formData.append('Address', document.getElementById('modalAddress').value);
    let imageFile = document.getElementById('modalImage').files[0];
    if(imageFile) formData.append('Image', imageFile);

    fetch('', {method:'POST', body: formData})
    .then(res=>res.json())
    .then(data=>{
        if(data.status=='success') location.reload();
        else alert('Operation failed!');
    });
}

function deleteTeacher(id){
    if(confirm('Are you sure to delete?')){
        let formData = new FormData();
        formData.append('action','delete');
        formData.append('Teacher_ID',id);
        fetch('', {method:'POST', body: formData})
        .then(res=>res.json())
        .then(data=>{
            if(data.status=='success') location.reload();
            else alert('Delete failed!');
        });
    }
}
</script>
</body>
</html>