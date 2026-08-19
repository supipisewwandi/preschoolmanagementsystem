<?php
include "dbconnect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Announcements</title>

<!-- Bootstrap & Icons -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>
/* PAGE TITLE */
h2{
    font-weight:800;
    margin-top:30px;
    margin-bottom:30px;
    text-align:center;
    color:#d63384;
}

/* GLASS CARD */
.notice-card{
    border-radius:20px;
    padding:25px;
    margin-bottom:25px;
    background:rgba(255,255,255,0.85);
    backdrop-filter:blur(10px);
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
    transition:0.3s;
}

.notice-card:hover{
    transform:translateY(-5px);
}

/* CALENDAR */
.calendar-day{
    min-height:95px;
    background:white;
    border-radius:15px;
    padding:8px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    cursor:pointer;
    transition:0.3s;
}

.calendar-day:hover{
    transform:scale(1.05);
    background:var(--light-pink);
}

.calendar-day.has-event{
    background:#ffe6ef;
    border:2px solid var(--primary);
}

/* EVENT BADGE */
.event-badge{
    display:block;
    background:linear-gradient(135deg,#e84393,#fd79a8);
    color:#fff;
    border-radius:20px;
    padding:4px 8px;
    font-size:0.7rem;
    margin-top:5px;
}

/* WEEK HEADER */
.row.fw-bold{
    background:white;
    border-radius:10px;
    padding:8px 0;
}

/* ANNOUNCEMENT CARD STYLE */
.announcement-card{
    background:white;
    border-radius:20px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.3s;
    position:relative;
    overflow:hidden;
}

.announcement-card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:6px;
    height:100%;
    background:linear-gradient(#e84393,#fd79a8);
}

.announcement-card:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 40px rgba(232,67,147,0.3);
}

.announcement-card h6{
    font-weight:700;
    color:#d63384;
}

.announcement-card small{
    color:#888;
}

</style>
</head>

<body>
<?php include('header.php'); ?>
<!-- MAIN CONTENT -->

<h2 class="text-center">Announcements</h2>

<!-- CALENDAR -->
<div class="notice-card bg-light mb-4">
  <div class="card-icon">
    <i class="fa-solid fa-calendar-days"></i>
  </div>

  <div class="w-100">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <button class="btn btn-outline-secondary btn-sm" onclick="changeMonth(-1)">
        <i class="fa fa-chevron-left"></i>
      </button>
      <h5 id="monthYear" class="mb-0"></h5>
      <button class="btn btn-outline-secondary btn-sm" onclick="changeMonth(1)">
        <i class="fa fa-chevron-right"></i>
      </button>
    </div>

    <!-- WEEK DAYS -->
    <div class="row text-center fw-bold border-bottom pb-2">
      <div class="col border-end">Sun</div>
      <div class="col border-end">Mon</div>
      <div class="col border-end">Tue</div>
      <div class="col border-end">Wed</div>
      <div class="col border-end">Thu</div>
      <div class="col border-end">Fri</div>
      <div class="col">Sat</div>
    </div>

    <!-- CALENDAR GRID -->
    <div id="calendarGrid"></div>
  </div>
</div>

<!-- ANNOUNCEMENTS LIST -->
<div class="row" id="announcementsContainer"></div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let announcements = [
 {title:'Welcome Back!', content:'School opens from March 20 th.', type:'general', date:'2026-03-20'},
 {title:'Parent Meeting', content:'Meeting March 20th at 9AM.', type:'event', date:'2026-03-21'},
 {title:'Holiday Reminder', content:'School closed for New Year.', type:'reminder', date:'2026-04-12'},
 {title:'Art Competition', content:'Annual art competition.', type:'announcement', date:'2026-05-20'},
 {title:'Sports Day', content:'Wear sports uniform.', type:'event', date:'2026-05-25'},
 {title:'Fee Reminder', content:'Fee deadline Jan 15.', type:'reminder', date:'2026-04-15'}
];

const announcementsContainer = document.getElementById('announcementsContainer');
let currentDate = new Date();

function renderAnnouncements(filterDate=null){
 announcementsContainer.innerHTML='';
 let data = filterDate ? announcements.filter(a=>a.date===filterDate) : announcements;

 if(!data.length){
   announcementsContainer.innerHTML=`<div class="text-muted">No announcements</div>`;
   return;
 }

 data.forEach(a=>{
   announcementsContainer.innerHTML+=`
   <div class="col-md-6">
    <div class="notice-card bg-light">
      <div class="card-icon"><i class="fa fa-bullhorn"></i></div>
      <div>
        <h6>${a.title}</h6>
        <p class="small text-muted">${a.content}</p>
        <small>${a.date}</small>
      </div>
    </div>
   </div>`;
 });
}

function renderCalendar(){
 const grid = document.getElementById('calendarGrid');
 grid.innerHTML='';
 const year=currentDate.getFullYear();
 const month=currentDate.getMonth();

 document.getElementById('monthYear').textContent = currentDate.toLocaleString('default',{month:'long', year:'numeric'});

 const firstDay = new Date(year, month, 1).getDay();
 const daysInMonth = new Date(year, month + 1, 0).getDate();

 let weekRow = document.createElement('div');
 weekRow.className = 'row g-2 mb-2 text-center';

 // Add empty cells before first day
for(let i=0;i<firstDay;i++){
 let col = document.createElement('div');
 col.className='col';
 weekRow.appendChild(col);
}

for(let day=1; day<=daysInMonth; day++){
 let dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
 let events = announcements.filter(a=>a.date===dateStr);
 let col = document.createElement('div');
 col.className='col';

 let dayDiv = document.createElement('div');
 dayDiv.className = 'calendar-day' + (events.length?' has-event':'');
 dayDiv.innerHTML = `<small>${day}</small>` + events.map(e=>`<span class="event-badge">${e.title}</span>`).join('');
 dayDiv.onclick = ()=>renderAnnouncements(dateStr);

 col.appendChild(dayDiv);
 weekRow.appendChild(col);

 // If Saturday or last day, append week row
 if((firstDay + day)%7===0 || day===daysInMonth){
   grid.appendChild(weekRow);
   weekRow = document.createElement('div');
   weekRow.className='row g-2 mb-2 text-center';
 }
}
}

function changeMonth(step){
 currentDate.setMonth(currentDate.getMonth()+step);
 renderCalendar();
}

renderCalendar();
renderAnnouncements();
</script>
<?php include('footer.php'); ?>
</body>
</html>

