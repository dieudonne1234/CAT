<?php

session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}

 include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>Online Fire Reporting System</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Online Fire Reporting System</h1>

<h2>Report Fire Incident</h2>

<form action="submit_report.php" method="POST">

<label>Full Name</label>
<input type="text" name="name" required>

<label>Location</label>
<input type="text" name="location" required>

<label>Fire Type</label>
<select name="fire_type">
<option>Forest Fire</option>
<option>Building Fire</option>
<option>Vehicle Fire</option>
<option>Electrical Fire</option>
<option>Chemical Fire</option>
<option>Explosion</option>
</select>

<label>Description</label>
<textarea name="description"></textarea>

<button type="submit">Submit Report</button>

</form>

<hr>

<h2>Fire Reports</h2>

<table border="1">
<tr>
<th>Name</th>
<th>Location</th>
<th>Type</th>
<th>Description</th>
<th>Date</th>
</tr>

<?php

$query = "SELECT * FROM reports ORDER BY report_date DESC";
$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){

echo "<tr>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['location']."</td>";
echo "<td>".$row['fire_type']."</td>";
echo "<td>".$row['description']."</td>";
echo "<td>".$row['report_date']."</td>";
echo "</tr>";

}

?>

</table>

</body>
</html>