<?php
$conn = mysqli_connect("localhost","root","","lab_system");

if(!$conn){
    die("Connection Failed");
}
if(isset($_GET['id'])){

    $id = $_GET['id'];

    $delete = "DELETE FROM students WHERE id='$id'";

    $run = mysqli_query($conn, $delete);

    if($run){

        header("Location:view_students.php");
        exit();
        

    } else {

        echo "Delete Failed";

    }

} else {

    echo "Invalid ID";

}
?>