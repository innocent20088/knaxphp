<?php
$conn=new mysqli("localhost","root","","school");
$id=$_GET['ID'];
$sql="SELECT * FROM students WHERE ID=$id";
$result=$conn->query($sql);
$row=$result->fetch_assoc();
?>
<html>
    <style>
        form{
background:blue;
text-align:center;

        }
        h2{
            text-color:yellow;     H                                                                                       
            text-align:center;
        }
        input{
            height: 50px;
            width: 300px;
            background:pink;
             text-align:center;
        }
        fieldset{
        
           height: 600px;
            width: 500px;  

        }
        body{
            background-attachment: fixed;
            background-color: orange;
        }
        button{
         height: 60px;
            width: 80px; 
            background:bcscale; 
            text-align:center;

        }
    </style>
    <body>
        <fieldset>
<h2>EDIT STUDENT FORM</h2>
<form method="POST" action="edit.php">
    <input type="text" name="ID" value="<?=$row['ID']?>"readnoly><br>
    <input type="text" name="NAME" value="<?=$row['NAME']?>"required><br>
    <input type="email" name="EMAIL" value="<?=$row['EMAIL']?>"required><br>
    <input type="text" name="COURSE" value="<?=$row['COURSE']?>" required><br>
<button type="submit">UPDATE</button>
</fieldset>
</form>
</body>
</html>