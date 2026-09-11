<?php
$conn = mysqli_connect("localhost","root","","lab_system");

if(!$conn){
    die("Connection Failed");
}

$id = isset($_GET['id']) ? $_GET['id'] : '';

$query = "SELECT * FROM students WHERE id='$id'";
$result = mysqli_query($conn,$query);


$row = mysqli_fetch_assoc($result);

if(!$row){
    die("Student not found");
}

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $batch = $_POST['batch'];
    $phone = $_POST['phone'];

    $update = "UPDATE students SET
    name='$name',
    email='$email',
    course='$course',
    batch='$batch',
    phone='$phone'
    WHERE id='$id'";

    $run = mysqli_query($conn,$update);

    if($run){
        header("location:view_student.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Student</title>
<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

<div class="card">

<h2>Edit Student</h2>

<form method="POST">

<input type="text" name="name"
value="<?php echo $row['name']; ?>">

<input type="email" name="email"
value="<?php echo $row['email']; ?>">

<input type="text" name="course"
value="<?php echo $row['course']; ?>">

<input type="text" name="batch"
value="<?php echo $row['batch']; ?>">

<input type="text" name="phone"
value="<?php echo $row['phone']; ?>">


<button type="submit" name="update"></button>

</form>

</div>

</div>
<style>
    body{
    background-color: #eef2f7;
    font-family: Arial, sans-serif;
}

.container{
    width: 40%;
    margin: 50px auto;
}

.edit-box{
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #ccc;
}

h2{
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}

input{
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

button{
    width: 100%;
    padding: 12px;
    background-color: #28a745;
    border: none;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

button:hover{
    background-color: #1e7e34;
}
</style>
</body>
</html>