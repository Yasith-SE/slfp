<?php
require 'data_salary.php';
if(isset($_POST["submit"])){
  $computer_no = $_POST["computer_no"];
  $month= $_POST["month"];
  $fee= $_POST["fee"];

  $query = "INSERT INTO payment VALUES ('', '$computer_no','$month','$fee')";
  mysqli_query($conn, $query);
  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>salary form</title>
  <?php
	        include 'include/navigation.php';
        ?>
  <style>
body{
  background-image:url(bg.png);
   margin:0;
   padding:0;
   background-position: center;
}
.container{
   
   margin: 0 auto;
}
.col1{
    background-color:rgb(0,0,0,0.5);
    width:800px;
    height: 400px;
    margin:auto;
    float:center; 
    margin-left:200px;
    color:white;
}
form{
  padding:50px;
} 
table{
float:center;} 
   </style>
</head>
<body>
<div class="container">
<div class="col1">
<center>
<table >
       <form class="" action="" method="post" autocomplete="off">
       <tr>
      <th colspan="2"><h1><center>සාමාජික ගාස්තු</center><br></h1></th>
  </tr>
  <br>
  <tr>
    <td><h3>පරිගණක අංකය:</h3></td>
    <td><input type="text" class="computerno" name="computer_no" required value=""  ></td>
  </tr>
  <tr>
    <td><h3>මාසය:</h3></td>
    <td>
    <select class="month" name="month">
    <option value="" selected hidden  ><h3>මාසය තෝරන්න &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</h3></option>
            <option value="ජනවාරි">ජනවාරි</option>
            <option value="පෙබරවාරි">පෙබරවාරි</option>
            <option value="මාර්තු">මාර්තු</option>
            <option value="අප්‍රේල්">අප්‍රේල්</option>
            <option value="මැයි">මැයි</option>
            <option value="ජුනි">ජුනි</option>
            <option value="ජූලි">ජූලි</option>
            <option value="අගෝස්තු">අගෝස්තු</option>
            <option value="සැප්තැම්බර්">සැප්තැම්බර්</option>
            <option value="ඔක්තොම්බර්">ඔක්තොම්බර්</option>
            <option value="නොවැම්බර්">නොවැම්බර්</option>
            <option value="දෙසැම්බර්">දෙසැම්බර්</option>
</select>    
</tr>
<tr>
    <td><h3>මුදල:</h3></td>
    <td><input type="text" class="moneylable" name="fee" required value="" ></td>
  </tr>
  <tr>
    <td></td>
    <td><button type="submit" name="submit" class="btn btn-primary" "><h5>ඇතුලත් කිරීම</h5></button>
          <a href="welcome.php" class="btn btn-primary"><h5> ඉවත් වීම</h5></a></td>
  </tr>
  </td>
  </tr>
</center>    
  </form>
</table>
</div></div></div>
</body>
</html>