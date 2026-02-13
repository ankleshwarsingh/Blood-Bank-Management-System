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
    <?php

    if (isset($_POST['submit'])) {
        $username = mysqli_real_escape_string($con, $_POST['username']);
        $blood_group = mysqli_real_escape_string($con, $_POST['blood_group']);
        $dob = mysqli_real_escape_string($con, $_POST['dob']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $mobile = mysqli_real_escape_string($con, $_POST['mobile']);
        $blood = mysqli_real_escape_string($con, $_POST['blood']);
        $city = mysqli_real_escape_string($con, $_POST['city']);
        $password = mysqli_real_escape_string($con, $_POST['password']);
        $cpassword = mysqli_real_escape_string($con, $_POST['cpassword']);
        $pass = password_hash($password, PASSWORD_BCRYPT);
        $cpass = password_hash($cpassword, PASSWORD_BCRYPT);
        // Accessing Images
        $image = $_FILES['image']['name'];
        // Accessing Image Temp Name
        $tmp_image = $_FILES['image']['tmp_name'];
        $emailquery = "select * from registration where email='$email'";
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
                move_uploaded_file($tmp_image, "Images/$image");
                $insertquery = "insert into registration(username, blood_group, dob, email, mobile,blood, city, password, cpassword, image) values('$username','$blood_group','$dob','$email','$mobile','$blood','$city','$pass','$cpass','$image')";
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
    <div class="container-fluid d-flex justify-content-center content-align-center pb-2" data-aos="zoom-in">
        <div class="row border container py-4">
            <div class="col-md-6 ">
                <div><img style="width: 100%;" src="Images/logo.jpg" alt=""></div>
            </div>
            <div class="col-md-6 content-align-center justify-content-center">
                <h1 class="text-center ">Create Account</h1>
                <h3 class="text-center pb-2 text-danger">Donate The Blood, Save The Life</h3>
                <form action="<?php echo htmlentities($_SERVER['PHP_SELF']); ?>" method="POST" enctype='multipart/form-data'>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default"><i
                                    class="bi bi-user"></i></span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="username"
                                value="" placeholder="Full Name" aria-describedby="inputGroup-sizing-default" required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <select class="form-select " name='blood_group' aria-label="Default select example"
                                required>
                                <option selected>Select Your Blood Group</option>
                                <option value="A+">A+</option>
                                <option value="O+">O+</option>
                                <option value="B+">B+</option>
                                <option value="AB+">AB+</option>
                                <option value="A-">A-</option>
                                <option value="O-">O-</option>
                                <option value="B-">B-</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-sm">Date Of Birth</span>
                            <input type="date" class="form-control" aria-label="Sizing example input" name="dob"
                                value="" placeholder="Date Of Birth" aria-describedby="inputGroup-sizing-default"
                                required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default">@</span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="email"
                                value="" placeholder="Email Address" aria-describedby="inputGroup-sizing-default"
                                required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default">+91</span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="mobile"
                                value="" placeholder="Mobile Number" aria-describedby="inputGroup-sizing-default"
                                required>
                            <input type="hidden" name='blood' value='0'>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <select name="city" id="" class="form-select" required>
                                <option value="">Select Your City</option>
                                <?php
                        $select_query = "Select * from city order by city_name";
                        $result_query = mysqli_query($con, $select_query);
                        while ($row = mysqli_fetch_assoc($result_query)) {
                            $city_name = $row['city_name'];
                            echo "<option value='$city_name'>$city_name</option>";
                        }
                        ?>
                            </select>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default">Your Image</span>
                            <input type="file" name="image" id="image" class="form-control" required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default">#</span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="password"
                                value="" placeholder="Create Password" aria-describedby="inputGroup-sizing-default"
                                required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-default">#</span>
                            <input type="text" class="form-control" aria-label="Sizing example input" name="cpassword"
                                value="" placeholder="Repeat Password" aria-describedby="inputGroup-sizing-default"
                                required>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="input-group mb-3 mt-2 justify-content-md-center">
                            <button type="submit" name="submit" value="" class="btn btn-primary btn-lg"
                                style="width: 340px;">Create Account</button>
                        </div>
                    </div>
                </form>



                <p class="text-center">Have an account?<a href="login.php"> Log In</a></p>
                <p class="text-center">Are You a Doctor?<a href="Admin/registration.php"> SignUp Here</a></p>

            </div>

        </div>
    </div>
    <?php include 'footer.php'?>
</body>

</html>