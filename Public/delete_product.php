<?php
include '../db/db_connection.php';

// Fix: Use prepared statement to prevent SQL injection
$delid = $_GET['id'];
$stmt = $mysqli->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $delid);
$stmt->execute();
$stmt->close();

header("location:index.php");

?>