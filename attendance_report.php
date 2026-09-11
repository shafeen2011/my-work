<?php

$conn = mysqli_connect("localhost","root","","lab_system");

$query = "
SELECT attendance.*, students.name
FROM attendance
JOIN students
ON attendance.student_id = students.student_id
";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Report</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Attendance Report</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Student Name</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['attendance_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['date']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</body>
</html>