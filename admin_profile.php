<?php
session_start();
include("db.php");

// Login Check
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Admin Details
$result = mysqli_query($conn, "
    SELECT id, name, email
    FROM admins
    WHERE id='$admin_id'
");

$admin = mysqli_fetch_assoc($result);
// Success / Error Message
$success = $_SESSION['profile_success'] ?? "";
$error = $_SESSION['profile_error'] ?? "";

// Message दिखाने के बाद Session से हटाएँ
unset($_SESSION['profile_success']);
unset($_SESSION['profile_error']);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Profile - Library LMS</title>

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

<a href="reports.php">
<i class="bi bi-file-earmark-text"></i>
Reports
</a>

<a href="admin_profile.php" class="bg-primary">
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
Admin Profile
</h4>

<div class="welcome-admin">

<span>
Welcome,
<b><?php echo htmlspecialchars($_SESSION['admin_name']); ?></b>
</span>

<button class="btn btn-primary menu-btn" onclick="toggleMenu()">
☰
</button>

</div>

</div>

</div>

</nav>


<div class="content">

<div class="row justify-content-center">

<div class="col-lg-7 col-md-9 col-12">

<div class="card shadow-sm">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">
<i class="bi bi-person-circle"></i>
Admin Profile
</h4>

</div>


<div class="card-body">

<div class="mb-3">

<label class="form-label fw-bold">
Name
</label>

<form action="update_email.php" method="POST">

    <div class="mb-3">

        <label class="form-label fw-bold">
            Gmail / Email
        </label>

        <input
            type="email"
            name="new_email"
            class="form-control"
            value="<?php echo htmlspecialchars($admin['email']); ?>"
            required>

    </div>


    <div class="mb-3">

        <label class="form-label fw-bold">
            Current Password
        </label>

        <input
            type="password"
            name="current_password"
            class="form-control"
            placeholder="Enter current password to change Gmail"
            autocomplete="current-password"
            required>

    </div>


    <button type="submit" class="btn btn-warning">
        <i class="bi bi-envelope-check"></i>
        Update Gmail
    </button>

</form>
</div>


<div class="mb-3">

<label class="form-label fw-bold">
Gmail / Email
</label>

<input
type="email"
class="form-control"
value="<?php echo htmlspecialchars($admin['email']); ?>"
readonly>

</div>


<hr>

<h5 class="mb-3">
Change Password
</h5>
<?php if($success != ""){ ?>

<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle-fill"></i>
    <?php echo htmlspecialchars($success); ?>

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
    </button>
</div>

<?php } ?>


<?php if($error != ""){ ?>

<div class="alert alert-danger alert-dismissible fade show">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <?php echo htmlspecialchars($error); ?>

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
    </button>
</div>

<?php } ?>

<form action="update_profile.php" method="POST">

    <div class="mb-3">

        <label class="form-label fw-bold">
            Current Password
        </label>

        <input
            type="password"
            name="current_password"
            class="form-control"
            placeholder="Enter current password"
            autocomplete="current-password"
            required
        >

    </div>


    <div class="mb-3">

        <label class="form-label fw-bold">
            New Password
        </label>

        <input
            type="password"
            name="new_password"
            class="form-control"
            placeholder="Enter new password"
            minlength="6"
            autocomplete="new-password"
            required
        >

        <small class="text-muted">
            Password must be at least 6 characters.
        </small>

    </div>


    <div class="mb-3">

        <label class="form-label fw-bold">
            Confirm New Password
        </label>

        <input
            type="password"
            name="confirm_password"
            class="form-control"
            placeholder="Confirm new password"
            minlength="6"
            autocomplete="new-password"
            required
        >

    </div>


    <div class="d-flex gap-2 flex-wrap">

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle"></i>
            Update Password
        </button>

        <a href="dashboard.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i>
            Back to Dashboard
        </a>

    </div>

</form>
<!-- Part 2 में Password Form यहाँ आएगा -->

</div>

</div>

</div>

</div>

</div>

</div>


<script>

function toggleMenu(){

document.querySelector(".sidebar").classList.toggle("active");

}

</script>

</body>

</html>