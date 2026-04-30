<?php
session_start();

if(isset($_SESSION['message'])){
  echo"<p style='color:green'>".$_SESSION['message']."</p>";
  unset($_SESSION['message']);
}
include "conn.php";
 $sql="SELECT * FROM students";
 $result=$conn->query($sql);
?>
<head>
  <style>
    table{
      background:red;
      text-align:center;

    }
    body{
      background:yellow;
      padding: 10px 20px;
    }
    a{
      background:black;
      text-align:center;
      padding:0px;
    }
    {
      
    }
  </style>
</head>
<body>
  <h2> LIST STUDENTS</h2>
    
<table border="1" align:center;>
<tr>
    <th> ID</th>
    <th> NAME</th>
    <th>EMAIL</th>
    <th>COURSE</th>
    <th>ACTION</th>
</tr>
<?php while($row=$result->fetch_assoc()){?>
<tr>
<td> <?=$row['ID'];?></td>        
<td> <?= $row['NAME'];?></td>
<td> <?= $row['EMAIL'];?></td>
<td> <?= $row['COURSE'];?></td>
<td>
<button><a href=action.php?id=<?=$row['ID'];?>>EDIT</button></a>
   <button> <a href=delete.php?id=<?=$row['ID'];?>>DELETE</button></a>
 <button><a href="INDEX .PHP"> ADD  </a></button>
</td>
</tr>
<?php }?>
</table>
</body>