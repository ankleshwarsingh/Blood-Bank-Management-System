<?php
include '../connection.php';
?>
<?php
if(isset($_POST['id'])){
$id=$_REQUEST["id"];
$update_query = "UPDATE `blood_request` SET `status` = 'Approved' WHERE `id` = '$id'";
$result= mysqli_query($con, $update_query);
header("location:dashboard.php?blood_requested");
}
?>