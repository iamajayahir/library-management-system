<?php
session_start();
include("db.php");

// Login Check
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit();
}

$message = "";
$message_type = "";

if(isset($_POST['save_book'])){

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $quantity = (int)$_POST['quantity'];

    $available_quantity = $quantity;
    $added_date = date("Y-m-d");

    $insert = mysqli_query($conn,"
        INSERT INTO books
        (
            title,
            author,
            category,
            isbn,
            quantity,
            available_quantity,
            added_date
        )
        VALUES
        (
            '$title',
            '$author',
            '$category',
            '$isbn',
            '$quantity',
            '$available_quantity',
            '$added_date'
        )
    ");

    if($insert){
        $message = "Book Added Successfully.";
        $message_type = "success";
    }else{
        $message = "Failed to Add Book.";
        $message_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Add Book</title>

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

<a href="add_book.php" class="bg-primary">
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

<a href="issue_book.php">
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
Add New Book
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

<h4 class="mb-0">Add Book</h4>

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
Book Title
</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Author
</label>

<input
type="text"
name="author"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Category
</label>

<input
type="text"
name="category"
class="form-control"
placeholder="Enter Category"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
ISBN Number
</label>

<input
type="text"
name="isbn"
class="form-control"
placeholder="Enter ISBN"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Quantity
</label>

<input
type="number"
name="quantity"
class="form-control"
min="1"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Available Quantity
</label>

<input
type="number"
class="form-control"
placeholder="Auto Generated"
readonly>

<small class="text-muted">
Available Quantity will be automatically equal to Quantity.
</small>

</div>

</div>

<div class="mt-3">

<button
type="submit"
name="save_book"
class="btn btn-primary">

<i class="bi bi-save"></i>
Save Book

</button>

<a
href="manage_books.php"
class="btn btn-success">

<i class="bi bi-table"></i>
Manage Books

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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleMenu(){
    document.querySelector(".sidebar").classList.toggle("active");
}
</script>
</body>

</html>