<?php
include 'connection.php';
include 'links.php';
if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $mobile = $_POST['mobile'];
  $email = $_POST['email'];
  $blood_group = $_POST['blood_group'];
  $status = $_POST['status'];
  // // select data from database
  $select_query = "Select * from blood_request where email='$email'";
  $result_select = mysqli_query($con, $select_query);
  $number = mysqli_num_rows($result_select);
  if ($number > 0) {
    echo "<script>alert('You Have Already Requested')</script>";
  } else {
  $insert_query = "insert into blood_request (name, mobile, email, blood_group, status) values ('$name', '$mobile', '$email', '$blood_group','$status')";
  $result = mysqli_query($con, $insert_query);
  if ($result) {
    echo "<script>alert('Our team will contact you soon')</script>";
  }
}
}
?>
<div class="request_blood" style='background-color:whitesmoke;'>
    <div class="container pb-3">
        <form action="" method="post" class="mb-2">
        <h1 class='text-center' data-aos="fade-up">Enter Your Detail to request for blood</h1>
            <div class="row" data-aos="zoom-in-up">
                <div class="col-md-2">
                    <div class="input-group ">
                        <input type="text" class="form-control" aria-label="Sizing example input" name="name"
                            value="" placeholder="Full Name" aria-describedby="inputGroup-sizing-default" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="input-group ">
                        <input type="text" class="form-control" aria-label="Sizing example input" name="mobile" value=""
                            placeholder="Mobile Number" aria-describedby="inputGroup-sizing-default" required>
                    </div>
                </div>
                <div class="col-md-2">

                    <div class="input-group">
                        <input type="text" class="form-control" aria-label="Sizing example input" name="email" value=""
                            placeholder="Email Address" aria-describedby="inputGroup-sizing-default" required>
                    </div>
                    <input type="hidden" name='status' value='Pending'>
                </div>
                <div class="col-md-3 pb-2">
                    <select class="form-select" name='blood_group' aria-label="Default select example" required>
                        <option>Select Your Blood Group</option>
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
                <div class="col-md-3 pb-2">
                <select name="image_category" id="" class="form-select">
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
                <div class="input-group justify-content-md-center">
                    <button type="submit" name="submit" value="" class="btn btn-danger btn-lg"
                        style="width: 340px;">Submit</button>
                </div>
            </div>
        </form>
    </div>
</div>