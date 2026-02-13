<?php include '../links.php';
 include '../connection.php';?>
<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    echo "You Are Logged Out";
    header('location:admin_login.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DONATEYOURBLOOD</title>
    
    <!-- AOS Library -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
</head>

<body style='background-color:#fff3f5;'>
    <div class="">
        <nav class="navbar navbar-expand-lg "  style='background-color:red; height:50px;  color:white; font-size:20px;'>
            <div class="container">
                <a class="navbar-brand text-white" href="dashboard.php">Blood Bank Management System</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav justify-content-end">
                        <?php
                        if (!isset($_SESSION['admin_username'])) {
                            echo "<li class='d-flex p-2'>
                    <a class='nav-link' href='#' style='text-decoration:none; color:white;'>Welcome Guest</a>
                </li>";
                        } else {
                            echo "<li class='d-flex p-2'>
                    <a class='nav-link' href='#' style='text-decoration:none; color:white;'>Welcome " . $_SESSION['admin_username'] . "</a>
                </li>";
                        }
                        if (!isset($_SESSION['admin_username'])) {
                            echo "<li class='d-flex p-2'>
                    <a class='nav-link' href='admin_login.php' style='text-decoration:none; color:white;'>Login</a>
                </li>";
                        } else {
                            echo "<li class='d-flex p-2'>
                    <a class='nav-link' href='admin_logout.php' style='text-decoration:none; color:white;'>Logout</a>
                </li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- <div class='d-flex align-items-center' style='background-color:red; height:50px;  color:white; font-size:20px;'>
            <div class="head" style="padding-left:100px;">Blood Bank
                Management System
                </div>
        </div> -->
        <div class="container-fluid row">
            <div class="col-md-2" style='background-color:hsl(240, 0%, 25%); height:910px;'>
                <ul class="" style='font-size:20px;'>
                    <li class="d-flex p-2"><a href="../index.php" style='text-decoration:none; color:white;'>Home</a>
                    </li>
                    <li class="d-flex p-2"><a href="dashboard.php" style='text-decoration:none; color:white;'>Blood
                            Stock</a></li>
                    <li class="d-flex p-2"><a href="dashboard.php?all_doners"
                            style='text-decoration:none; color:white;'>Donor</a></li>
                    <li class="d-flex p-2"><a href="dashboard.php?all_patient"
                            style='text-decoration:none; color:white;'>Patient</a></li>
                    <li class="d-flex p-2"><a href="dashboard.php?blood_requested"
                            style='text-decoration:none; color:white;'>Blood Request</a></li>
                    <li class="d-flex p-2"><a href="dashboard.php?confirmed"
                            style='text-decoration:none; color:white;'>Confirmed</a>
                    </li>
                    <li class="d-flex p-2"><a href="dashboard.php?insert_city"
                            style='text-decoration:none; color:white;'>Add New City</a>
                    </li>
                    <li class="d-flex p-2"><a href="dashboard.php?manage_city"
                            style='text-decoration:none; color:white;'>Manage Cities</a>
                    </li>

                </ul>
            </div>
            <div class="col-md-10">
                <div class="row pt-3" >
                    <div class="card mx-auto col-md-3 text-dark mb-3" style="max-width: 18rem;" >
                        <div class="card-body">
                            <h1 class="card-title text-end">A+<i class="bi text-danger bi-droplet-fill"></i></h1>
                            <?php
                            $dashboard_doner = "SELECT * FROM `registration` where blood_group='A+'";
                            $dashboard_doner_run = mysqli_query($con, $dashboard_doner);
                            if ($total_doner = mysqli_num_rows($dashboard_doner_run))
                            {
                                ?>
                            <h5 class='card-text'><?php echo $total_doner ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>0</h5>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card mx-auto col-md-3 text-dark mb-3" style="max-width: 18rem;">

                        <div class="card-body">
                            <h1 class="card-title text-end">B+<i class="bi bi-droplet-fill text-danger"></i></h1>
                            <?php
                            $dashboard_doner = "SELECT * FROM `registration` where blood_group='B+'";
                            $dashboard_doner_run = mysqli_query($con, $dashboard_doner);
                            if ($total_doner = mysqli_num_rows($dashboard_doner_run))
                            {
                                ?>
                            <h5 class='card-text'><?php echo $total_doner ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>0</h5>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card mx-auto col-md-3 text-dark mb-3" style="max-width: 18rem;">
                        <div class="card-body">
                            <h1 class="card-title text-end">O+<i class="bi bi-droplet-fill text-danger"></i></h1>
                            <?php
                            $dashboard_doner = "SELECT * FROM `registration` where blood_group='O+'";
                            $dashboard_doner_run = mysqli_query($con, $dashboard_doner);
                            if ($total_doner = mysqli_num_rows($dashboard_doner_run))
                            {
                                ?>
                            <h5 class='card-text'><?php echo $total_doner ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>0</h5>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card mx-auto col-md-3 text-dark mb-3" style="max-width: 18rem;">

                        <div class="card-body">
                            <h1 class="card-title text-end">AB+<i class="bi bi-droplet-fill text-danger"></i></h1>
                            <?php
                            $dashboard_doner = "SELECT * FROM `registration`where blood_group='AB+'";
                            $dashboard_doner_run = mysqli_query($con, $dashboard_doner);
                            if ($total_doner = mysqli_num_rows($dashboard_doner_run))
                            {
                                ?>
                            <h5 class='card-text'><?php echo $total_doner ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>0</h5>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card mx-auto col-md-3 text-dark mb-3" style="max-width: 18rem;">

                        <div class="card-body">
                            <h1 class="card-title text-end">A-<i class="bi bi-droplet-fill text-danger"></i></h1>
                            <?php
                            $dashboard_doner = "SELECT * FROM `registration` where blood_group='A-'";
                            $dashboard_doner_run = mysqli_query($con, $dashboard_doner);
                            if ($total_doner = mysqli_num_rows($dashboard_doner_run))
                            {
                                ?>
                            <h5 class='card-text'><?php echo $total_doner ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>0</h5>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card mx-auto text-dark mb-3" style="max-width: 18rem;">

                        <div class="card-body">
                            <h1 class="card-title text-end">B-<i class="bi bi-droplet-fill text-danger"></i></h1>
                            <?php
                            $dashboard_doner = "SELECT * FROM `registration` where blood_group='B-'";
                            $dashboard_doner_run = mysqli_query($con, $dashboard_doner);
                            if ($total_doner = mysqli_num_rows($dashboard_doner_run))
                            {
                                ?>
                            <h5 class='card-text'><?php echo $total_doner ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>0</h5>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card mx-auto bg-light mb-3" style="max-width: 18rem;">

                        <div class="card-body">
                            <h1 class="card-title text-end">O-<i class="bi bi-droplet-fill text-danger"></i></h1>
                            <?php
                            $dashboard_doner = "SELECT * FROM `registration`where blood_group='O-'";
                            $dashboard_doner_run = mysqli_query($con, $dashboard_doner);
                            if ($total_doner = mysqli_num_rows($dashboard_doner_run))
                            {
                                ?>
                            <h5 class='card-text'><?php echo $total_doner ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>0</h5>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card mx-auto text-dark  mb-3" style="max-width: 18rem;">

                        <div class="card-body">
                            <h1 class="card-title text-end">AB-<i class="bi bi-droplet-fill text-danger"></i></h1>
                            <?php
                            $dashboard_doner = "SELECT * FROM `registration` where blood_group='AB-'";
                            $dashboard_doner_run = mysqli_query($con, $dashboard_doner);
                            if ($total_doner = mysqli_num_rows($dashboard_doner_run))
                            {
                                ?>
                            <h5 class='card-text'><?php echo $total_doner ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>0</h5>";
                            }
                            ?>
                        </div>
                    </div>

                    <!-- <div class="row pt-3">
                    <div class="col-md-3 bg-danger"
                        style='border:1px solid black; height:150px; margin-left:10px; margin-bottom:10px;'>

                    </div>
                    <div class="col-md-3 bg-secondary"
                        style='border:1px solid black; height:150px; margin-left:10px; margin-bottom:10px;'></div>
                    <div class="col-md-3 bg-success"
                        style='border:1px solid black;height:150px; margin-left:10px; margin-bottom:10px;'></div>
                    <div class="col-md-3 bg-primary"
                        style='border:1px solid black;height:150px; margin-left:10px; margin-bottom:10px;'></div>
                        <div class="col-md-3 bg-danger"
                        style='border:1px solid black; height:150px; margin-left:10px; margin-bottom:10px;'>

                    </div>
                    <div class="col-md-3 bg-secondary"
                        style='border:1px solid black; height:150px; margin-left:10px; margin-bottom:10px;'></div>
                    <div class="col-md-3 bg-success"
                        style='border:1px solid black;height:150px; margin-left:10px; margin-bottom:10px;'></div>
                    <div class="col-md-3 bg-primary"
                        style='border:1px solid black;height:150px; margin-left:10px; margin-bottom:10px;'></div> 
                        </div> -->
                </div>
                <hr>
                <div class="row">
                    <div class="card mx-auto text-light bg-primary mb-3" style="max-width: 18rem;">
                        <div class="card-body">
                            <h1 class='text-end'><i class="bi bi-people-fill text-light "></i></h1>
                            <h6 class="card-text">Total Donors</h6>
                            <?php
                            $dashboard_doner = "SELECT * FROM `registration`";
                            $dashboard_doner_run = mysqli_query($con, $dashboard_doner);
                            if ($total_doner = mysqli_num_rows($dashboard_doner_run))
                            {
                                ?>
                            <h5 class='card-text text-white'><?php echo $total_doner ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>No Doner</h5>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card mx-auto text-light bg-warning mb-3" style="max-width: 18rem;">
                        <div class="card-body">
                            <h1 class='text-end'><i class="bi bi-arrow-clockwise text-light"></i></h1>
                            <h6 class="card-text">Total Requests</h6>
                            <?php
                            $dashboard_request = "SELECT * FROM `blood_request` where status='Pending'";
                            $dashboard_request_run = mysqli_query($con, $dashboard_request);
                            if ($total_request = mysqli_num_rows($dashboard_request_run))
                            {
                                ?>
                            <h5 class='card-text text-white'><?php echo $total_request ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>No Request</h5>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card mx-auto text-light bg-success mb-3" style="max-width: 18rem;">
                        <div class="card-body">
                            <h1 class='text-end'><i class="bi bi-check-circle-fill text-light "></i></h1>
                            <h6 class="card-text">Approved Requests</h6>
                            <?php
                            $dashboard_approved = "SELECT * FROM `blood_request` where status='Approved'";
                            $dashboard_approved_run = mysqli_query($con, $dashboard_approved);
                            if ($total_approved = mysqli_num_rows($dashboard_approved_run))
                            {
                                ?>
                            <h5 class='card-text text-white'><?php echo $total_approved ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>No Approved</h5>";
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card mx-auto bg-danger text-light mb-3" style="max-width: 18rem;">

                        <div class="card-body">
                            <h1 class='text-end'><i class="bi text-light bi-droplet-fill"></i></h1>
                            <h6 class="card-text">Total Blood Unit</h6>
                            <?php
                            $dashboard_blood_unit = "SELECT * FROM `registration`";
                            $dashboard_blood_unit_run = mysqli_query($con, $dashboard_blood_unit);
                            if ($total_blood_unit = mysqli_num_rows($dashboard_blood_unit_run))
                            {
                                ?>
                            <h5 class='card-text text-white'><?php echo $total_blood_unit ?></h5>
                            <?php
                            }
                            else{
                                echo "<h5 class='card-text'>No Blood Unit</h5>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="container">
                    <?php
            if (isset($_GET['blood_requested'])) {
                include('blood_requested.php');
            }
            if (isset($_GET['all_doners'])) {
                include('all_doners.php');
            }
            if (isset($_GET['all_patient'])) {
                include('all_patient.php');
            }
            if (isset($_GET['confirmed'])) {
                include('confirmed.php');
            }
            if (isset($_GET['insert_city'])) {
                include('insert_city.php');
            }
            if (isset($_GET['manage_city'])) {
                include('manage_city.php');
            }
            ?>
                </div>
            </div>

        </div>

    </div>
    <!-- AOS Library -->
    <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/highlight.js/8.6/highlight.min.js"></script>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- <script src="http://localhost:3002/dist/aos.js"></script> -->

    <script>
    AOS.init({
        easing: 'ease-out-back',
        duration: 1000
    });
    </script>

    <script>
    hljs.initHighlightingOnLoad();

    $('.hero__scroll').on('click', function(e) {
        $('html, body').animate({
            scrollTop: $(window).height()
        }, 1200);
    });
    </script>
    <!-- AOS Library Ends -->


</body>

</html>