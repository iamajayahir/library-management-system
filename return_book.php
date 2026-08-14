<?php
session_start();
include("db.php");

// Login Check
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit();
}

$message="";
$message_type="";

// ===============================
// Return Book
// ===============================
if(isset($_GET['return'])){

    $issue_id=(int)$_GET['return'];

    // Get Issue Record
    $issue=mysqli_query($conn,"
    SELECT *
    FROM issued_books
    WHERE id='$issue_id'
    AND status='issued'
    ");

    if(mysqli_num_rows($issue)>0){

        $data=mysqli_fetch_assoc($issue);

        $book_id=$data['book_id'];
        $actual_return_date = date("Y-m-d");

$late_days = max(
    0,
    floor((strtotime($actual_return_date) - strtotime($data['return_date'])) / 86400)
);

$fine = $late_days * 10;

        // Update Issue Status
      mysqli_query($conn,"
UPDATE issued_books
SET
status='returned',
actual_return_date='$actual_return_date',
fine='$fine'
WHERE id='$issue_id'
");

        // Increase Available Quantity
        mysqli_query($conn,"
        UPDATE books
        SET available_quantity=available_quantity+1
        WHERE id='$book_id'
        ");

       $message="Book Returned Successfully.<br>
Fine: ₹".$fine;
        $message_type="success";

    }else{

        $message="Invalid Return Request.";
        $message_type="danger";

    }

}

// ===============================
// Issued Books List
// ===============================

$issued=mysqli_query($conn,"
SELECT
issued_books.id,
issued_books.issue_date,
issued_books.return_date,
books.title,
students.name
FROM issued_books
INNER JOIN books
ON books.id=issued_books.book_id
INNER JOIN students
ON students.id=issued_books.student_id
WHERE issued_books.status='issued'
ORDER BY issued_books.id DESC
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Return Book</title>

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

<a href="return_book.php" class="bg-primary">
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

Return Book

</span>

<div class="ms-auto">

Welcome,
<b><?php echo $_SESSION['admin_name']; ?></b>

</div>

</div>

</nav>

<div class="content">

<div class="card">

<div class="card-header bg-success text-white">

<h4 class="mb-0">

Issued Books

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

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Book</th>
<th>Student</th>
<th>Issue Date</th>
<th>Return Date</th>
<th width="120">Action</th>

</tr>

</thead>

<tbody>

<?php
while($row=mysqli_fetch_assoc($issued)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['title']); ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo $row['issue_date']; ?></td>

<td><?php echo $row['return_date']; ?></td>

<td>

<a
href="return_book.php?return=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm"
onclick="return confirm('Are you sure you want to return this book?');">

<i class="bi bi-arrow-return-left"></i>
Return

</a>

</td>

</tr>

<?php
}
?>

<?php
if(mysqli_num_rows($issued)==0){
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

<br>

<a href="dashboard.php" class="btn btn-secondary">

<i class="bi bi-arrow-left"></i>

Back to Dashboard

</a>

<a href="reports.php" class="btn btn-primary">

<i class="bi bi-file-earmark-text"></i>

View Reports

</a>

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