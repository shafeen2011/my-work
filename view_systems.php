<?php

$conn = mysqli_connect("localhost","root","","lab_system");

if(!$conn){
    die("Connection Failed");
}

$query = "SELECT * FROM systems";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>
    <title>View Systems</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
        }

        h2{
            text-align:center;
        }

        table{
            width:90%;
            margin:auto;
            border-collapse:collapse;
            background:white;
        }

        th{
            background:#007bff;
            color:white;
            padding:12px;
        }

        td{
            padding:10px;
            text-align:center;
            border:1px solid #ddd;
        }

        a{
            text-decoration:none;
            font-weight:bold;
        }

        .edit{
            color:green;
        }

        .delete{
            color:red;
        }
    </style>

</head>
<body>

<h2>Systems List</h2>

<table>

<tr>
    <th>ID</th>
    <th>System No</th>
    <th>Lab ID</th>
    <th>Status</th>
    <th>Edit</th>
    <th>Delete</th>
</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['system_id']; ?></td>

<td><?php echo $row['system_no']; ?></td>

<td><?php echo $row['lab_id']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>
<a class="edit"
href="edit_system.php?system_id=<?php echo $row['system_id']; ?>">
Edit
</a>
</td>

<td>
<a class="delete"
href="delete_system.php?system_id=<?php echo $row['system_id']; ?>">
Delete
</a>
</td>

</tr>

<?php
}
?>

</table>

</body>
</html>