<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","lab_system");

$students = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM students"));
$labs = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM labs"));
$systems = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM systems"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lab Automation Dashboard</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            background:#f4f6f9;
        }

        /* SIDEBAR */

        .sidebar{
            width:250px;
            height:100vh;
            background:#1e293b;
            position:fixed;
            left:0;
            top:0;
            overflow:auto;
        }

        .logo{
            color:white;
            text-align:center;
            padding:25px;
            font-size:22px;
            font-weight:bold;
            border-bottom:1px solid #334155;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px 25px;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:#334155;
            padding-left:35px;
        }

        /* MAIN */

        .main{
            margin-left:250px;
            padding:25px;
        }

        .topbar{
            background:white;
            padding:15px 25px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .welcome{
            font-size:18px;
            font-weight:bold;
        }

        /* CARDS */

        .cards{
            margin-top:30px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card h3{
            color:#555;
            margin-bottom:10px;
        }

        .card h1{
            color:#2563eb;
            font-size:40px;
        }

        /* QUICK LINKS */

        .quick-links{
            margin-top:40px;
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        .quick-links h2{
            margin-bottom:20px;
        }

        .links{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
            gap:15px;
        }

        .links a{
            text-decoration:none;
            background:#2563eb;
            color:white;
            text-align:center;
            padding:15px;
            border-radius:10px;
            transition:0.3s;
        }

        .links a:hover{
            background:#1d4ed8;
        }

    </style>

</head>
<body>

<div class="sidebar">

    <div class="logo">
        LAB SYSTEM
    </div>

    <a href="dashboard.php">🏠 Dashboard</a>

    <a href="add_student.php">👨‍🎓 Add Student</a>

    <a href="view_students.php">📋 View Students</a>

    <a href="add_lab.php">🖥 Add Lab</a>

    <a href="view_labs.php">🏢 View Labs</a>

    <a href="add_system.php">💻 Add System</a>

    <a href="view_systems.php">🖥 View Systems</a>

    <a href="mark_attendance.php">📝 Attendance</a>

    <a href="allocate_system.php">🔗 Allocate System</a>

    <a href="student_report.php">📊 Reports</a>

    <a href="logout.php">🚪 Logout</a>

</div>

<div class="main">

    <div class="topbar">

        <div class="welcome">
            Welcome, <?php echo $_SESSION['user']; ?>
        </div>

        <div>
            Lab Automation System
        </div>

    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Students</h3>
            <h1><?php echo $students['total']; ?></h1>
        </div>

        <div class="card">
            <h3>Total Labs</h3>
            <h1><?php echo $labs['total']; ?></h1>
        </div>

        <div class="card">
            <h3>Total Systems</h3>
            <h1><?php echo $systems['total']; ?></h1>
        </div>

    </div>

    <div class="quick-links">

        <h2>Quick Access</h2>

        <div class="links">

            <a href="add_student.php">Add Student</a>

            <a href="add_lab.php">Add Lab</a>

            <a href="add_system.php">Add System</a>

            <a href="mark_attendance.php">Attendance</a>

        </div>

    </div>

</div>

</body>
</html>