<?php
require_once('dbconnect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Preschool Module Search</title>

<!-- Bootstrap & Icons -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">


<style>
/* GENERAL */
html, body{
  height:100%;
}

body{
  background:#ffd6e0;
  padding-top:140px; /* space for fixed header */
  display:flex;
  flex-direction:column;
  font-family:'Nunito', sans-serif;
}

/* MAIN CONTENT */
main{
  flex:1;
  display:flex;
  justify-content:center;
}

/* SEARCH */
.search-container{
  width:100%;
  max-width:600px;
}

h2{
  text-align:center;
  color:#444;
  margin-bottom:20px;
}

.search-box{
  display:flex;
  align-items:center;
  background:#fff;
  border-radius:12px;
  padding:12px 16px;
  box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.search-box:focus-within{
  border:2px solid #6c63ff;
}

.search-box input{
  flex:1;
  border:none;
  outline:none;
  font-size:16px;
  padding:0 10px;
}

.icon{
  font-size:18px;
  color:#888;
  cursor:pointer;
}

#clearBtn{
  display:none;
}

/* SUGGESTIONS */
.suggestions{
  background:#fff;
  margin-top:10px;
  border-radius:12px;
  overflow:hidden;
  box-shadow:0 4px 10px rgba(0,0,0,0.1);
  display:none;
}

.suggestion{
  padding:12px 16px;
  cursor:pointer;
  display:flex;
  align-items:center;
}

.suggestion:hover{
  background:#f0f0ff;
}

.badge{
  background:#6c63ff;
  color:white;
  font-size:12px;
  padding:3px 10px;
  border-radius:20px;
  margin-right:12px;
}

/* FOOTER */
footer{
  margin-top:80px;
}
</style>
</head>

<body>

<!-- MAIN -->
<main>
  <div class="search-container">
    <h2>Preschool System Search</h2>

    <div class="search-box">
      <span class="icon">🔍</span>
      <input type="text" id="searchInput" placeholder="Search modules (Students, Fees, ...)">
      <span class="icon" id="clearBtn">✖</span>
    </div>

    <div class="suggestions" id="suggestionsBox"></div>
  </div>
</main>




<script>
const modules = [
  {name:"Aboutus", path:"aboutus.php"},
  {name:"Contactus", path:"contactus.php"},
  {name:"Notices", path:"notices.php"},
  {name:"Events", path:"events.php"},
  {name:"Aboutus", path:"aboutus.php"},
  {name:"Payments", path:"payment.php"},
  {name:"Gallery", path:"Gallery.php"},
  {name:"Register", path:"Register.php"},
  {name:"Login", path:"login.php"}, 
  {name:"Messages", path:"Parentsannouncement.php"},
  {name:"Help", path:"help.php"},
  {name:"Notifications", path:"notifications.php"},
  
];

const input = document.getElementById("searchInput");
const suggestionsBox = document.getElementById("suggestionsBox");
const clearBtn = document.getElementById("clearBtn");

function renderResults(text){
  suggestionsBox.innerHTML = "";
  const results = modules.filter(item =>
    item.name.toLowerCase().includes(text.toLowerCase())
  );

  if(!results.length){
    suggestionsBox.style.display = "none";
    return;
  }

  results.forEach(item=>{
    const div = document.createElement("div");
    div.className = "suggestion";
    div.innerHTML = `<span class="badge">Module</span>${item.name}`;
    div.onclick = ()=> window.location.href = item.path;
    suggestionsBox.appendChild(div);
  });

  suggestionsBox.style.display = "block";
}

input.addEventListener("input",()=>{
  const val = input.value.trim();
  clearBtn.style.display = val ? "inline" : "none";
  val ? renderResults(val) : suggestionsBox.style.display="none";
});

clearBtn.onclick = ()=>{
  input.value="";
  clearBtn.style.display="none";
  suggestionsBox.style.display="none";
};
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
