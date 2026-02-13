<?php
// session_start();

?>
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Registration DONATEYOURBLOOD</title>
    <?php include 'links.php' ?>
    <?php include 'connection.php' ?>
</head>
<body class="bg-light">
    <?php include 'navbar.php' ?>
    <div class="container" data-aos="zoom-in">
        <form action="" class='px-2 py-2'>
            <h1 class='top_doners_heading'>Mark Here</h1>
            <div class="row">
                <div class="col-md-4">
                    <h3><?php
                            if (!isset($_SESSION['username'])) {
                                echo "
                    <a class='nav-link' href='login.php'>Login Please</a>
                ";
                            } else {
                                echo "
                    <a class='nav-link' href='donate.php'>" . $_SESSION['username'] . "</a>
                ";
                            }
                            ?></h3>
                </div>
                <div class="col-md-4">
                    <input type="number" value="Unit of blood (in ml)">
                </div>
                <div class="col-md-4">
                    <!-- <h3>STATUS : <span>Pending / Confirmed</span></h3> -->
                </div>
                <div class="mt-2 input-group justify-content-md-center">
                    <button type="submit" name="submit" value="" class="btn btn-success btn-lg"
                        style="width: 340px;">Mark As Donated</button>
                </div>
            </div>
        </form>
    </div>

    <?php include 'footer.php'?>
</body>

</html>