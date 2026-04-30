<?php
$host="localhost";
$username="root";
$password="";
$dbname="ecommencer_system_management";
$conn=new mysqli($host,$username,$password,$dbname);
if($conn){
echo "kwihuza byakunze";
}

else{
    echo "failed";
}
?>