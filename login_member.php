<?php 

include 'include/config.php';

session_start();

error_reporting(0);

if (isset($_SESSION['member_id'])) {
    header("Location: welcome.php");
}

if (isset($_POST['submit'])) {
	$member_id = $_POST['member_id'];
	$password = md5($_POST['password']);

	$sql = "SELECT * FROM users WHERE member_id='$member_id' AND password='$password'";
	$result = mysqli_query($conn, $sql);
	if ($result->num_rows > 0) {
		$row = mysqli_fetch_assoc($result);
		$_SESSION['member_id'] = $row['member_id'];
		header("Location: memberdetails.php");
	} else {
		echo "<script>alert('Woops! Member_ID or Nic number  is Wrong.')</script>";
	}
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	

	<link rel="stylesheet" type="text/css" href="css/regstyle.css">

	<title>වරාය අධිකාරිය - ශ්‍රී ලංකා නිදහස් සේවක සංගමය</title>
</head>
<body>
	<div class="container">
		<form action="" method="POST" class="login-email">
			<p class="login-text" style="font-size: 2rem; font-weight: 800;">Login</p>
			<div class="input-group">
			<label for="">Computer No<br></label><br>
			
				<input type="text"  name="member_id" value="<?php echo $member_id; ?>" required> 
			</div><br>
			<br>
			<div class="input-group">
			<label for="">Password</label><br><br>
				<input type="password"  name="password" value="<?php echo $_POST['password']; ?>" required>
			</div>
			<br><br><br>
			<div class="input-group">
				<button name="submit" class="btn">Login</button>
				
				
				<!--<a href="welcome.php" button name="submit" class="btn btn-danger">Close</a><br><br>-->
				
			</div>
			
		</form>
	</div>
</body>
</html>