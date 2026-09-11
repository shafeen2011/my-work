<?php

$conn = mysqli_connect("localhost","root","","lab_system");

if(!$conn){
    die("Connection Failed");
}

$id = $_GET['system_id'];

$query = "SELECT * FROM systems WHERE system_id='$id'";
$result = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $system_no = $_POST['system_no'];
    $lab_id = $_POST['lab_id'];
    $status = $_POST['status'];

    $update = "UPDATE systems SET
                system_no='$system_no',
                lab_id='$lab_id',
                status='$status'
                WHERE system_id='$id'";

    $run = mysqli_query($conn,$update);

    if($run){

        header("Location: view_systems.php");
        exit();

    }else{

        echo "Update Failed";

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit System</h2>

<form method="POST">

    <label>System Number</label>
    <br>
    <input type="text"
           name="system_no"
           value="<?php echo $row['system_no']; ?>"
           required>
    <br><br>

    <label>Lab ID</label>
    <br>
    <input type="number"
           name="lab_id"
           value="<?php echo $row['lab_id']; ?>"
           required>
    <br><br>

    <label>Status</label>
    <br>
    <input type="text"
           name="status"
           value="<?php echo $row['status']; ?>"
           required>
    <br><br>

    <button type="submit" name="update">
        Update System
    </button>

</form>

</body>
</html>