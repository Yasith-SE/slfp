<?php 
?>

<!DOCTYPE HTML>
<html>
	<head>
		<title>ශ්‍රී ලංකා නිදහස් සේවක සංගමය - ශ්‍රී ලංකා වරාය අධිකාරිය </title>
		<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
		<script src="js/responsiveslides.min.js"></script>
		<link href="css/style.css" rel="stylesheet" type="text/css"  media="all" />
		<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
		<link href='http://fonts.googleapis.com/css?family=Ropa+Sans' rel='stylesheet' type='text/css'>
		<style>
body{
    margin: 0px;
    padding: 0px;
}
.fleximg{
	width: 1550px;
    height: 400px;
    justify-content: space-between;
}
.container{
	display: flex;
	justify-content: center;
	align-items: center;
	flex-wrap: wrap;
	width: 1550px;
    height: 250px;
	background: #1A468D;
}
.container .card{
   width: 240px;
   height: 120px;
   padding: 30px 15px;
   margin: 20px;
   background: #f2f3f7;
   border-radius: 20px;
}
.container .card .content{
   display: flex;
   justify-content: center;
   align-items: center;
   flex-direction: column;
}


.container .card .content .sci a:hover{
   color: #0196e3;
}

.row{
	display: flex;
	flex-wrap: wrap;
}
ul{
	list-style: none;
}
.footer{
	background-color:  #1A468D;
   	width: 1400px;
}
.footer-col{
   width: 25%;
}
.footer-col h4{
	font-size: 15px;
	color:white;
	margin-bottom: 15px;
	position: relative;
}
.footer-col h4::before{
	content: '';
	position: absolute;
	bottom: -10px;
	background-color: white;
	height: 2px;
	width: 50px;
}
.footer-col ul li:not(:last-child){
	margin-bottom: 10px;
}
.footer-col ul li a{
	font-size: 20px;
	color: #ffffff;
	text-decoration: none;
	display: block;
}
.footer-col ul li a:hover{
	padding-left: 8px;
}
.footer-col .social-links a{
	display: inline-block;
	width: 40px;
	background-color: rgba(255,255,255,0.2);
	margin:0 10px 10px 0;
	text-align: center;
	line-height: 40px;
	border-radius: 50%;
	color: #ffffff;
}
.footer-col .social-links a:hover{
	color: #f1f1f1;
	background-color: #ffffff;
}

/*responsive*/
@media(max-width: 767px){
  .footer-col{
    width: 50%;
    margin-bottom: 10px;
}
}
@media(max-width: 574px){
  .footer-col{
    width: 100%;
}
}
			</style>
	</head>
	<body>
		<?php
	        include 'include/navigation.php';	?>

<div class="header">	<!--start-header-->
			<div class="wrap">	<!--start-wrap-->
            	<img src="img/welcomepage/new2.png" class="fleximg">
				<div class="clear"> </div>
				<div class="container">
        <div class="card">
            <div class="content">
                    <img src="img/welcomepage/team_new.png" alt="">
                <div class="contentBx">
				<center><h2><a href="login_member.php">සාමාජික විස්තර</a></h2></center>
                </div>
            </div>
        </div>

		<div class="card">
            <div class="content">  
                    <img src="img/welcomepage/credit_new.png" alt="">
                <div class="contentBx">
				<center><h2><a href="login_salary.php">සාමාජික ගාස්තු</a> </h2></center> 
                </div>
            </div>
        </div>

        <div class="card">
            <div class="content">
                    <img src="img/welcomepage/salary_new.png" alt="">
                <div class="contentBx">
				<center><h2><a href="login_grativity.php">පාරිතෝෂිත</a></h2></center>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="content">
                    <img src="img/welcomepage/adduser_new.png" alt="">
                <div class="contentBx">
				<center><h3><a href="reg.php">නවක සාමාජිකයන් <br>ලියාපදිංචිකිරීම</a></h3></center>
                </div>
            </div>
        </div>
    </div>
		   <div class="clear"> </div>
		   	</div>
		</div>	<!--end-wrap-->
      <br><br><br> <br><br><br>
	  <footer class="footer">
  	        <div class="container">
  	 	        <div class="row">
                    <div class="footer-col">
  	 			        <h4>අනුගමනය කරන්න</h4>
  	 			        <div class="social-links">
  	 				        <a href="#"><i class="fa fa-facebook-f"></i></a>
  	 				        <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-whatsapp"></i></a>     
  	 			        </div>
  	 		        </div>
                    <div class="footer-col">
  	 			        <h4>අපි ගැන</h4>
  	 			        <ul>
                            <li><a href = "#">ශ්‍රී ලංකා නිදහස් පක්ෂ මූලස්ථානය,<br> 301 ටී.බී.ජයා මාවත,<br>කොළඹ 10,ශ්‍රී ලංකා </li>
                            <li><a href = "#">0112758982 </li>
                            <li><a href = "#">slnssunionportbranch@gmail.com </li>
  	 			        </ul>
  	 		        </div>    
  	 		        <div class="footer-col">
  	 			        <h4>ක්ෂණික සබැඳි</h4>
  	 			        <ul>
                            <li><a href = "index.php">මුල් පිටුව </li>
                            <li><a href = "about_us.php">අපි ගැන </li>
                            <li><a href = "bangalo.php">සංචාරක බංගලා </li>
							<li><a href = "welcome.php">සාමාජික විස්තර </li>
  	 			        </ul>
  	 		        </div>
  	 		        <div class="footer-col">
                        <br><br><br>
  	 			        <ul>
                            <li><a href = "gallery.php">විශේෂ අවස්ථා </li>
                            <li><a href = "downlord.php">භාගත කිරීම් </li>
                            <li><a href = "contactindex.php">අප අමතන්න </li>
  	 			        </ul>
  	 		        </div> 
  	            </div>
			</div>
        </footer>
	</body>
</html>

