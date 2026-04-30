<?php

include"conn.php";
if(isset($_POST["submit"])){
$name=$_POST["name"];
$email=$_POST["email"];
$course=$_POST["course"];
$sql= "INSERT INTO students(NAME,EMAIL,COURSE) VALUES(?,?,?)";
$stms=$conn->prepare($sql);
$stms->bind_param("sss",$name,$email,$course);
$stms->execute();
    }
?>
<html>
    <head><style>
body{
    background:blue;
    text-align:center;
}
form_container{
    text-align:center;
}
 input{
            height: 50px;
            width: 300px;
            background:pink;
             text-align:center;
        }
 fieldset{
        
           height: 400px;
            width: 300px; 
        
            border:getprotobyname:}
             button{
         height: 60px;
            width: 80px; 
            background:bcscale; 
            text-align:center;

        }
         button{
         height: 60px;
            width: 80px; 
            background:bcscale; 
            text-align:center;

        }
</style>
</head>
<body><fieldset>
       <div class=form_container>
<form method="POST" action="#" >
    <input type="text" name="name" placeholder="STUDENT NAME" required><br>
<input type="email" name="email" placeholder="EMAIL" required><br>
<input type="text" name="course" placeholder="COURSE" required><br>
<button type="submit" name="submit"> SAVE </button>
</form>
</div>
</feildset>
</body>
</html>




