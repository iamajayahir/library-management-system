<?php
session_start();
include("db.php");

// Login Check
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit();
}

// Check Student ID
if(!isset($_GET['id'])){
    header("Location: manage_students.php");
    exit();
}

$id = (int)$_GET['id'];

$getStudent = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");

if(mysqli_num_rows($getStudent)==0){
    header("Location: manage_students.php");
    exit();
}

$student = mysqli_fetch_assoc($getStudent);

$message = "";
$message_type = "";

if(isset($_POST['update_student'])){

    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));

    $check = mysqli_query($conn,"
        SELECT id
        FROM students
        WHERE email='$email'
        AND id!='$id'
    ");

    if(mysqli_num_rows($check) > 0){

        $message = "Email already exists.";
        $message_type = "danger";

    }else{

        $update = mysqli_query($conn,"
            UPDATE students SET
            name='$name',
            email='$email',
            phone='$phone'
            WHERE id='$id'
        ");

        if($update){

            $message = "Student Updated Successfully.";
            $message_type = "success";

            $getStudent = mysqli_query($conn,"SELECT * FROM students WHERE id='$id'");
            $student = mysqli_fetch_assoc($getStudent);

        }else{

            $message = "Failed to Update Student.";
            $message_type = "danger";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Student</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">
</style>

</head>

<body>

<div class="sidebar">

<h3>Library LMS</h3>

<a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

<a href="add_book.php"><i class="bi bi-book"></i> Add Book</a>

<a href="manage_books.php"><i class="bi bi-journal-bookmark-fill"></i> Manage Books</a>

<a href="add_student.php"><i class="bi bi-people-fill"></i> Add Student</a>

<a href="manage_students.php" class="bg-primary"><i class="bi bi-person-lines-fill"></i> Manage Students</a>

<a href="issue_book.php"><i class="bi bi-box-arrow-up-right"></i> Issue Book</a>

<a href="return_book.php"><i class="bi bi-arrow-return-left"></i> Return Book</a>

<a href="reports.php"><i class="bi bi-file-earmark-text"></i> Reports</a>

<a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>

</div>

<div class="main">

<nav class="navbar navbar-expand-lg bg-white shadow-sm">

<div class="container-fluid">

<button class="btn btn-primary menu-btn" onclick="toggleMenu()">
☰
</button>

<span class="navbar-brand fw-bold">
Edit Student
</span>

<div class="ms-auto">
Welcome,
<b><?php echo $_SESSION['admin_name']; ?></b>
</div>

</div>

</nav>

<div class="content">

<div class="card">

<div class="card-header bg-warning">

<h4 class="mb-0">Edit Student Details</h4>

</div>

<div class="card-body">

<?php
if($message!=""){
?>

<div class="alert alert-<?php echo $message_type; ?>">
<?php echo $message; ?>
</div>

<?php
}
?>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">Student Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($student['name']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Email Address
</label>

<input
type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars($student['email']); ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Phone Number
</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo htmlspecialchars($student['phone']); ?>"
maxlength="15"
required>

</div>

</div>

<div class="mt-3">

<button
type="submit"
name="update_student"
class="btn btn-success">

<i class="bi bi-check-circle"></i>
Update Student

</button>

<a
href="manage_students.php"
class="btn btn-primary">

<i class="bi bi-people-fill"></i>
Manage Students

</a>

<a
href="dashboard.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>
Back to Dashboard

</a>

</div>

</form>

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