<?php

$conn = mysqli_connect("localhost","root","","lab_system");

if(!$conn){
    die("Connection Failed");
}

if(isset($_GET['system_id'])){

    $id = $_GET['system_id'];

    $delete = "DELETE FROM systems WHERE system_id='$id'";

    $run = mysqli_query($conn,$delete);

    if($run){

        header("Location: view_systems.php");
        exit();

    }else{

        echo "Delete Failed";

    }

}else{

    echo "Invalid ID";

}
?>