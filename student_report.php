<?php

$conn = mysqli_connect("localhost","root","","lab_system");

$query = "SELECT * FROM students";
$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>
<title>Student Report</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Student Report</h2>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Batch</th>
<th>Phone</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['batch']; ?></td>
<td><?php echo $row['phone']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>