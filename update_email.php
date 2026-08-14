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
$new_email = trim($_POST['new_email'] ?? '');

$current_password = $_POST['current_password'] ?? '';


// Empty Check
if(empty($new_email) || empty($current_password)){

    $_SESSION['profile_error'] =
        "Gmail and current password are required.";

    header("Location: admin_profile.php");
    exit();

}


// Valid Email Check
if(!filter_var($new_email, FILTER_VALIDATE_EMAIL)){

    $_SESSION['profile_error'] =
        "Please enter a valid Gmail / Email.";

    header("Location: admin_profile.php");
    exit();

}


// Get Current Admin
$result = mysqli_query(
    $conn,
    "SELECT email, password
     FROM admins
     WHERE id='$admin_id'
     LIMIT 1"
);


if(mysqli_num_rows($result) != 1){

    $_SESSION['profile_error'] =
        "Admin account not found.";

    header("Location: admin_profile.php");
    exit();

}


$admin = mysqli_fetch_assoc($result);


// Check Current Password
if(!password_verify(
    $current_password,
    $admin['password']
)){

    $_SESSION['profile_error'] =
        "Current password is incorrect. Gmail was not changed.";

    header("Location: admin_profile.php");
    exit();

}


// Check Same Email
if(strtolower($new_email) == strtolower($admin['email'])){

    $_SESSION['profile_error'] =
        "This Gmail is already your current Gmail.";

    header("Location: admin_profile.php");
    exit();

}


// Check Email Already Used
$email_check = mysqli_query(
    $conn,
    "SELECT id
     FROM admins
     WHERE email='$new_email'
     AND id!='$admin_id'
     LIMIT 1"
);


if(mysqli_num_rows($email_check) > 0){

    $_SESSION['profile_error'] =
        "This Gmail is already registered.";

    header("Location: admin_profile.php");
    exit();

}


// Update Gmail
$update = mysqli_query(
    $conn,
    "UPDATE admins
     SET email='$new_email'
     WHERE id='$admin_id'"
);


if($update){

    $_SESSION['profile_success'] =
        "Gmail updated successfully.";

}else{

    $_SESSION['profile_error'] =
        "Gmail update failed.";

}


header("Location: admin_profile.php");

exit();

?>