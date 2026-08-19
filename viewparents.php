<?php
require_once('dbconnect.php');

// ===== Handle AJAX requests =====
if(isset($_POST['action'])) {
    $response = ['success'=>false];

    if($_POST['action'] == 'add'){
        $name = $conn->real_escape_string($_POST['name']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $email = $conn->real_escape_string($_POST['email']);
        $address = $conn->real_escape_string($_POST['address']);

        $sql = "INSERT INTO parent_details (Parent_Name, Phone, Email_Address, Address) 
                VALUES ('$name','$phone','$email','$address')";
        if($conn->query($sql)){
            $response['success'] = true;
            $response['parent'] = [
                'Parent_ID' => $conn->insert_id,
                'Parent_Name' => $name,
                'Phone' => $phone,
                'Email_Address' => $email,
                'Address' => $address
            ];
        }
    }

    if($_POST['action'] == 'edit'){
        $id = intval($_POST['id']);
        $name = $conn->real_escape_string($_POST['name']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $email = $conn->real_escape_string($_POST['email']);
        $address = $conn->real_escape_string($_POST['address']);

        $sql = "UPDATE parent_details SET Parent_Name='$name', Phone='$phone', Email_Address='$email', Address='$address' WHERE Parent_ID=$id";
        if($conn->query($sql)){
            $response['success'] = true;
        }
    }

    if($_POST['action'] == 'delete'){
        $id = intval($_POST['id']);
        if($conn->query("DELETE FROM parent_details WHERE Parent_ID=$id")){
            $response['success'] = true;
        }
    }

    echo json_encode($response);
    exit;
}

// ===== Fetch parents for display =====
$parents = [];
$result = $conn->query("SELECT * FROM parent_details ORDER BY Parent_ID ASC");
if($result){
    while($row = $result->fetch_assoc()){
        $parents[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Parents</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<style>
body{font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;background-color:#ffe6f0;}
header{background-color:#ff66aa;color:white;padding:10px 20px;font-size:1.5rem;font-weight:bold;text-align:center;}
.content{padding:20px;}
.card{border-radius:15px;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
.card-header{background-color:#ff66aa;color:white;font-weight:bold;font-size:1.2rem;border-top-left-radius:15px;border-top-right-radius:15px;}
.parent-card{border-radius:12px;box-shadow:0 3px 5px rgba(0,0,0,0.1);}
.btn-gradient {background: linear-gradient(90deg,#ff66aa,#ff3399); color:#fff; border:none; font-weight:600; transition:.3s;}
.btn-gradient:hover {background: linear-gradient(90deg,#ff3399,#ff66aa); color:#fff;}
</style>
</head>
<body>
<br>
<header>Parents Management</header>

<div class="container-fluid content">

<!-- Button to trigger Add Parent Modal -->
<div class="mb-3 text-end">
    <button class="btn btn-gradient" onclick="showParentModal('add')">
        <i class="bi bi-person-plus-fill me-1"></i> Add Parent
    </button>
</div>

<!-- Parent List -->
<div class="row g-3" id="parentList">
  <?php foreach($parents as $parent): ?>
    <div class="col-md-4 parent-col" id="parentCol<?= $parent['Parent_ID'] ?>">
      <div class="card parent-card p-3">
        <h5 class="fw-bold" id="pname<?= $parent['Parent_ID'] ?>"><?= $parent['Parent_Name'] ?></h5>
        <p>Phone: <span id="pphone<?= $parent['Parent_ID'] ?>"><?= $parent['Phone'] ?></span></p>
        <p>Email: <span id="pemail<?= $parent['Parent_ID'] ?>"><?= $parent['Email_Address'] ?></span></p>
        <p>Address: <span id="paddress<?= $parent['Parent_ID'] ?>"><?= $parent['Address'] ?></span></p>
        <div class="d-flex justify-content-center gap-2 mt-2">
          <button class="btn btn-warning btn-sm" onclick="showParentModal('edit',<?= $parent['Parent_ID'] ?>)">
            <i class="bi bi-pencil-fill"></i> Edit
          </button>
          <button class="btn btn-danger btn-sm" onclick="deleteParent(<?= $parent['Parent_ID'] ?>)">
            <i class="bi bi-trash-fill"></i> Delete
          </button>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

</div>

<!-- Add/Edit Parent Modal -->
<div class="modal fade" id="parentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background: linear-gradient(90deg,#ff66aa,#ff3399); color:white;">
        <h5 class="modal-title" id="parentModalTitle">Add Parent</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="parentForm">
          <div class="mb-2">
            <label>Parent Name</label>
            <input type="text" class="form-control" id="parentName" name="name" required>
          </div>
          <div class="mb-2">
            <label>Phone</label>
            <input type="text" class="form-control" id="parentPhone" name="phone" required>
          </div>
          <div class="mb-2">
            <label>Email</label>
            <input type="email" class="form-control" id="parentEmail" name="email">
          </div>
          <div class="mb-2">
            <label>Address</label>
            <textarea class="form-control" id="parentAddress" name="address"></textarea>
          </div>
          <input type="hidden" id="parentId" name="id">
          <input type="hidden" id="parentAction" name="action">
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-success" onclick="saveParent()">Save</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let parentModal = new bootstrap.Modal(document.getElementById('parentModal'));

function showParentModal(action, id=0){
    document.getElementById('parentAction').value = action;
    document.getElementById('parentId').value = id;

    if(action==='add'){
        document.getElementById('parentModalTitle').innerText = 'Add Parent';
        document.getElementById('parentName').value = '';
        document.getElementById('parentPhone').value = '';
        document.getElementById('parentEmail').value = '';
        document.getElementById('parentAddress').value = '';
    } else if(action==='edit' && id){
        document.getElementById('parentModalTitle').innerText = 'Edit Parent';
        document.getElementById('parentName').value = document.getElementById('pname'+id).innerText;
        document.getElementById('parentPhone').value = document.getElementById('pphone'+id).innerText;
        document.getElementById('parentEmail').value = document.getElementById('pemail'+id).innerText;
        document.getElementById('parentAddress').value = document.getElementById('paddress'+id).innerText;
    }

    parentModal.show();
}

function saveParent(){
    let form = document.getElementById('parentForm');
    let formData = new FormData(form);
    let action = formData.get('action');
    
    fetch('', {method:'POST', body: formData})
    .then(res=>res.json())
    .then(data=>{
        if(data.success){
            // Add new parent card dynamically
            if(action==='add'){
                let p = data.parent;
                let parentHTML = `
                <div class="col-md-4 parent-col" id="parentCol${p.Parent_ID}">
                  <div class="card parent-card p-3">
                    <h5 class="fw-bold" id="pname${p.Parent_ID}">${p.Parent_Name}</h5>
                    <p>Phone: <span id="pphone${p.Parent_ID}">${p.Phone}</span></p>
                    <p>Email: <span id="pemail${p.Parent_ID}">${p.Email_Address}</span></p>
                    <p>Address: <span id="paddress${p.Parent_ID}">${p.Address}</span></p>
                    <div class="d-flex justify-content-center gap-2 mt-2">
                      <button class="btn btn-warning btn-sm" onclick="showParentModal('edit',${p.Parent_ID})">
                        Edit
                      </button>
                      <button class="btn btn-danger btn-sm" onclick="deleteParent(${p.Parent_ID})">
                        Delete
                      </button>
                    </div>
                  </div>
                </div>`;
                document.getElementById('parentList').insertAdjacentHTML('beforeend', parentHTML);
            }
            // Update existing parent card
            else if(action==='edit'){
                let id = formData.get('id');
                document.getElementById('pname'+id).innerText = formData.get('name');
                document.getElementById('pphone'+id).innerText = formData.get('phone');
                document.getElementById('pemail'+id).innerText = formData.get('email');
                document.getElementById('paddress'+id).innerText = formData.get('address');
            }
            parentModal.hide();
            alert('Parent saved successfully!');
        } else alert('Operation failed!');
    });
}

function deleteParent(id){
    if(confirm('Are you sure to delete this parent?')){
        let formData = new FormData();
        formData.append('action','delete');
        formData.append('id',id);
        fetch('', {method:'POST', body: formData})
        .then(res=>res.json())
        .then(data=>{
            if(data.success){
                document.getElementById('parentCol'+id).remove();
                alert('Parent deleted successfully!');
            } else alert('Delete failed!');
        });
    }
}
</script>
</body>
</html>