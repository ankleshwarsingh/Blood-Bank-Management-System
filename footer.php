<?php include 'links.php' ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Bank</title>
    <!-- AOS Library -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
</head>

<body>

    <!-- Footer Start -->

    <div class="container-fluid" data-aos="fade-up" style="background-color:red;">
        <!-- Footer -->
        <footer class="text-center text-lg-start text-white">
            <!-- Grid container -->
            <div class="container p-4 pb-0">
                <!-- Section: Links -->
                <section class="">
                    <!--Grid row-->
                    <div class="row">
                        <hr class="w-100 clearfix d-md-none" />

                        <!-- Grid column -->
                        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                            <h6 class="text-uppercase mb-4 font-weight-bold">Explore</h6>

                            <p>
                                <a class="text-white text-decoration-none" href="Index.php">Home</a>
                            </p>
                            <p>
                                <a class="text-white text-decoration-none" href="Donate.php">Donate</a>
                            </p>
                            <p>
                                <a class="text-white text-decoration-none" href="Donor.php">Donor</a>
                            </p>
                            <p>
                                <a class="text-white text-decoration-none" href="Aboutus.php">About Us</a>
                            </p>
                            <p>
                                <a class="text-white text-decoration-none" href="SignUp.php">Registration</a>
                            </p>

                        </div>
                        <!-- Grid column -->

                        <hr class="w-100 clearfix d-md-none" />

                        <!-- Grid column -->
                        <hr class="w-100 clearfix d-md-none" />

                        <!-- Grid column -->
                        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                            <h6 class="text-uppercase mb-4 font-weight-bold" id="contact">Contact</h6>
                            <p><i class="fas fa-home mr-3"></i> Buddha Institute Of Technology, Gorakhpur, Uttar
                                Pradesh, INDIA</p>
                            <p><i class="fas fa-envelope mr-3"></i></p>
                            <p><i class="fas fa-phone mr-3"></i> +91 8506820025</p>
                            <p><i class="fas fa-print mr-3"></i> +91 6387092485</p>
                        </div>
                        <!-- Grid column -->

                        <!-- Grid column -->
                        <!-- Font Awesome -->
                        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                            <h6 class="text-uppercase mb-4 font-weight-bold">Stay Connected</h6>

                            <!-- Facebook -->
                            <a class="btn btn-primary btn-floating m-1" style="background-color: #3b5998" href="#"
                                target="_blank" role="button"><i class="bi bi-facebook"></i></a>

                            <!-- Twitter -->
                            <a class="btn btn-primary btn-floating m-1" style="background-color: #55acee" href="#"
                                target="_blank" role="button"><i class="bi bi-twitter"></i></a>

                            <!-- Google -->
                            <a class="btn btn-primary btn-floating m-1" style="background-color: #dd4b39" href="#"
                                target="_blank" role="button"><i class="bi bi-google"></i></a>
                            <!-- Instagram -->
                            <a class="btn btn-primary btn-floating m-1" style="background-color: pink" href="#"
                                target="_blank" role="button"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                    <!--Grid row-->
                </section>
                <!-- Section: Links -->
            </div>
            <!-- Grid container -->
        </footer>
        <!-- Footer -->
    </div>
    <!-- Copyright -->
    <div class="text-center p-2 text-white" style='background-color:red; opacity:80%;'>
        © 2022 Copyright Blood Bank. All Rights Reserved.
    </div>
    <!-- Copyright -->
    <!-- Footer Ends -->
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