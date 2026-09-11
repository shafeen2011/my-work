<?php

$conn = mysqli_connect("localhost","root","","lab_system");

$id = $_GET['id'];

$query = "SELECT * FROM labs WHERE lab_id='$id'";
$result = mysqli_query($conn,$query);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $lab_name = $_POST['lab_name'];
    $capacity = $_POST['capacity'];
    $location = $_POST['location'];

    $update = "UPDATE labs SET
                lab_name='$lab_name',
                capacity='$capacity',
                location='$location'
                WHERE lab_id='$id'";

    $run = mysqli_query($conn,$update);

    if($run){
        header("Location: view_labs.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Lab</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Lab</h2>

<form method="POST">

    <input type="text"
           name="lab_name"
           value="<?php echo $row['lab_name']; ?>"
           required>

    <br><br>

    <input type="number"
           name="capacity"
           value="<?php echo $row['capacity']; ?>"
           required>

    <br><br>

    <input type="text"
           name="location"
           value="<?php echo $row['location']; ?>"
           required>

    <br><br>

    <button type="submit" name="update">
        Update Lab
    </button>

</form>

</body>
</html>