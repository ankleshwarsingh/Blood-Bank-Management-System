<?php
include '../connection.php';
include '../links.php';
if (isset($_POST['insert_city'])) {
  $city_name = $_POST['city_name'];
  // // select data from database
  $select_query = "Select * from city where city_name='$city_name'";
  $result_select = mysqli_query($con, $select_query);
  $number = mysqli_num_rows($result_select);
  if ($number > 0) {
    echo "<script>alert('This Category is present inside the database')</script>";
  } else {
  $insert_query = "insert into city (city_name) values ('$city_name')";
  $result = mysqli_query($con, $insert_query);
  if ($result) {
    echo "<script>alert('City name has been inserted successfully')</script>";
  }
}
}
?>
<h1 class="text-center text-success" style="font-family: monotype corsiva;" data-aos="fade-up">Insert City Name</h1>
<form action="" method="post" class="mb-2" data-aos="fade-up">
    <div class="input-group w-90 mb-2">
        <span class="input-group-text bg-info" id="basic-addon1"><i class="fa-solid fa-receipt"></i></span>
        <input type="text" class="form-control" name="city_name" placeholder="Insert City" aria-label="City"
            aria-describedby="basic-addon1">
    </div>
    <div class="input-group w-10 mb-2 m-auto">
        <input type="submit" class="p-2 my-3 border-0 bg-info" name="insert_city" value="Insert City Name">
    </div>
</form>