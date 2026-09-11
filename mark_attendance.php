<?php

$conn = mysqli_connect("localhost","root","","lab_system");

if(!$conn){
    die("Connection Failed");
}

if(isset($_POST['submit'])){

    $student_id = $_POST['student_id'];
    $date = $_POST['date'];
    $status = $_POST['status'];

    $query = "INSERT INTO attendance(student_id,date,status)
              VALUES('$student_id','$date','$status')";

    $run = mysqli_query($conn,$query);

    if($run){
        echo "<script>alert('Attendance Marked Successfully')</script>";
    }
}

$students = mysqli_query($conn,"SELECT * FROM students");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Mark Attendance</h2>

<form method="POST">

    <label>Student</label><br>

    <select name="student_id" required>

        <option value="">Select Student</option>

        <?php while($row = mysqli_fetch_assoc($students)){ ?>

            <option value=>
                <?php echo $row['name']; ?>
            </option>

        <?php } ?>

    </select>

    <br><br>

    <label>Date</label><br>

    <input type="date" name="date" required>

    <br><br>

    <label>Status</label><br>

    <select name="status" required>
        <option value="Present">Present</option>
        <option value="Absent">Absent</option>
    </select>

    <br><br>

  <a href="dashboard.php">  <button type="submit" name="submit">
        Mark Attendance
    </button></a>

</form>

</body>
</html>