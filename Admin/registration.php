<?php
session_start();
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Admin Registration DONATEYOURBLOOD</title>
    <?php include '../links.php' ?>
    <?php include '../connection.php' ?>
</head>

<body class="bg-light">
    <?php

    if (isset($_POST['submit'])) {
        $username = mysqli_real_escape_string($con, $_POST['admin_username']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $mobile = mysqli_real_escape_string($con, $_POST['mobile']);
        $password = mysqli_real_escape_string($con, $_POST['password']);
        $cpassword = mysqli_real_escape_string($con, $_POST['cpassword']);

        $pass = password_hash($password, PASSWORD_BCRYPT);
        $cpass = password_hash($cpassword, PASSWORD_BCRYPT);
        $emailquery = "select * from admin_registration where email='$email'";
        $query = mysqli_query($con, $emailquery);
        $emailcount = mysqli_num_rows($query);
        if ($emailcount > 0) {
    ?>
            <script>
                alert("Email Already Exist");
            </script>
            <?php
        } else {
            if ($password === $cpassword) {

                $insertquery = "insert into admin_registration(admin_username, email, mobile, password, cpassword) values('$username','$email','$mobile','$pass','$cpass')";
                $iquery = mysqli_query($con, $insertquery);
            ?>
                <script>
                    alert("Registered Successfully");
                </script>
            <?php
            } else {
            ?>
                <script>
                    alert("Password is not matching");
                </script>
    <?php
            }
        }
    }
    ?>





    <!-- <div class="container-fluid bg-warning pb-5 pt-3" style="height: 100%;"> -->
    <div class="container-fluid d-flex justify-content-center content-align-center pt-3">
        <div class="row border container py-4">
            <div class="col-md-6 ">
                <div><img style="width: 100%;" src="../Images/logo.jpg" alt=""></div>
            </div>
            <div class="col-md-6 content-align-center justify-content-center">

                <h1 class="text-center pt-5 text-light">Donate The Blood, Save The Life</h1>
                <h3 class="text-center pb-2">Sign Up To Access Your Dashboard</h3>
                <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-user"></i></span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="admin_username" value="" placeholder="Full Name" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-envelope"></i></span>
                            <input type="email" class="form-control" aria-label="Sizing example input" name="email" value="" placeholder="Email Address" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-phone"></i></span>
                            <input type="number" class="form-control" aria-label="Sizing example input" name="mobile" value="" placeholder="Mobile Number" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                   
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-lock"></i></span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="password" value="" placeholder="Create Password" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-lock"></i></span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="cpassword" value="" placeholder="Repeat Password" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3 mt-2 justify-content-md-center">
                            <button type="submit" name="submit" value="" class="btn btn-primary btn-lg" style="width: 340px;">Create Account</button>
                        </div>
                    </div>

                </form>



                <p class="text-center">Have an account?<a href="admin_login.php"> Log In</a></p>
                <p class="text-center">Are You a Donor?<a href="../SignUp.php"> SignUp Here</a></p>
            </div>
        </div>
    </div>

</body>

</html>