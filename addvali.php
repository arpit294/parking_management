<?php
session_start();
// include "dbconnection.php";

// if (isset($_POST['submit'])) {

//     $vnumber = $_POST['vnumber'];
//     $vtype = $_POST['vtype'];
//     $entry_time = $_POST['entry_time'];

//     $_SESSION['vnumber'] = $vnumber;
//     $_SESSION['vtype'] = $vtype;
//     $_SESSION['entry_time'] = $entry_time;
    

//     $valid = true;

//     if (empty($vnumber)) {
//         $_SESSION['vnumberErr'] = "Title must be filled out.";
//         $valid = false;
//     }

//     if (empty($vtype)) {
//         $_SESSION['vtypeErr'] = "Due date must be selected";
//         $valid = false;
//     }

//     if (empty($entry_time)){
//         $_SESSION['entry_timeErr'] = "enter valid entry time";
//         $valid = false;
//     }

//     if (!$valid) {
//         header("Location:add.php");
//         exit();
//     }

//     if ($valid) {
//         $query = "INSERT INTO vehicle(vehical_number,vehical_type,entry_time)
//               VALUES('$vnumber','$vtype','$entry_time')";

//     $result = mysqli_query($conn, $query);

//     unset($_SESSION['vnumber']);
//     unset($_SESSION['vtype']);
//     unset($_SESSION['entry_timeErr']);
//     header("Location:home.php");
//     }
//     if(!$valid){
//         header("Location:add.php");
//     }
    
// }
?>
<?php
include "dbconnection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $vnumber = $_POST['vnumber'];
    $vtype = $_POST['vtype'];
    $entry_time = $_POST['entry_time'];

     $valid = true;

    if (empty($vnumber)) {
        $_SESSION['vnumberErr'] = "Title must be filled out.";
        $valid = false;
    }

    if (empty($vtype)) {
        $_SESSION['vtypeErr'] = "Due date must be selected";
        $valid = false;
    }

    if (empty($entry_time)){
        $_SESSION['entry_timeErr'] = "enter valid entry time";
        $valid = false;
    }

    if(!$valid){
        return;
    }

    $query = "INSERT INTO vehicle (vehical_number, vehical_type, entry_time) 
              VALUES ('$vnumber', '$vtype', '$entry_time')";

    if(mysqli_query($conn, $query)){
        echo "Data Inserted Successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>