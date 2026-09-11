<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "lab_system";

$conn = mysqli_connect($host, $user, $password, $database);



if(isset($_POST['submit'])){

    $lab_name = $_POST['lab_name'];
    $capacity = $_POST['capacity'];
    $location = $_POST['location'];

    $query = "INSERT INTO labs(lab_name,capacity,location)
              VALUES('$lab_name','$capacity','$location')";

    $result = mysqli_query($conn,$query);

    if($result){
       header("location:view_labs.php");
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

<h2>Add Lab</h2>

<form method="POST">

<input type="text"
name="lab_name"
placeholder="Enter Lab Name"
required>

<input type="number"
name="capacity"
placeholder="Enter Capacity"
required>

<input type="text"
name="location"
placeholder="Enter Location"
required>

<button type="submit" name="submit">
Add Lab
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