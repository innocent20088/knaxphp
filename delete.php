<?php
include "conn.php";
$id=$_GET['id'];
$sql= "DELETE FROM students WHERE ID=$id";
$conn->query($sql);
header("location:list.php")

?>