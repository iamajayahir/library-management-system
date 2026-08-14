<?php

session_start();

include("db.php");


// Login Check
if(!isset($_SESSION['admin_id'])){

    header("Location: index.php");
    exit();

}


$admin_id = $_SESSION['admin_id'];


// Form Data
$current_password = $_POST['current_password'] ?? '';

$new_password = $_POST['new_password'] ?? '';

$confirm_password = $_POST['confirm_password'] ?? '';


// Empty Check
if(
    empty($current_password) ||
    empty($new_password) ||
    empty($confirm_password)
){

    $_SESSION['profile_error'] = "All password fields are required.";

    header("Location: admin_profile.php");

    exit();

}


// New Password Match
if($new_password !== $confirm_password){

    $_SESSION['profile_error'] = "New password and confirm password do not match.";

    header("Location: admin_profile.php");

    exit();

}


// Minimum Password Length
if(strlen($new_password) < 6){

    $_SESSION['profile_error'] = "New password must be at least 6 characters.";

    header("Location: admin_profile.php");

    exit();

}


// Get Admin Password
$query = mysqli_query(
    $conn,
    "SELECT password FROM admins WHERE id='$admin_id'"
);


if(mysqli_num_rows($query) != 1){

    $_SESSION['profile_error'] = "Admin account not found.";

    header("Location: admin_profile.php");

    exit();

}


$admin = mysqli_fetch_assoc($query);

$db_password = $admin['password'];


// Check Current Password
if(
    !password_verify($current_password, $db_password)
){

    $_SESSION['profile_error'] = "Current password is incorrect.";

    header("Location: admin_profile.php");

    exit();

}


// Hash New Password
$hashed_password = password_hash(
    $new_password,
    PASSWORD_DEFAULT
);


// Update Password
$update = mysqli_query(
    $conn,
    "UPDATE admins
     SET password='$hashed_password'
     WHERE id='$admin_id'"
);


if($update){

    // पुराना login session खत्म करें
    session_unset();
    session_destroy();

    // Login page पर भेजें
    header("Location: index.php?password_changed=1");
    exit();

}else{

    $_SESSION['profile_error'] =
        "Password update failed.";

    header("Location: admin_profile.php");
    exit();

}
?>