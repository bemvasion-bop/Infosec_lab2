<?php
include("db.php");

session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
$id = intval($_GET['id']); // Type-casting to integer for added safety

mysqli_query($conn, "DELETE FROM students WHERE id=$id");

header("Location: dashboard.php");
?>
