<?php
session_start();
include("db.php");

// =========================
// Login Check
// =========================
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit();
}

$message="";
$message_type="";

// =========================
// Issue Book
// =========================
if(isset($_POST['issue_book'])){

    $book_id=(int)$_POST['book_id'];
    $student_id=(int)$_POST['student_id'];
   $return_date = date("Y-m-d", strtotime("+7 days"));
    $issue_date=date("Y-m-d");

    // Check Book
    $book=mysqli_query($conn,"SELECT * FROM books WHERE id='$book_id'");
    $bookData=mysqli_fetch_assoc($book);

    if($bookData['available_quantity']<=0){

        $message="Book is not available.";
        $message_type="danger";

    }else{

        mysqli_query($conn,"
        INSERT INTO issued_books
        (
        book_id,
        student_id,
        issue_date,
        return_date,
        status
        )
        VALUES
        (
        '$book_id',
        '$student_id',
        '$issue_date',
        '$return_date',
        'issued'
        )
        ");

        mysqli_query($conn,"
        UPDATE books
        SET available_quantity=available_quantity-1
        WHERE id='$book_id'
        ");

        $message="Book Issued Successfully.";
        $message_type="success";

    }

}

// Students
$students=mysqli_query($conn,"
SELECT *
FROM students
ORDER BY name ASC
");

// Available Books Only
$books=mysqli_query($conn,"
SELECT *
FROM books
WHERE available_quantity>0
ORDER BY title ASC
");
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Issue Book</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">

<h3>Library LMS</h3>

<a href="dashboard.php">
<i class="bi bi-speedometer2"></i>
Dashboard
</a>

<a href="add_book.php">
<i class="bi bi-book"></i>
Add Book
</a>

<a href="manage_books.php">
<i class="bi bi-journal-bookmark-fill"></i>
Manage Books
</a>

<a href="add_student.php">
<i class="bi bi-people-fill"></i>
Add Student
</a>

<a href="manage_students.php">
<i class="bi bi-person-lines-fill"></i>
Manage Students
</a>

<a href="issue_book.php" class="bg-primary">
<i class="bi bi-box-arrow-up-right"></i>
Issue Book
</a>

<a href="return_book.php">
<i class="bi bi-arrow-return-left"></i>
Return Book
</a>

<a href="reports.php">
<i class="bi bi-file-earmark-text"></i>
Reports
</a>

<a href="logout.php" class="text-danger">
<i class="bi bi-box-arrow-right"></i>
Logout
</a>

</div>

<div class="main">

<nav class="navbar navbar-expand-lg bg-white shadow-sm">

<div class="container-fluid">

<button class="btn btn-primary menu-btn" onclick="toggleMenu()">
☰
</button>

<span class="navbar-brand fw-bold">

Issue Book

</span>

<div class="ms-auto">

Welcome,

<b><?php echo $_SESSION['admin_name']; ?></b>

</div>

</div>

</nav>

<div class="content">

<div class="card">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

Issue Book To Student

</h4>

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

<label class="form-label">
Select Student
</label>

<select
name="student_id"
class="form-select"
required>

<option value="">
-- Select Student --
</option>

<?php
while($student=mysqli_fetch_assoc($students)){
?>

<option value="<?php echo $student['id']; ?>">

<?php
echo $student['name']." (".$student['email'].")";
?>

</option>

<?php
}
?>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Select Book
</label>

<select
name="book_id"
class="form-select"
required>

<option value="">
-- Select Book --
</option>

<?php
while($book=mysqli_fetch_assoc($books)){
?>

<option value="<?php echo $book['id']; ?>">

<?php
echo $book['title']." | Available : ".$book['available_quantity'];
?>

</option>

<?php
}
?>

</select>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Issue Date
</label>

<input
type="date"
class="form-control"
value="<?php echo date('Y-m-d'); ?>"
readonly>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Return Date
</label>

<input
type="date"
class="form-control"
value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>"
readonly>
</div>

</div>

<div class="mt-3">

<button
type="submit"
name="issue_book"
class="btn btn-primary">

<i class="bi bi-box-arrow-up-right"></i>
Issue Book

</button>

<a
href="dashboard.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>
Back to Dashboard

</a>

<a
href="return_book.php"
class="btn btn-success">

<i class="bi bi-arrow-return-left"></i>
Return Book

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