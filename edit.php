<?php
session_start();
$conn=new mysqli("localhost","root","","school");
$id=$_POST["ID"];
$name=$_POST["NAME"];
$email=$_POST["EMAIL"];
$course=$_POST["COURSE"];
$sql="UPDATE students   
SET NAME='$name',EMAIL='$email',COURSE='$course'
WHERE ID='$id'";
$conn->query($sql);
$_SESSION['message']="student update successfully";
header("location:list.php");
exist();
?>