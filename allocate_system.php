<?php

$conn = mysqli_connect("localhost","root","","lab_system");

if(isset($_POST['submit'])){

    $student_id = $_POST['student_id'];
    $system_id = $_POST['system_id'];
    $allocation_date = $_POST['allocation_date'];

    $query = "INSERT INTO allocation(student_id,system_id,allocation_date)
              VALUES('$student_id','$system_id','$allocation_date')";

    $run = mysqli_query($conn,$query);

    if($run){
        echo "<script>alert('System Allocated Successfully')</script>";
    }
}

$students = mysqli_query($conn,"SELECT * FROM students");
$systems = mysqli_query($conn,"SELECT * FROM systems");

?>

<!DOCTYPE html>
<html>
<head>
<title>Allocate System</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Allocate System</h2>

<form method="POST">

<label>Student</label><br>

<select name="student_id" required>

<option value="">Select Student</option>

<?php while($student = mysqli_fetch_assoc($students)){ ?>

<option value=>
<?php echo $student['name']; ?>
</option>

<?php } ?>

</select>

<br><br>

<label>System</label><br>

<select name="system_id" required>

<option value="">Select System</option>

<?php while($system = mysqli_fetch_assoc($systems)){ ?>

<option value="<?php echo $system['system_id']; ?>">
<?php echo $system['system_no']; ?>
</option>

<?php } ?>

</select>

<br><br>

<label>Allocation Date</label><br>

<input type="date" name="allocation_date" required>

<br><br>

<button type="submit" name="submit">
Allocate System
</button>

</form>

</body>
</html>