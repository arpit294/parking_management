<?php
session_start();
include "dbconnection.php";


$id = isset($_GET['id']) ? $_GET['id'] : "";
$exit_time = isset($_POST['exit_time']) ? $_POST['exit_time'] : "";


if (isset($_POST['submit'])) {

    $vnumber = $_POST['vnumber'];
    $vtype = $_POST['vtype'];
    $entry_time = $_POST['entry_time'];



    $_SESSION['vnumber'] = $vnumber;
    $_SESSION['vtype'] = $vtype;
    $_SESSION['entry_time'] = $entry_time;


    $valid = true;

    if (empty($vnumber)) {
        $_SESSION['vnumberErr'] = "enter vehicle number";
        $valid = false;
    }

    if (empty($vtype)) {
        $_SESSION['vtypeErr'] = "vehicle type must selected";
        $valid = false;
    }

    if (empty($entry_time)) {
        $_SESSION['entry_timeErr'] = "enter valid entry time";
        $valid = false;
    }

    if ($entry_time == NULL){
        $_SESSION['exit_timeErr'] = "enter valid exit time";
    }

    if ($valid) {
        $query = "UPDATE vehicle 
                  SET vehical_number = '$vnumber', 
                      vehical_type = '$vtype', 
                      entry_time = '$entry_time', 
                      exit_time = '$exit_time' 
                  WHERE id = '$id'";

        $result = mysqli_query($conn, $query);

        if ($result) {
            header("Location:home.php");
            exit();
        }
    }
    if (!$valid) {
        header('Location:edit.php');
        exit();
    }
}

