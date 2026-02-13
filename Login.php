<?php
ob_start();
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>DONATEYOURBLOOD</title>
    <?php include 'links.php' ?>
    <?php include 'connection.php' ?>
</head>

<body class="bg-light">

<?php include 'navbar.php' ?>
    <?php

    if (isset($_POST['submit'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $email_search = "select * from registration where email='$email'";
        $query = mysqli_query($con, $email_search);
        $email_count = mysqli_num_rows($query);
        if ($email_count) {
            $email_pass = mysqli_fetch_assoc($query);
            $db_pass = $email_pass['password'];

            $_SESSION['username'] = $email_pass['username'];

            $pass_decode = password_verify($password, $db_pass);
            if ($pass_decode) {
                echo "Login Successful";
                if (isset($_POST['rememberme'])) {
                    header('location:index.php');
                    setcookie('emailcookie', $email, time() + 86400);
                    setcookie('passwordcookie', $password, time() + 86400);
    
    //             <script>
    //                 location.replace("index.php");
    //             </script>
                    } else {
                        header('location:index.php');
                    }
            } else {
                echo "Password is Incorrect";
            }
        } else {
            echo "Invalid Email";
        }
    }
    ?>
    <div class="container-fluid d-flex justify-content-center content-align-center pt-3 pb-2">
        <div class="row border container py-4">
            <div class="col-md-6 ">
                <div><img style="width: 100%;" src="Images/logo.jpg" alt=""></div>
            </div>
            <div class="col-md-6 content-align-center justify-content-center">
                <h1 class="text-center pt-5">Login</h1>
                <h3 class="text-center pb-2 text-light">Donate The Blood, Save The Life</h3>
                <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST">
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-envelope"></i></span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="email" value="<?php if (isset($_COOKIE['emailcookie'])) {
                                                                                                                                echo $_COOKIE['emailcookie'];
                                                                                                                            } ?>" placeholder="Email ID" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3 ">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i class="fa fa-lock"></i></span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="password" value="<?php if (isset($_COOKIE['passwordcookie'])) {
                                                                                                                                    echo $_COOKIE['passwordcookie'];
                                                                                                                                } ?>" placeholder="Enter Password" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <input type="checkbox" name="rememberme"> Remember Me
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3 mt-2 justify-content-md-center">
                            <button type="submit" name="submit" value="" class="btn btn-primary btn-lg" style="width: 340px;">Login Now</button>
                        </div>
                    </div>

                </form>
                <p class="text-center">Forget Password? Don't Worry<a href="forget_password.php"> Click Here</a></p>
                <p class="text-center">Don't have an account?<a href="SignUp.php"> SignUp Here</a></p>
            </div>

        </div>
    </div>
    <?php include 'footer.php' ?>

</body>

</html>