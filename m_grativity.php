<?php
require 'data_salary.php';
if(isset($_POST["submit"])){
  $computer_no = $_POST["computer_no"];
  $name = $_POST["name"];
  $grativity_payment= $_POST["grativity_payment"];
  $payment_for= $_POST["payment_for"];

  $query = "INSERT INTO m_grativity VALUES ( '$computer_no','$name','$grativity_payment','$payment_for')";
  mysqli_query($conn, $query);
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>grativity</title>
   <?php
	        include 'include/navigation.php';
        ?>
   <style>
body{
   margin:0;
   padding:0;
   background-image:url(bg.png);
}
.container{
   
   margin: 0 auto;
}
.col1{
   width:710px;
   height: 500px;
   float:left; 
   background-color:rgb(0,0,0,0.5);
   margin:20px;
   color:white;
   
}
.grativity{
    padding: 5px 4px;
}
.col2{
   width:710px;
   height: 500px;
   float:right; 
   background-color:rgb(0,0,0,0.5);
   margin-top:20px;
   margin-bottom:20px;
   margin-right :20px;
   color:white;
}
    table,th,td {
    border: 1px solid black;
    width: 600px;
    background-color:rgb(0,0,0,0.5);
    align:center;
        }
        .btn {
            width: 30%;
            height: 30%;
            font-size: 20px;
            padding: 0px;
        }

     
.btnsubmit{
    font-size:18px;
    font-weight:bold;
    background:#3385ff;
    width:120px;
    height: 50px;;
    text-align:center;
    text-decoration:none;
    text-transform:uppercase;
    color:#fff;
    border-radius:5px;
    cursor:pointer;
    
}


.btnback{
    font-size:18px;
    font-weight:bold;
    background:#3385ff;
    width:120px;
    padding:20px;
    text-align:center;
    text-decoration:none;
    text-transform:uppercase;
    color:#fff;
    border-radius:5px;
    cursor:pointer;
    


}
        
.select {
    padding: 5px 4px;
    font size: 20px;
}  



   </style>

</head>
<body>


   <div class="container">
      <div class="col1">
        <center> <h1 class="heading">ගෙවීම් සිදු කිරීම  </h1> </center>
        <h2 class="heading">තොරතුරු ඇතුලත් කිරීම</h2>
        <center>
            <form class="form" action="" method="post" autocomplete="off">
            <h2><label>පරිගණක අංකය</label>&nbsp; &nbsp; &nbsp; &nbsp;
            <input type="text"  class="grativity" name="computer_no" required value="" ;>
            <br><br>
            <label>සාමාජිකයාගේ නම </label> &nbsp;
            <input type="text" class="grativity" name="name" required value="">
            <br><br>
            
            <label>පාරිතෝෂිත ගෙවීම</label> &nbsp;
            <input type="text" class="grativity" name="grativity_payment" placeholder="රු."required value="">
            <br><br>
            <label>ගෙවීම් සිදුකරනුයේ</label> &nbsp;
            <select class="select" name="payment_for" required>
            <option value="" selected hidden><h1> ගෙවීම් ස්වභාවය තෝරන්න </h1></option>
            <option value="සාමාජිකයාගේ මවගේ අභාවය">සාමාජිකයාගේ මවගේ</option>
            <option value="සාමාජිකයාගේ පියාගේ අභාවය">සාමාජිකයාගේ පියාගේ</option>
            <option value="සාමාජිකයාගේ නැන්දනියගේ අභාවය">සාමාජිකයාගේ නැන්දනියගේ</option>
            <option value="සාමාජිකයාගේ මාමණ්ඩියගේ අභාවය">සාමාජිකයාගේ මාමණ්ඩියගේ</option>
            </select><br><br>
            </h2>
    </center>
         <center><button type="submit" name="submit" class="btnsubmit" > ඉදිරිපත් කිරීම   </button>  </center> 
  </form>


      </div>
     

      <div class="col2">
      <center> <h1 class="heading">ගෙවීම් පරීක්ෂා කිරීම </h1> </center>
     
    <div class="container">
        <form action="" method="POST">
            <center>
            <input type="text" name="computer_no" class="btn" placeholder="පරිගණක අංකය" />
            <input type="submit" name="search" class="btn" value="සොයන්න" />
    </center>
        </form>
<center>
        <table >
            <tr>
                <th>සාමාජිකයාගේ නම</th>
                <th>ගෙවීම් සිදු කරනුයේ</th>
                <th>ගෙවූ මුදල</th>
            </tr><br>

            <?php
            $connection = mysqli_connect("localhost","root","");
            $db = mysqli_select_db($connection,'slfp');

            if(isset($_POST['search']))
            {
                $computer_no = $_POST['computer_no'];

                $query = "select * from m_grativity where computer_no = '$computer_no'";
                $query_run = mysqli_query($connection,$query);

                while($row = mysqli_fetch_array($query_run))
                {
                    ?>
                    <tr>
                        <td><?php echo $row['name']; ?> </td>
                        <td><?php echo $row['payment_for']; ?> </td>
                        <td><?php echo $row['grativity_payment']; ?> </td>
                    </tr>

                    <?php
                }
            }
            ?>
            </center>
        </table>
<br><br><br><br><br>
        <a href="welcome.php" class="btnback"> ඉවත්වීම</a>

    </div>
   
</body>

</html>