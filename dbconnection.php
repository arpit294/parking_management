<?php 

$conn = mysqli_connect("localhost", "root", "", "parking");
if ($conn) {

    // echo "connected successfully";
} else {
    die("Connection failed: " . mysqli_connect_error());
}

?>


