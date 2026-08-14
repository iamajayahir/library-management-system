<?php
session_start();
include("db.php");

// Login Check
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit();
}

// Delete Student
if(isset($_GET['delete'])){

    $id = (int)$_GET['delete'];

    mysqli_query($conn,"DELETE FROM students WHERE id='$id'");

    header("Location: manage_students.php");
    exit();
}

// Search
$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);
}

if($search==""){

    $students = mysqli_query($conn,"
    SELECT *
    FROM students
    ORDER BY id DESC
    ");

}else{

    $students = mysqli_query($conn,"
    SELECT *
    FROM students
    WHERE
    name LIKE '%$search%'
    OR email LIKE '%$search%'
    OR phone LIKE '%$search%'
    ORDER BY id DESC
    ");

}

$total = mysqli_num_rows($students);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Manage Students</title>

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

<a href="manage_students.php" class="bg-primary">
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

Manage Students

</span>

<div class="ms-auto">

Welcome,
<b><?php echo $_SESSION['admin_name']; ?></b>

</div>

</div>

</nav>

<div class="content">

<div class="card">

<div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

<h4 class="mb-0">Students List</h4>

<a href="add_student.php" class="btn btn-light btn-sm">

<i class="bi bi-person-plus-fill"></i>

Add Student

</a>

</div>

<div class="card-body">

<form method="GET" class="row mb-3">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by Name, Email or Phone"
value="<?php echo $search; ?>">

</div>

<div class="col-md-2 d-grid">

<button
type="submit"
class="btn btn-success">

Search

</button>

</div>

</form>

<p>

<b>Total Students :</b>

<?php echo $total; ?>

</p>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Created At</th>
<th width="170">Action</th>

</tr>

</thead>

<tbody>

<?php

while($row=mysqli_fetch_assoc($students)){

?>
<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['phone']); ?></td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a
href="edit_student.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil-square"></i>
Edit

</a>

<a
href="manage_students.php?delete=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this student?');">

<i class="bi bi-trash"></i>
Delete

</a>

</td>

</tr>

<?php
}
?>

<?php
if($total==0){
?>

<tr>

<td colspan="6" class="text-center text-danger">

No Students Found

</td>

</tr>

<?php
}
?>

</tbody>

</table>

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