<?php
require 'config.php';
$id = $_GET['id'];
$conn->query("DELETE FROM sembako WHERE id=$id");
header('Location: index.php');
?>