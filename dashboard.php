<?php
session_start();
include("db.php");

// Admin Login Check
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit();
}


// Total Books
$books_query = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM books");

$books = mysqli_fetch_assoc($books_query);
$total_books = $books['total'];


// Total Students
$students_query = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM students");

$students = mysqli_fetch_assoc($students_query);
$total_students = $students['total'];


// Issued Books
$issued_query = mysqli_query($conn,
"SELECT COUNT(*) AS total 
FROM issued_books 
WHERE status='issued'");

$issued = mysqli_fetch_assoc($issued_query);
$total_issued = $issued['total'];


// Returned Books
$returned_query = mysqli_query($conn,
"SELECT COUNT(*) AS total 
FROM issued_books 
WHERE status='returned'");

$returned = mysqli_fetch_assoc($returned_query);
$total_returned = $returned['total'];


// Available Books
$available_query = mysqli_query($conn,
"SELECT SUM(available_quantity) AS total 
FROM books");

$available = mysqli_fetch_assoc($available_query);

$available_books = $available['total'];

if($available_books == ""){
    $available_books = 0;
}


// Recent Issued Books
$recent = mysqli_query($conn,"
SELECT 
books.title,
students.name,
issued_books.issue_date,
issued_books.return_date,
issued_books.status

FROM issued_books

INNER JOIN books 
ON books.id = issued_books.book_id

INNER JOIN students
ON students.id = issued_books.student_id

ORDER BY issued_books.id DESC

LIMIT 5
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Library Admin Dashboard</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


<link rel="stylesheet" href="style.css">
</head>


<body>


<div class="sidebar">


<h3>
Library LMS
</h3>


<a href="dashboard.php" class="bg-primary">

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

<i class="bi bi-person-plus"></i>
Add Student

</a>


<a href="manage_students.php">

<i class="bi bi-people"></i>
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

<a href="admin_profile.php">
<i class="bi bi-person-circle"></i>
Admin Profile
</a>

<a href="logout.php" class="text-danger">

<i class="bi bi-box-arrow-right"></i>
Logout

</a>


</div>


<div class="main">


<nav class="navbar bg-white shadow-sm">

<div class="container-fluid">

<div class="dashboard-navbar">

<h4 class="mb-0">
Admin Dashboard
</h4>

<div class="welcome-admin">

<span>
Welcome, <b><?php echo $_SESSION['admin_name']; ?></b>
</span>

<button class="btn btn-primary menu-btn" onclick="toggleMenu()">
☰
</button>

</div>

</div>

</div>

</nav>


<div class="content">


<div class="row g-4">

<div class="col-6 col-md-3">

<div class="card p-3 bg-primary text-white">

<div class="d-flex justify-content-between">

<div>

<h6>
Total Books
</h6>

<h2>
<?php echo $total_books; ?>
</h2>

</div>


<div class="fs-1">

<i class="bi bi-book"></i>

</div>

</div>

</div>

</div>


<div class="col-6 col-md-3">

<div class="card p-3 bg-success text-white">

<div class="d-flex justify-content-between">

<div>

<h6>
Total Students
</h6>

<h2>
<?php echo $total_students; ?>
</h2>

</div>


<div class="fs-1">

<i class="bi bi-people-fill"></i>

</div>

</div>

</div>

</div>


<div class="col-6 col-md-3">

<div class="card p-3 bg-warning text-dark">

<div class="d-flex justify-content-between">

<div>

<h6>
Issued Books
</h6>

<h2>
<?php echo $total_issued; ?>
</h2>

</div>


<div class="fs-1">

<i class="bi bi-box-arrow-up-right"></i>

</div>

</div>

</div>

</div>


<div class="col-6 col-md-3">

<div class="card p-3 bg-danger text-white">

<div class="d-flex justify-content-between">

<div>

<h6>
Returned Books
</h6>

<h2>
<?php echo $total_returned; ?>
</h2>

</div>


<div class="fs-1">

<i class="bi bi-arrow-return-left"></i>

</div>

</div>

</div>

</div>


<div class="col-6 col-md-3">

<div class="card p-3 bg-info text-white">

<div class="d-flex justify-content-between">

<div>

<h6>
Available Books
</h6>

<h2>
<?php echo $available_books; ?>
</h2>

</div>


<div class="fs-1">

<i class="bi bi-check-circle"></i>

</div>

</div>

</div>

</div>


</div>


<br>


<div class="card">


<div class="card-header bg-dark text-white">

<h5 class="mb-0">

Recent Issued Books

</h5>

</div>


<div class="card-body">


<div class="table-responsive">


<table class="table table-bordered table-hover">


<thead class="table-dark">

<tr>

<th>
Book Name
</th>

<th>
Student Name
</th>

<th>
Issue Date
</th>

<th>
Return Date
</th>

<th>
Status
</th>

</tr>

</thead>


<tbody>


<?php

while($row=mysqli_fetch_assoc($recent)){

?>


<tr>

<td>
<?php echo htmlspecialchars($row['title']); ?>
</td>


<td>
<?php echo htmlspecialchars($row['name']); ?>
</td>


<td>
<?php echo $row['issue_date']; ?>
</td>


<td>
<?php echo $row['return_date']; ?>
</td>


<td>

<?php

if($row['status']=="issued"){

echo '<span class="badge bg-warning text-dark">Issued</span>';

}else{

echo '<span class="badge bg-success">Returned</span>';

}

?>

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

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleMenu(){
    document.querySelector(".sidebar").classList.toggle("active");
}
</script>

</body>

</html>