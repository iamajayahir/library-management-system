<?php
session_start();

// सभी Session Variables हटाएँ
session_unset();

// Session Destroy करें
session_destroy();

// Login Page पर वापस भेजें
header("Location: index.php");
exit();
?>