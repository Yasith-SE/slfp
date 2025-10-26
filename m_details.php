<?php

include 'include/config.php';
session_start();
$member_id = $_SESSION['member_id'];

if(!isset($member_id)){
   header('location:m_details.php');
};

if(isset($_GET['logout'])){
   unset($member_id);
   session_destroy();
   header('location:m_details.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home</title>

    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/m_details.css">

</head>
<body>
   
<div class="container">

   <div class="profile">
      <?php
         $select = mysqli_query($conn, "SELECT * FROM `users` WHERE member_id = '$member_id'") or die('query failed');
         if(mysqli_num_rows($select) > 0){
            $fetch = mysqli_fetch_assoc($select);
         }
      ?>
      <h3>Member ID :  <?php echo $fetch['member_id']; ?></h3>
      <h3>Name :  <?php echo $fetch['Name']; ?></h3>
      <h3>Division :  <?php echo $fetch['Division']; ?></h3>
      <h3>Designation :  <?php echo $fetch['Designation']; ?></h3>
      <h3>Contact Number :  <?php echo $fetch['Contact_Number']; ?></h3>
      

      <a href="welcome.php" class="delete-btn">logout</a>
   </div>

</div>

</body>
</html>