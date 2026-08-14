<?php
session_start();
include("db.php");

// Login Check
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit();
}

// Issued Books Report
$issued_books = mysqli_query($conn,"
SELECT
issued_books.id,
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
WHERE issued_books.status='issued'
ORDER BY issued_books.id DESC
");


// Returned Books Report
$returned_books = mysqli_query($conn,"
SELECT
issued_books.id,
books.title,
students.name,
issued_books.issue_date,
issued_books.return_date,
issued_books.actual_return_date,
issued_books.fine,
issued_books.status
FROM issued_books
INNER JOIN books
ON books.id = issued_books.book_id
INNER JOIN students
ON students.id = issued_books.student_id
WHERE issued_books.status='returned'
ORDER BY issued_books.id DESC
");


// Overdue Books Report
$overdue_books = mysqli_query($conn,"
SELECT
issued_books.id,
books.title,
students.name,
issued_books.issue_date,
issued_books.return_date,
DATEDIFF(CURDATE(), issued_books.return_date) AS overdue_days,
DATEDIFF(CURDATE(), issued_books.return_date) * 10 AS fine

FROM issued_books

INNER JOIN books
ON books.id = issued_books.book_id

INNER JOIN students
ON students.id = issued_books.student_id

WHERE issued_books.status='issued'
AND issued_books.return_date < CURDATE()

ORDER BY issued_books.return_date ASC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Library Reports</title>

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


<a href="issue_book.php">
<i class="bi bi-box-arrow-up-right"></i>
Issue Book
</a>


<a href="return_book.php">
<i class="bi bi-arrow-return-left"></i>
Return Book
</a>


<a href="reports.php" class="bg-primary">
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

Library Reports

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

Issued Books Report

</h4>

</div>


<div class="card-body">


<div class="table-responsive">


<table class="table table-bordered table-hover">


<thead class="table-dark">

<tr>

<th>ID</th>
<th>Book Name</th>
<th>Student Name</th>
<th>Issue Date</th>
<th>Return Date</th>
<th>Status</th>

</tr>

</thead>


<tbody>


<?php
while($row=mysqli_fetch_assoc($issued_books)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo $row['issue_date']; ?></td>

<td><?php echo $row['return_date']; ?></td>

<td>

<span class="badge bg-warning">

<?php echo $row['status']; ?>

</span>

</td>

</tr>

<?php
}
?>

<?php
if(mysqli_num_rows($issued_books)==0){
?>

<tr>

<td colspan="6" class="text-center text-danger">

No Issued Books Found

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


<br>


<!-- Returned Books Report -->

<div class="card">

<div class="card-header bg-success text-white">

<h4 class="mb-0">

Returned Books Report

</h4>

</div>


<div class="card-body">


<div class="table-responsive">


<table class="table table-bordered table-hover">


<thead class="table-dark">

<tr>

<th>ID</th>
<th>Book Name</th>
<th>Student Name</th>
<th>Issue Date</th>
<th>Due Date</th>
<th>Actual Return</th>
<th>Fine</th>
<th>Status</th>

</tr>

</thead>


<tbody>


<?php

while($row=mysqli_fetch_assoc($returned_books)){

?>


<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo $row['issue_date']; ?></td>

<td><?php echo $row['return_date']; ?></td>

<td><?php echo $row['actual_return_date']; ?></td>

<td class="fw-bold text-danger">
₹<?php echo $row['fine']; ?>
</td>

<td>

<span class="badge bg-success">

<?php echo $row['status']; ?>

</span>

</td>

</tr>


<?php

}

?>


<?php
if(mysqli_num_rows($returned_books)==0){
?>

<tr>

<td colspan="8" class="text-center text-danger">

No Returned Books Found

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


<br>


<!-- Overdue Books Report -->

<div class="card">

<div class="card-header bg-danger text-white">

<h4 class="mb-0">

Overdue Books Report

</h4>

</div>


<div class="card-body">


<div class="table-responsive">


<table class="table table-bordered table-hover">


<thead class="table-dark">

<tr>

<th>ID</th>
<th>Book Name</th>
<th>Student Name</th>
<th>Issue Date</th>
<th>Due Date</th>
<th>Overdue Days</th>
<th>Fine (₹)</th>

</tr>

</thead>


<tbody>


<?php

while($row=mysqli_fetch_assoc($overdue_books)){

?>


<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['title']); ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo $row['issue_date']; ?></td>
<td><?php echo $row['return_date']; ?></td>
<td><?php echo $row['overdue_days']; ?> Days</td>
<td class="text-danger fw-bold">₹<?php echo $row['fine']; ?></td>

</tr>


<?php

}

?>


<?php
if(mysqli_num_rows($overdue_books)==0){
?>

<tr>

<td colspan="7" class="text-center text-success">

No Overdue Books Found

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

<br>

<a href="dashboard.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back to Dashboard

</a>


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