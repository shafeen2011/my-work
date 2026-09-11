<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "lab_system";

$conn = mysqli_connect($host, $user, $password, $database);



if(isset($_POST['submit'])){

    $lab_id = $_POST['lab_id'];
    $system_no = $_POST['system_no'];
    $status = $_POST['status'];

    $query = "INSERT INTO systems(lab_id,system_no,status)
              VALUES('$lab_id','$system_no','$status')";

    $result = mysqli_query($conn,$query);

    if($result){
       header("location:view_systems.php");
    }
    else{
        echo "Error";
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Lab</title>
<link rel="stylesheet" href="style.css">

<link rel="stylesheet" href="../assets/css/add_lab.css">

</head>
<body>

<div class="container">

<div class="lab-box">

<h2>Add System</h2>

<form method="POST">

<input type="text"
name="lab_id"
placeholder="Enter Lab Id"
required>

<input type="number"
name="system_no"
placeholder="Enter System Number"
required>

<input type="text"
name="status"
placeholder="Enter Status"
required>

<button type="submit" name="submit">
Add System
</button>

</form>

</div>

</div>
<style>
    body{
    background-color: #f4f6f9;
    font-family: Arial, sans-serif;
}

.container{
    width: 40%;
    margin: 50px auto;
}

.lab-box{
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #ccc;
}

h2{
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

input{
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button{
    width: 100%;
    padding: 12px;
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover{
    background-color: #1e7e34;
}
</style>
</body>
</html>