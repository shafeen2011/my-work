<?php

$conn = mysqli_connect("localhost","root","","lab_system");

$id = $_GET['id'];

$query = "DELETE FROM labs WHERE lab_id='$id'";

$result = mysqli_query($conn,$query);

if($result){
    header("Location: view_labs.php");
    exit();
}

?>