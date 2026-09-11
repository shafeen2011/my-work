<?php

$conn = mysqli_connect("localhost","root","","lab_system");

if(!$conn){
    die("Connection Failed");
}


$query = "SELECT * FROM Labs";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Students List</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['lab_id']; ?></td>
<td><?php echo $row['lab_name']; ?></td>
<td><?php echo $row['capacity']; ?></td>
<td><?php echo $row['location']; ?></td>


<td>
<a href="edit_lab.php?id=<?php echo $row['lab_id']; ?>">
Edit
</a>
</td>

<td>
<a href="delete_lab.php?id=<?php echo $row['lab_id']; ?>"
onclick="return confirm('Are you sure?')">

Delete
</a>
</td>

</tr>

<?php
}
?>

</table>


<style>
    body{
    background-color: #f4f6f9;
    font-family: Arial, sans-serif;
}

.container{
    width: 90%;
    margin: 40px auto;
}

h2{
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

table{
    width: 100%;
    border-collapse: collapse;
    background-color: white;
    box-shadow: 0px 0px 10px #ccc;
}

table th{
    background-color: #007bff;
    color: white;
    padding: 12px;
}

table td{
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

a{
    text-decoration: none;
    font-weight: bold;
}

.edit-btn{
    color: green;
}

.delete-btn{
    color: red;
}
</style>

</body>
</html>