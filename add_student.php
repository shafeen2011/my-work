<?php


$conn = mysqli_connect("localhost","root","","lab_system");

if(!$conn){
    die("Connection Failed");
}

?>
<?php

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $batch = $_POST['batch'];
    $phone = $_POST['phone'];

    $query = "INSERT INTO `Students` (name,email,course,batch,phone)
              VALUES('$name','$email','$course','$batch','$phone')";

    $result = mysqli_query($conn,$query);

    if($result){
      
        header("location:view_students.php");
    
    }
    else{
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Student</h2>

<form method="POST">

    <input type="text" name="name" placeholder="Enter Name" required>
    <br><br>

    <input type="email" name="email" placeholder="Enter Email" required>
    <br><br>

    <input type="text" name="course" placeholder="Enter Course" required>
    <br><br>

    <input type="text" name="batch" placeholder="Enter Batch" required>
    <br><br>

    <input type="text" name="phone" placeholder="Enter Phone" required>
    <br><br>

    <button type="submit" name="submit">Add Student</button>

</form>

<style>
  body{
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0;
}

.container{
    width: 80%;
    margin: auto;
    margin-top: 40px;
}

h2{
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

form{
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #ccc;
}

input{
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

button{
    background-color: #007bff;
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

button:hover{
    background-color: #0056b3;
}

table{
    width: 100%;
    border-collapse: collapse;
    background: white;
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
    color: #007bff;
    font-weight: bold;
}

a:hover{
    color: #0056b3;
}

.card{
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #ccc;
    margin-bottom: 20px;
}
</style>


</body>
</html>