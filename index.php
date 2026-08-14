<?php

session_start();

include("db.php");


// अगर पहले से Login है
if(isset($_SESSION['admin_id'])){

    header("Location: dashboard.php");

    exit();

}


$error = "";


if(isset($_POST['login'])){


    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );


    $password = $_POST['password'];


    // केवल Email से Admin खोजें
    $sql = "
        SELECT *
        FROM admins
        WHERE email='$email'
        LIMIT 1
    ";


    $result = mysqli_query($conn,$sql);


    if(mysqli_num_rows($result) == 1){


        $row = mysqli_fetch_assoc($result);


        // Hashed Password Check
        if(password_verify($password,$row['password'])){


            $_SESSION['admin_id'] = $row['id'];

            $_SESSION['admin_name'] = $row['name'];


            header("Location: dashboard.php");

            exit();


        }else{

            $error = "Invalid Email or Password";

        }


    }else{

        $error = "Invalid Email or Password";

    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Library Management System - Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:linear-gradient(135deg,#0d6efd,#6610f2);

height:100vh;

display:flex;

justify-content:center;

align-items:center;

}

.card{

width:420px;

border:none;

border-radius:15px;

box-shadow:0 0 25px rgba(0,0,0,.25);

}

.card-header{

background:#0d6efd;

color:white;

text-align:center;

font-size:28px;

font-weight:bold;

padding:20px;

}

.btn-login{

width:100%;

font-size:18px;

}

</style>

</head>

<body>

<div class="card">

<div class="card-header">

Library Management System

<br>

<small style="font-size:16px;">Admin Login</small>

</div>

<div class="card-body">

<?php
if($error!=""){
?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php
}
?>

<form method="POST">

<div class="mb-3">

<label class="form-label">Email</label>

<input
type="email"
name="email"
class="form-control"
placeholder="Enter Email"
required>

</div>

<div class="mb-3">

<label class="form-label">Password</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Enter Password"
required>

</div>
<div class="d-grid">

<button
type="submit"
name="login"
class="btn btn-primary btn-login">

Login

</button>

</div>

</form>

<hr>

<div class="text-center">

<b>Library Management System</b>

<br>

<span class="text-muted">

Admin Panel

</span>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleMenu(){
    document.querySelector(".sidebar").classList.toggle("active");
}
</script>
</body>

</html>