<?php
include 'db.php';

$id = $_GET['id'];
$conn->query("DELETE FROM items WHERE id=$id");

header("Location: index.php?msg=deleted"); // Toast will appear in index.php
exit;
?>
