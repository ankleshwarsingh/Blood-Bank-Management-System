<?php include 'navbar.php'?>
<?php include 'links.php'?>
<style>
<?php include 'index.css';
include 'connection.php';
?>
</style>

<!-- AOS Library -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
<div class="container-fluid row mb-2">
    <!-- <form action="" class='px-2 py-2 border border-danger' data-aos="fade-up">
        <h1 class='top_doners_heading text-white bg-danger' data-aos="fade-up">Check Blood Availability</h1>
        <div class="row">
            <div class="col-md-6" data-aos="fade-up">
                <select name="city_name" id="" class="form-select">
                    <option value="">Select Your City</option>
                    <?php
                        // $select_query = "Select * from city";
                        // $result_query = mysqli_query($con, $select_query);
                        // while ($row = mysqli_fetch_assoc($result_query)) {
                        //     $city_name = $row['city_name'];
                        //     echo "<option value='$city_name'>$city_name</option>";
                        // }
                        ?>
                </select>
            </div>
            <div class="col-md-6" data-aos="fade-up">
                <select name='blood_group' class="form-select" aria-label="Default select example">
                    <option selected>Select Blood Group</option>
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
            <div class="mt-2 input-group justify-content-md-center" data-aos="fade-up">
                <button type="submit" name="submit" value="" class="btn btn-success btn-lg"
                    style="width: 340px;">Search</button>
            </div>
        </div>
    </form> -->
    <div class="col-md-2" data-aos="fade-down">
        <?php
                $sqli = "SELECT * FROM city order by city_name";
                // order by rand () limit 0,22
                if ($result = mysqli_query($con, $sqli)) {
                    if (mysqli_num_rows($result) > 0) {
                        echo '<table class="table table-bordered">';
                        echo '<thead class="bg-success">';
                        echo '<tr>';
                        echo '<th scope="col"><a href="All_doners.php" style="text-decoration: none;" class="">All Doners</a></th>';
                        echo '</tr>';
                        echo '</thead>';
                        echo '<tbody class="bg-info">';
                        while ($row = mysqli_fetch_array($result)) {
                            echo '<tr>';
                            $city_name= $row['city_name'];
                            echo '<td>' . '<a href="All_doners.php?city_name='.$city_name.'" class="text-decoration-none">' . $city_name . '</a>' . '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody>';
                        echo '</table>';
                        // Free result set
                        mysqli_free_result($result);
                    } else {
                        echo "No records found";
                    }
                } else {
                    echo "ERROR: Could not able to execute $sqli. " . mysqli_error($con);
                }
                ?>
    </div>
    <div class="col-md-10">
        <!-- Get All Doners -->
        <div class="row text-center mt-2">
            <?php
    if (!isset($_GET['city_name'])) {
     $sql = "SELECT * FROM registration order by blood DESC";
            $result = mysqli_query($con, $sql);
                while ($row = mysqli_fetch_array($result)) {
                    ?>
            <div class="col-md-3" data-aos="fade-up">
                <div class="card_style">
                    <img src="Images/<?php echo $row['image']; ?>" style='height:100px;' width="100" class='img-fluid rounded-circle mb-3 img-thumbnail shadow-sm' alt="">
                    <h2 class='text-center  pt-2'><?php echo $row ['username']; ?></h2>
                    <h5 class='text-secondary text-center text-danger'>Blood Group: <?php echo $row ['blood_group']; ?>
                    </h5>
                    <p class='text-center'>Date Of Birth: <?php echo $row ['dob']; ?></p>
                    <p class='text-center'>Mobile No.: <?php echo $row ['mobile']; ?></p>
                    <p class='text-center'>Email: <?php echo $row ['email']; ?></p>
                    <p class='text-secondary text-center'>DONETED BLOOD <span
                            class='text-danger'><?php echo $row ['blood']; ?>
                        </span>TIMES</p>
                    <h1 class='social_media text-center'>
                        <a class="" href="#" target="_blank" role="button"><i class="bi bi-twitter"></i></a>
                        <a class="" href="#" target="_blank" role="button"><i class="bi bi-facebook"></i></a>
                        <a class="" href="#" target="_blank" role="button"><i class="bi bi-instagram"></i></a>
                    </h1>
                </div>
            </div>

            <?php
}
    }
        
?>

            <!-- Get Unique Doners -->
            <?php
        if (isset($_GET['city_name'])) {
            $city_name = $_GET['city_name'];
        $sql = "SELECT * FROM registration where city='$city_name'";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) == 0) {
                echo "<h2 class='text-center text-danger' style='font-family: monotype corsiva;font-size:50px; text-align: center;'>No Doner Available</h2>";
            }
                while ($row = mysqli_fetch_array($result)) {
                    ?>
            <div class="col-md-3" data-aos="fade-up">
                <div class="card_style">
                <img src="Images/<?php echo $row['image']; ?>" style='height:100px;' width="100" class='img-fluid rounded-circle mb-3 img-thumbnail shadow-sm' alt="">
                    <h2 class='text-center  pt-2'><?php echo $row ['username']; ?></h2>
                    <h5 class='text-secondary text-center text-danger'>Blood Group: <?php echo $row ['blood_group']; ?>
                    </h5>
                    <p class='text-center'>Date Of Birth: <?php echo $row ['dob']; ?></p>
                    <p class='text-center'>Mobile No.: <?php echo $row ['mobile']; ?></p>
                    <p class='text-center'>Email: <?php echo $row ['email']; ?></p>
                    <p class='text-secondary text-center'>DONETED BLOOD <span
                            class='text-danger'><?php echo $row ['blood']; ?> </span>TIMES</p>
                    <h1 class='social_media text-center'>
                        <a class="" href="#" target="_blank" role="button"><i class="bi bi-twitter"></i></a>
                        <a class="" href="#" target="_blank" role="button"><i class="bi bi-facebook"></i></a>
                        <a class="" href="#" target="_blank" role="button"><i class="bi bi-instagram"></i></a>
                    </h1>
                </div>
            </div>
            <?php
                }
                // Free result set
                mysqli_free_result($result);
            } else {
                ?>
            <h1 class='text-center text-danger' style='font-family: monotype corsiva'>
                <?php echo "No Doner Found"; ?>
            </h1>
            <?php
            }
        }
        // Close connection
        mysqli_close($con);
        ?>
        </div>
    </div>
</div>
<?php include 'footer.php'?>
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