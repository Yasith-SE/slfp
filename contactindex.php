<?php session_start(); ?>
<!DOCTYPE html>
<html>
    <head>
        <title>ශ්‍රී ලංකා නිදහස් සේවක සංගමය - ශ්‍රී ලංකා වරාය අධිකාරිය </title>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" crossorigin="anonymous" />
        <link rel="stylesheet" href="contactstyle.css">

    </head>
    <body>
        <?php
	        include 'include/navigation.php';
        ?>

        <div class="my-formcontainer">

            <h1>අප හා සම්බන්ධ වීමට </h1>
            
            <?php if (!empty($_SESSION['message'])) { ?>
                <div class="alert text-center alert-primary" role="alert">
                    <?php
                    echo $_SESSION['message'];
                    unset($_SESSION['message']);
                    ?>
                </div>
            <?php } ?>

            <form action="data.php" name="contact-form" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <h3><label>ඔබගේ නම</h3></label>
                    <input type="text" class="form-control" name="name" id="name">
                </div>
                <div class="form-group">
                    <h3><label>ඔබගේ විද්‍යුත් ලිපිනය</h3></label>
                    <input type="email" class="form-control" name="email" id="email">
                </div>
                <div class="form-group">
                    <h3><label>ඔබගේ පණිවිඩය</h3></label>
                    <textarea class="form-control" name="message" id="message" rows="4"></textarea>
                </div>
                <div class="form-group">
                  <button class="btn btn-primary"> <h4> පණිවිඩය ඉදිරිපත් කරන්න </h4></button>
                </div>
            </form>

        </div>


        <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
        
        
             <?php
	        include 'include/footer.php';
            ?>
    </body>
</html>
