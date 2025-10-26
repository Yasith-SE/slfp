<?php 

include 'include/config.php';
error_reporting(0);
session_start();
if (isset($_SESSION['member_id'])) {
    header("Location: login.php");
}
if (isset($_POST['submit'])) {
	$member_id = $_POST['member_id'];
	$Name = $_POST['Name'];
	$password = md5($_POST['password']);
	$cpassword = md5($_POST['cpassword']);
	$Division =$_POST['Division'];
	$Designation = $_POST['Designation'];
	$Contact_Number =$_POST['Contact_Number'];
	if ($password == $cpassword) {
		$sql = "SELECT * FROM users WHERE member_id='$member_id'";
		$result = mysqli_query($conn, $sql);
		if (!$result->num_rows > 0) {
			$sql = "INSERT INTO users (member_id, Name, password,Division,Designation,Contact_Number)
					VALUES ('$member_id', '$Name', '$password','$Division','$Designation','$Contact_Number')";
			$result = mysqli_query($conn, $sql);
			if ($result) {
				echo "<script>alert('Wow! User Registration Completed.')</script>";
				$member_id = "";
				$email = "";
				$_POST['password'] = "";
				$_POST['cpassword'] = "";
				$Division = "";
				$Designation ="";
				$Contact_Number="";
			} else {
				echo "<script>alert('Woops! Something Wrong Went.')</script>";
			}
		} 		
	} else {
		echo "<script>alert('Password Not Matched.')</script>";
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
	<title>Register Form - Slnss</title>
</head>
<body>
	<div class="container">
		<form action="" method="POST" class="login-email">
            <p class="login-text" style="font-size: 2rem; font-weight: 800;">Register</p>
			<div class="input-group">
				<input type="text" placeholder="Member id" name="member_id" value="<?php echo $member_id; ?>" required>
			</div>
			<div class="input-group">
				<input type="text" placeholder="Name" name="Name" value="<?php echo $Name; ?>" required>
			</div>
			<div class="input-group">
				<input type="password" placeholder="NIC Number" name="password" value="<?php echo $_POST['password']; ?>" required>
            </div>
            <div class="input-group">
				<input type="password" placeholder="Confirm NIC" name="cpassword" value="<?php echo $_POST['cpassword']; ?>" required>
			</div>
			<div class="input-group">
				<input type="text" placeholder="Division" name="Division" value="<?php echo $Division; ?>" required>
			</div>
			<div class="input-group">
				<input type="text" placeholder="Designation" name="Designation" value="<?php echo $Designation; ?>" required>
			</div>
			<div class="input-group">
				<input type="text" placeholder="Contact Number" name="Contact_Number" value="<?php echo $Contact_Number; ?>" required>
			</div>
			<div class="input-group">
				<button name="submit" class="btn">Register</button>
			</div>
			
		</form>
	</div>
</body>
</html>