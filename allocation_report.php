<?php

$conn = mysqli_connect("localhost","root","","lab_system");

$query = "
SELECT allocations.*,
students.name,
systems.system_no

FROM allocations

JOIN students
ON allocations.student_id = students.student_id

JOIN systems
ON allocations.system_id = systems.system_id
";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>
<title>Allocation Report</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Allocation Report</h2>

<table border="1" cellpadding="10">

<tr>
<th>ID</th>
<th>Student</th>
<th>System</th>
<th>Allocation Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['allocation_id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['system_no']; ?></td>
<td><?php echo $row['allocation_date']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>
