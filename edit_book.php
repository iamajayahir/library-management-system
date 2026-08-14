<?php
session_start();
include("db.php");

// Login Check
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit();
}

// Check Book ID
if(!isset($_GET['id'])){
    header("Location: manage_books.php");
    exit();
}

$id = (int)$_GET['id'];

$getBook = mysqli_query($conn,"SELECT * FROM books WHERE id='$id'");

if(mysqli_num_rows($getBook)==0){
    header("Location: manage_books.php");
    exit();
}

$book = mysqli_fetch_assoc($getBook);

$message = "";
$message_type = "";

if(isset($_POST['update_book'])){

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $author = mysqli_real_escape_string($conn,$_POST['author']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $isbn = mysqli_real_escape_string($conn,$_POST['isbn']);
    $quantity = (int)$_POST['quantity'];
    $available = (int)$_POST['available_quantity'];

    if($available > $quantity){
        $available = $quantity;
    }

    $update = mysqli_query($conn,"
    UPDATE books SET

    title='$title',
    author='$author',
    category='$category',
    isbn='$isbn',
    quantity='$quantity',
    available_quantity='$available'

    WHERE id='$id'
    ");

    if($update){

        $message="Book Updated Successfully";
        $message_type="success";

        $getBook=mysqli_query($conn,"SELECT * FROM books WHERE id='$id'");
        $book=mysqli_fetch_assoc($getBook);

    }else{

        $message="Failed to Update Book";
        $message_type="danger";

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Book</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">

<h3>Library LMS</h3>

<a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

<a href="add_book.php"><i class="bi bi-book"></i> Add Book</a>

<a href="manage_books.php" class="bg-primary"><i class="bi bi-journal-bookmark-fill"></i> Manage Books</a>

<a href="add_student.php"><i class="bi bi-people"></i> Add Student</a>

<a href="manage_students.php"><i class="bi bi-person-lines-fill"></i> Manage Students</a>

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

Edit Book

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

<h4 class="mb-0">Edit Book Details</h4>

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

<label class="form-label">Book Title</label>

<input
type="text"
name="title"
class="form-control"
value="<?php echo $book['title']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Author</label>

<input
type="text"
name="author"
class="form-control"
value="<?php echo $book['author']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Category</label>

<input
type="text"
name="category"
class="form-control"
value="<?php echo $book['category']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">ISBN</label>

<input
type="text"
name="isbn"
class="form-control"
value="<?php echo $book['isbn']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Total Quantity</label>

<input
type="number"
name="quantity"
class="form-control"
min="1"
value="<?php echo $book['quantity']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">Available Quantity</label>

<input
type="number"
name="available_quantity"
class="form-control"
min="0"
max="<?php echo $book['quantity']; ?>"
value="<?php echo $book['available_quantity']; ?>"
required>

</div>

</div>

<div class="mt-3">

<button
type="submit"
name="update_book"
class="btn btn-success">

<i class="bi bi-check-circle"></i>
Update Book

</button>

<a
href="manage_books.php"
class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>
Back

</a>

</div>

</form>

</div>

</div>

</div>
</div>

<script>

const quantityInput = document.querySelector('input[name="quantity"]');
const availableInput = document.querySelector('input[name="available_quantity"]');

quantityInput.addEventListener("input", function(){

    let qty = parseInt(this.value);

    if(isNaN(qty) || qty < 1){
        qty = 1;
    }

    availableInput.max = qty;

    if(parseInt(availableInput.value) > qty){
        availableInput.value = qty;
    }

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleMenu(){
    document.querySelector(".sidebar").classList.toggle("active");
}
</script>
</body>

</html>