<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/c4254e24a8.js" crossorigin="anonymous"></script>
    <title>අනුරාධපුර නැංගුරම් නිවාඩු නිකේතනය</title>
    <style>
.house-details{
    padding:0 12%;
}
.house-title{
    margin-top: 50px;
}
.house-title h1{
    font-weight:600;
}
.house-title .row{
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    margin:10px 0;

}
.house-title i {
    color: #ff5361;
    font-size:14px;
}
.gallery{
    display:grid;
    grid-gap: 10px;
    grid-template-areas:'first first . .''first first . .';
    margin: 20px 0;

}
.gallery div img{
    width:100%;
    display:block;
    border-radius:10px;
}
.gallery-img-1{
    grid-area:first;
}
.small-details h2{
font-weight:500;

}
.small-details h4{
    text-align: right;
    font-size:22px;
}
.line{
    border: 0;
    height: 1px;
    background:#ccc;
    width: 100%;
    max-width: 800px;
    margin: 20px 0 50px;
}
    </style>
</head>
<body>

        <?php
	        include 'include/navigation.php';
        ?>

    <div class="house-details">
        <div class="house-title">
            <h1>අනුරාධපුර නැංගුරම් නිවාඩු නිකේතනය</h1>
            <div class="row">
           
            <div> 
                <p>ස්ථානය: කුට්ටම් පොකුණ - ගල්පාලම පාර</p>
            </div>
            </div>
        </div>
<div class="gallery">
<div class="gallery-img-1"> <img src="img/bangalo/house-1.png" ></div>
<div> <img src="img/bangalo/house-2.png" ></div>
<div> <img src="img/bangalo/house-3.png" ></div>
<div> <img src="img/bangalo/house-4.png" ></div>
<div> <img src="img/bangalo/house-5.png" ></div>

</div>
<div class="small-details">
    <h2>සාමාජිකයන් සදහා </h2>
    <p>2 guest &nbsp; &nbsp; 2 beds &nbsp; &nbsp; 1 bathroom  </p>
    <h4> A/C -  Rs.1750/= /day</h4>
    <h4> None A/C -  Rs.1250/= /day</h4>
</div>
<hr class="line">
    

    <div class="small-details">
    <h2>සාමාජිකයන් නොවන අය සදහා </h2>
    <p>2 guest &nbsp; &nbsp; 2 beds &nbsp; &nbsp; 1 bathroom  </p>
    <h4> A/C -  Rs.2500/= /day</h4>
    <h4> None A/C -  Rs.2000/= /day</h4>
</div>
<hr class="line">
    <h4>වැඩි විස්තර සඳහා විමසන්න :&nbsp; 0112483506</h4>
    <h4>බැංකු තැම්පතු සඳහා :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 007020423295 (HNB)</h4>

    </div>
    <br><br>

    <?php
	        include 'include/footer.php';
        ?>
</body>
</html>