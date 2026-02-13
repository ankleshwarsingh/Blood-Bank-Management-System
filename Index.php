<?php include 'links.php';
include 'connection.php';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DONATEYOURBLOOD</title>
    <link href='index.css' rel='stylesheet'>
    <!-- AOS Library -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
</head>

<body>
    <?php include 'Navbar.php'?>
    <div class='index-background'>
        <h1 class='main-heading text-white' data-aos="zoom-in-up">Donate The Blood, Save The Life</h1>
        <div class="container facts text-white rounded border mt-5" data-aos="fade-up">
            <h1 class='fact-heading'>Facts About Blood</h1>
            <div class="fact-paragraph">
                <p># One unit of donated blood can save up to three lives.</p>
                <p># You can donate blood every three months. It only takes 48 hours for your body fluids to be
                    completely
                    replenished.</p>
                <p># Scientists have estimated the volume of blood in the human body to be eight percent of body weight.
                </p>
                <p># There are 100,000 miles of blood vessels in an adult human body.</p>
                <p># A red blood cell can make a complete circuit of your body in 30 seconds.</p>
                <p># White blood cells make up about 1% of your blood.</p>
            </div>
        </div>
    </div>
    <?php include 'request_blood.php'?>
    <div class="container">
        <div class="row text-center mt-2">
        <h1 class='top_doners_heading' data-aos="fade-up">Top Doners</h1>
            
        <?php
        $sql = "SELECT * FROM registration ORDER BY blood DESC limit 4";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
                    ?>
                    <div class="col-md-3" data-aos="fade-up">
            <div class="card_style">
            <img src="Images/<?php echo $row['image']; ?>" style='height:100px;' width="100" class='img-fluid rounded-circle mb-3 img-thumbnail shadow-sm' alt="">
                <h2 class='text-center  pt-2'><?php echo $row ['username']; ?></h2>
                <h5 class='text-secondary text-center text-danger'>Blood Group: <?php echo $row ['blood_group']; ?></h5>
                <p class='text-center'>Date Of Birth: <?php echo $row ['dob']; ?></p>
                <p class='text-center'>Mobile No.: <?php echo $row ['mobile']; ?></p>
                <p class='text-center'>Email: <?php echo $row ['email']; ?></p>
                <p class='text-secondary text-center'>DONETED BLOOD <span class='text-danger'><?php echo $row ['blood']; ?> </span>TIMES</p>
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
                <h1 class='text-center text-danger'style='font-family: monotype corsiva'>
                <?php echo "No Doner Found"; ?>
                </h1>
                <?php
                
            }
        } else {
            echo "ERROR: Could not able to execute $sql. " . mysqli_error($con);
        }
        // Close connection
        mysqli_close($con);
        ?>

        </div>

        <div class="" data-aos="zoom-in-up">
            <!-- Learn About Donation -->
            <div class="row mt-3 mb-3">
                <div class="col-md-8">
                    <img class='img-fluid' src="Images/blood doner.jpg" alt="">
                </div>
                <div class="col-md-4 pt-2 border">
                    <h5 class='bg-danger text-white py-1' style='padding-left:10px;'>Compatible Blood Type Doner</h5>
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Blood Type</th>
                                <th scope="col">Donate Blood To</th>
                                <th scope="col">Receive Blood From</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row">A+</th>
                                <td>A+ AB+</td>
                                <td>A+ A- O+ O-</td>
                            </tr>
                            <tr>
                                <th scope="row">O+</th>
                                <td>O+ A+ B+ AB+</td>
                                <td>O+ O-</td>
                            </tr>
                            <tr>
                                <th scope="row">B+</th>
                                <td>B+ AB+</td>
                                <td>B+ B- O+ O-</td>
                            </tr>
                            <tr>
                                <th scope="row">AB+</th>
                                <td>AB+</td>
                                <td>Everyone</td>
                            </tr>
                            <tr>
                                <th scope="row">A-</th>
                                <td>A+ A- AB+ AB-</td>
                                <td>A- O-</td>
                            </tr>
                            <tr>
                                <th scope="row">O-</th>
                                <td>Everyone</td>
                                <td>O-</td>
                            </tr>
                            <tr>
                                <th scope="row">B-</th>
                                <td>B+ B- AB- AB+</td>
                                <td>B- O-</td>
                            </tr>
                            <tr>
                                <th scope="row">AB-</th>
                                <td>AB+ AB-</td>
                                <td>AB- A- B- O-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    
    <!-- Types of Donation -->
    <div class="row" style='background:whitesmoke;'>
        <div class="">
            <h1 class='text-center' data-aos="fade-up">Types Of Donation</h1>
            <p class='text-center' data-aos="fade-up">The average human body contains about five liters of blood, which is made of
                several cellular and non-cellular components such as Red blood cell, Platelet, and Plasma.

                Each type of component has its unique properties and can be used for different indications. The
                donated blood is separated into these components by the blood centre and one donated unit can
                save
                upto four lives depending on the number of components separated from your blood.</p>
        </div>
    </div>
    </div>
    <?php include 'footer.php' ?>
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