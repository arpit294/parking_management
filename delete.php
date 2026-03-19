<?php
session_start();
include "dbconnection.php";

$id = $_GET['id'];


if (isset($_GET['id'])) {

   
    $id = $_GET['id'];
    $query = "DELETE FROM vehicle WHERE id=$id";

    if(mysqli_query($conn,$query)){
        header("Location: home.php");
        exit();
    }
}
?>