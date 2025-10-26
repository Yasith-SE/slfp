<?php
?>

<!doctype html>
<html>
    <head>
	    <title>ශ්‍රී ලංකා නිදහස් සේවක සංගමය - ශ්‍රී ලංකා වරාය අධිකාරිය </title>
	    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.6.1/css/font-awesome.min.css">
	    <link rel="stylesheet" type="text/css" href="css/gallery.css">
       
    </head>

    <body>

        <?php
	        include 'include/navigation.php';
        ?>

        <div class="full-img" id="fullImgBox">
        <img src="img/gallary/port1.jpg" id="fullImg" >
        <span onclick="closeFullImg()" >×</span>
        </div>

<div class="img-gallery">
    <img src="img/gallary/port1.jpg" onclick="openFullImg(this.src)">
    <img src="img/gallary/port2.jpg" onclick="openFullImg(this.src)">
    <img src="img/gallary/port4.jpg" onclick="openFullImg(this.src)">
    <img src="img/gallary/port6.jpg" onclick="openFullImg(this.src)">
    <img src="img/gallary/port7.jpg" onclick="openFullImg(this.src)">
    <img src="img/gallary/port8.jpg" onclick="openFullImg(this.src)">
    <img src="img/gallary/port9.jpg" onclick="openFullImg(this.src)">
    <img src="img/gallary/port3.png" onclick="openFullImg(this.src)">
    <img src="img/gallary/port11.png" onclick="openFullImg(this.src)">
    <img src="img/gallary/port12.png" onclick="openFullImg(this.src)">
    <img src="img/gallary/port13.png" onclick="openFullImg(this.src)">
    <img src="img/gallary/port14.png" onclick="openFullImg(this.src)">
    <img src="img/gallary/port15.jpg" onclick="openFullImg(this.src)">

</div>
        <script>

var fullImgBox = document.getElementById("fullImgBox");
var fullImg = document.getElementById("fullImg");

function openFullImg(pic){
    fullImgBox.style.display = "flex";
    fullImg.src = pic;

}
function closeFullImg() {
    fullImgBox.style.display = "none";
    
}
        </script>
        <?php
	        include 'include/footer.php';
        ?>

        
    </body>
    

</html>