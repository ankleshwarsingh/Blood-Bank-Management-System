  <?php session_start(); ?>
  <!-- AOS Library -->
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
  <style>
<?php include 'index.css';?>
  </style>
  <nav class="navbar navbar-expand-lg" data-aos="fade-down" style='background-color:white;'>
      <div class="container">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01"
              aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
              <a class="navbar-brand" style='color:orangered;' href="index.php"><b>DONATEYOURBLOOD</b></a>
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                  <li class="nav-item">
                      <a class="nav-link" href="Index.php">Home</a>
                  </li>
                  <li class="nav-item">
                      <!-- <a class="nav-link" href="Donate.php">Donate</a> -->
                      <?php
                      if (isset($_SESSION['username'])) { echo "<li class='nav-item'>
                    <a class='nav-link' href='Donate.php'>Donate</a>
                </li>";
                            }
                            ?>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="All_doners.php">All Doners</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="AboutUs.php">About Us</a>
                  </li>
                  
                  <?php
                            
                            
                            if (!isset($_SESSION['username'])) {
                                echo "<li class='nav-item'>
                    <a class='nav-link' href='#'>Welcome Guest</a>
                </li>";
                            } else {
                                echo "<li class='nav-item'>
                    <a class='nav-link' href='#'>Welcome " . $_SESSION['username'] . "</a>
                </li>";
                            }
                            if (!isset($_SESSION['username'])) {
                                echo "<li class='nav-item'>
                    <a class='nav-link' href='login.php'>Login</a>
                </li>";
                            } else {
                                echo "<li class='nav-item'>
                    <a class='nav-link' href='logout.php'>Logout</a>
                </li>";
                            }
                            ?>
              </ul>
          </div>
      </div>
  </nav>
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