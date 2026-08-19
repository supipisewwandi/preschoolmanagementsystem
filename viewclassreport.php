<?php
include "dbconnect.php";

// Optional: filter by class or date
$classFilter = isset($_GET['class']) ? $_GET['class'] : '';
$dateFilter = isset($_GET['date']) ? $_GET['date'] : '';

$query = "SELECT * FROM daily_class_report WHERE 1=1";

if ($classFilter != '') {
    $query .= " AND class = '". $conn->real_escape_string($classFilter) ."'";
}

if ($dateFilter != '') {
    $query .= " AND report_date = '". $conn->real_escape_string($dateFilter) ."'";
}

$query .= " ORDER BY report_date DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Daily Class Reports</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
<h3 class="mb-3">Daily Class Reports</h3>

<!-- Filter Form -->
<form method="get" class="row g-2 mb-3">
  <div class="col-auto">
    <select name="class" class="form-select">
      <option value="">All Classes</option>
      <option value="Rose" <?= ($classFilter=="Rose")?"selected":"" ?>>Rose</option>
      <option value="Lily" <?= ($classFilter=="Lily")?"selected":"" ?>>Lily</option>
      <option value="Orchid" <?= ($classFilter=="Orchid")?"selected":"" ?>>Orchid</option>
      <option value="Tulip" <?= ($classFilter=="Tulip")?"selected":"" ?>>Tulip</option>
    </select>
  </div>
  <div class="col-auto">
    <input type="date" name="date" class="form-control" value="<?= $dateFilter ?>">
  </div>
  <div class="col-auto">
    <button type="submit" class="btn btn-primary">Filter</button>
  </div>
</form>

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>#</th>
      <th>Class</th>
      <th>Date</th>
      <th>Present</th>
      <th>Absent</th>
      <th>Activities</th>
      <th>Remarks</th>
    </tr>
  </thead>
  <tbody>
    <?php
    if($result->num_rows > 0){
        $i = 1;
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>".$i++."</td>
                    <td>".$row['class']."</td>
                    <td>".$row['report_date']."</td>
                    <td>".$row['present']."</td>
                    <td>".$row['absent']."</td>
                    <td>".$row['activities']."</td>
                    <td>".$row['remarks']."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='8' class='text-center'>No reports found</td></tr>";
    }
    ?>
  </tbody>
</table>
</div>
</body>
</html>