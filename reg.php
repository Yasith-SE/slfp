<?php
require 'data_salary.php';
if(isset($_POST["submit"])){
  $computer_no = $_POST["computer_no"];
  $member_id= $_POST["member_id"];
  $service_no= $_POST["service_no"];
  $name = $_POST["name"];
  $nic= $_POST["nic"];
  $t_no= $_POST["t_no"];
  $Divition = $_POST["Divition"];
  $Designation= $_POST["Designation"];
  $query = "INSERT INTO reg VALUES ( '$computer_no','$member_id','$service_no',' $name ', '$nic', '$t_no', '$Divition','$Designation' )";
  mysqli_query($conn, $query);
}

?>
<!DOCTYPE html>
<!-- Designined by CodingLab - youtube.com/codinglabyt -->
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <title> Responsive Registration Form | CodingLab </title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
   </head>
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
<?php
	        include 'include/navigation.php';
        ?>
<div class="container">
<div class="col1">
<center>
<table >
       <form class="" action="" method="post" autocomplete="off">
      
       <tr>
      <tr colspan="2"><h1><center>නව සාමාජිකයන් ලියාපදිංචි වීම </center></h1></tr>
  </tr>
  <br>
  <tr> 
    <td><h4>පරිගණක අංකය:</h4></td>
    <td><input type="text"  name="computer_no" required value=""  ></td>
    <td><h4>සාමාජික අංකය:</h4></td>
    <td><input type="text"  name="member_id" required value=""  ></td>
  </tr>
  <tr>
    <td><h4>සේවා අංකය:</h4></td>
    <td><input type="text"  name="service_no" required value=""  ></td>
    <td><h4>සාමාජිකයාගේ නම:</h4></td>
    <td><input type="text"  name="name" required value=""  ></td>
  </tr>


  <tr>
    <td><h4>හැදුනුම්පත් අංකය:</h4></td>
    <td><input type="text"  name="nic" required value=""  ></td>
    <td><h4>දුරකථන අංකය:</h4></td>
    <td><input type="text"  name="t_no" required value=""  ></td>
  </tr>

  <tr>
    <td><h4>කොට්ඨාශය:</h4></td>
    <td><input type="text"  name="Divition" required value=""  ></td>
    <td><h4>තනතුර:</h4></td>
    <td><input type="text"  name="Designation" required value=""  ></td>
  </tr>
<tr>
  <td><br></td>
  <td><br></td>
</tr>

  <tr>
    <td></td>
    <td><button type="submit" name="submit" class="btn btn-primary" "><h5>ලියාපදිංචි වීම</h5></button>&nbsp;&nbsp;
    <a href="welcome.php" class="btn btn-primary"><h5> ඉවත්වීම</h5></a></td>
  </tr>
  </td>
  </tr>
</center>
  </form>
</table>
</div></div></div>
</body>






















































<!--





<div class="container">
<div class="title">නව සාමාජිකයන් ලියාපදිංචි වීම</div>
<div class="content">
<form class="" action="" method="post" autocomplete="off">
<div class="user-details">
<div class="input-box"><br>
<label for="" class="computeridlable">පරිගණක අංකය</label><br>
<input type="text" class="computerid" name="computer_no" required value="">

<br>
<div class="user-details">
          
<label for="" class="memberidlable">සාමාජික අංකය</label><br>
<input type="text" class="memberid" name="member_id" required value="">
<br>
</div>
<br><br>
<br>
<div class="user-details">
<div class="input-box">
<label for="" class="servicenolable">සේවා අංකය</label><br>
<input type="text" class="serviceno" name="service_no" required value="">
<br>
<div class="user-details">
<label for="" class="membername">සාමාජිකයාගේ නම</label><br>
<input type="text" class="membernamelable" name="name" required value="">

</div><br>

<div class="user-details">
<div class="input-box">
<label for="" class="niclable">හැදුනුම්පත් අංකය</label><br>
<input type="text" class="nic" name="nic" required value="">
<br>
<div class="user-details">
<div class="input-box">
<label for="" class="tnlable">දුරකථන අංකය</label><br>
<input type="text" class="tn" name="t_no" required value="">
<br>
</div>
<br><br>

<div class="user-details">
<div class="input-box">
<label for="" class="divitionlable">කොට්ඨාශය</label><br>
<input type="text" class="divition" name="Divition" required value="">
<br>
<div class="user-details">
          <div class="input-box">
<label for="" class="designationlable">තනතුර</label><br>
<input type="text" class="designation" name="Designation" required value="">

<div class="button">
<button type="submit" name="submit" class="btn" ><h3>ලියාපදිංචි වීම</h3></button>
<a href="welcome.php" class="btn"><h3> ආපසු</h3></a>
 

        </div>

</div>



  </form>
</div>
  -->
<!--
  <div class="container">
    <div class="title">Registration</div>
    <div class="content">
      <form action="" method="post" autocomplete="off">
        <div class="user-details">
          <div class="input-box">
            <span class="details">පරිගණක අංකය</span>
            <input type="text" name="computer_no" >
          </div>
          <div class="input-box">
            <span class="details">සාමාජික අංකය</span>
            <input type="text" name="member_id" >
          </div>
          <div class="input-box">
            <span class="details">සේවා අංකය</span>
            <input type="text" name="service_no" required>
          </div>
          <div class="input-box">
            <span class="details">සාමාජිකයාගේ නම </span>
            <input type="text" name="name"  required>
          </div>
          <div class="input-box">
            <span class="details">හැදුනුම්පත් අංකය</span>
            <input type="number" name="nic"  required>
          </div>
          <div class="input-box">
            <span class="details">දුරකථන අංකය</span>
            <input type="number" name="t_no" required>
          </div>
          <div class="input-box">
            <span class="details">අංශය</span>
            <input type="text" name="Divition"  required>
          </div>
          <div class="input-box">
            <span class="details">තනතුර</span>
            <input type="text" name="Designation"  required>
          </div>
        </div>
    
        <div class="button">
          <input type="submit" value="Register">
        </div>
      </form>
    </div>
  </div>
-->
</body>
</html>
