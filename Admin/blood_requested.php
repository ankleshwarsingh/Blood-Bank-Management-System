<?php include '../links.php'?>
<?php
include '../connection.php';
?>
<div class="container">
    <?php
        $sql = "SELECT * FROM blood_request where status='Pending'";
        if ($result = mysqli_query($con, $sql)) {
            if (mysqli_num_rows($result) > 0) {
                echo '<h1 class="text-center text-danger mt-3" style="font-family: monotype corsiva;">Requested For Blood</h1>';
                echo '<table class="table table-bordered table-striped">';
                echo '<thead class="">';
                echo '<tr>';
                echo '<th scope="col">Sr. No.</th>';
                echo '<th scope="col">Name</th>';
                echo '<th scope="col">Mobile</th>';
                echo '<th scope="col">Email</th>';
                echo '<th scope="col">Status</th>';
                // Pending or confirmed

                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                while ($row = mysqli_fetch_array($result)) {
                    echo '<tr>';
                    echo '<th>' . $row['id'] . '</th>';
                    echo'<td>' . $row['name'] . '</td>'; 
                    echo '<td>' . $row['mobile'] . '</td>';
                    echo '<td>' . $row['email'] . '</td>';
                    // echo '<td>' .$row['status']. '</td>';
                    ?>
                    <form action="statusupdate.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <td><input class='btn bg-warning' type="submit" name='approve' value='Pending'></td>
                    </form>
                    <?php
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
                // Free result set
                mysqli_free_result($result);
            } else {
                ?>
    <h1 class='text-center text-danger' style='font-family: monotype corsiva'>
        <?php echo "No One Is Requested For Blood"; ?>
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