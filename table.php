<?php
?>

<!doctype html>
<html>
<head>
    <title>වරාය අධිකාරිය - ශ්‍රී ලංකා නිදහස් සේවක සංගමය</title>

    <style>
        body {
            background-color: grey;
        }
        table,th,td {
            border: 1px solid black;
            width: 1000px;
            background-color: lightblue;
        }
        .btn {
            width: 10%;
            height: 5%;
            font-size: 25px;
            padding: 0px;
        }
    </style>

</head>

<body>
    <center>
        <h2>ගෙවීම් පරීක්ෂා කිරීම</h2>
    </center>

    <div class="container">
        <form action="" method="POST">
            <input type="text" name="computer_no" class="btn" placeholder="Computer_No" />
            <input type="submit" name="search" class="btn" value="SEARCH" />
        </form>

        <table>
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
        </table>
    </div>
</body>
</html>