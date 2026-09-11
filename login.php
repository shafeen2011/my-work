<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "lab_system";

$conn = mysqli_connect($host,$user,$password,$database);

if(!$conn){
    die("Connection Failed");
}
?>

<?php


if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM lab_login WHERE email='$email'");

    if(mysqli_num_rows($query) == 1){

        $row = mysqli_fetch_assoc($query);

        if($password == $row['password']){

            $_SESSION['user'] = $row['fullname'];
header("Location: dashboard.php");
exit();

        }else{
            echo "<script>alert('Wrong Password');</script>";
        }

    }else{
        echo "<script>alert('User Not Found');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login </title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg,#00c6ff,#0072ff);
            overflow:hidden;
        }

        .container{
            width:850px;
            height:500px;
            background:white;
            border-radius:20px;
            overflow:hidden;
            display:flex;
            box-shadow:0 15px 35px rgba(0,0,0,0.3);
            animation:fadeIn 1s ease;
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:scale(0.8);
            }
            to{
                opacity:1;
                transform:scale(1);
            }
        }

        .left{
            width:50%;
            background:linear-gradient(135deg,#6a11cb,#2575fc);
            color:white;
            display:flex;
            justify-content:center;
            align-items:center;
            flex-direction:column;
            padding:40px;
        }

        .left h1{
            font-size:40px;
            margin-bottom:20px;
            animation:slideDown 1s ease;
        }

        .left p{
            text-align:center;
            line-height:25px;
        }

        @keyframes slideDown{
            from{
                transform:translateY(-50px);
                opacity:0;
            }
            to{
                transform:translateY(0);
                opacity:1;
            }
        }

        .right{
            width:50%;
            position:relative;
            overflow:hidden;
        }

        .form-box{
            position:absolute;
            width:100%;
            height:100%;
            padding:50px;
            transition:0.5s;
        }

        h2{
            text-align:center;
            margin-bottom:30px;
            color:#333;
        }

        input{
            width:100%;
            padding:15px;
            margin:10px 0;
            border:none;
            outline:none;
            background:#f1f1f1;
            border-radius:10px;
            transition:0.3s;
        }

        input:focus{
            background:#e0e0e0;
            transform:scale(1.03);
        }

        button{
            width:100%;
            padding:15px;
            border:none;
            background:#2575fc;
            color:white;
            border-radius:10px;
            cursor:pointer;
            font-size:16px;
            transition:0.3s;
            margin-top:10px;
        }

        button:hover{
            background:#6a11cb;
            transform:translateY(-3px);
        }

        .toggle-btn{
            background:none;
            color:#2575fc;
            margin-top:15px;
            cursor:pointer;
            border:none;
            font-weight:bold;
        }

        .message{
            text-align:center;
            margin-bottom:15px;
            color:green;
            font-weight:bold;
        }

        #signupForm{
            left:100%;
        }

        .right.active #loginForm{
            left:-100%;
        }

        .right.active #signupForm{
            left:0;
        }

    </style>
</head>
<body>

<div class="container">

    <div class="left">
        <h1>Welcome</h1>
        <p>
            Please Login to your account !
        </p>
    </div>

    <div class="right" id="formContainer">

        <!-- LOGIN FORM -->
        <div class="form-box" id="loginForm">

            <h2>Sign In</h2>

            <form method="POST">

                <input type="email" name="email" placeholder="Enter Email" required>

                <input type="password" name="password" placeholder="Enter Password" required>

                <button type="submit" name="login">Login</button>

            </form>

          

        </div>

      

<script>

    const formContainer = document.getElementById("formContainer");

    

    function showLogin(){
        formContainer.classList.remove("active");
    }

</script>

</body>
</html>