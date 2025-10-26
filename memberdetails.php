<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>නිදහස් සේවක සංගමය - ශ්‍රී ලංකා වරාය අධිකාරිය ශාඛාව</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/1234.css">
</head>
<body>
<?php
	        include 'include/navigation.php';
        ?>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card mt-5">
                    <div class="card-header text-center">
                        <h1>සාමාජික විස්තර</h1>
                    </div>
                    <div class="card-body">
                        <form action="" method="GET">
                            <div class="row">
                                <div class="col-md-8">
                                <label for=""><h3>පරිගණක අංකය</h3></label>
                                    <input type="text" name="computer_no" value="<?php if(isset($_GET['computer_no'])){echo $_GET['computer_no'];} ?>" class="form-control">
                                    </div>
                                <div class="col-md-4">
                                <br> <br>
                                    <button type="submit" class="btn btn-primary ">සෙවීම</button>
                                    <a href="welcome.php" class="btn btn-primary">ඉවත්වීම</a>
                                </div>
                            </div>
                        </form>

                        <div class="row">
                            <div class="col-md-12">
                                <hr>
                                <?php 
                                    $con = mysqli_connect("localhost","root","","slfp");

                                    if(isset($_GET['computer_no']))
                                    {
                                        $computer_no = $_GET['computer_no'];

                                        $query = "SELECT * FROM reg WHERE computer_no='$computer_no' ";
                                        $query_run = mysqli_query($con, $query);

                                        if(mysqli_num_rows($query_run) > 0)
                                        {
                                            foreach($query_run as $row)
                                            {
                                                ?>
                                                <div class="form-group mb-3">
                                                    <label class="member"><h4>සාමාජිකයාගේ අංකය  </h4> </label>
                                                    <input type="text" value="<?= $row['member_id']; ?>" class="form-control" >
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for=""> <h4> සේවා අංකය </h4></label>
                                                    <input type="text" value="<?= $row['service_no']; ?>" class="form-control">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for=""><h4>සාමාජික නම </h4>  </label>
                                                    <input type="text" value="<?= $row['name']; ?>" class="form-control">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for=""><h4>දුරකථන අංකය</h4></label>
                                                    <input type="text" value="<?= $row['t_no']; ?>" class="form-control">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for=""><h4>කොට්ඨාශය</h4></label>
                                                    <input type="text" value="<?= $row['Divition']; ?>" class="form-control">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for=""><h4>තනතුර</h4></label>
                                                    <input type="text" value="<?= $row['Designation']; ?>" class="form-control">
                                                </div>
                                                <?php
                                            }
                                        }
                                        else
                                        {
                                            echo "No Record Found";
                                        }
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br><br>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>