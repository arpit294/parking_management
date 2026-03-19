<?php
session_start();
include "dbconnection.php";
$query = "SELECT * FROM vehicle";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle System</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            background: #0B1A2B;
            color: white;
            font-family: Arial;
        }

        .container-box {
            max-width: 1000px;
            width: 95%;
            margin: auto;
            margin-top: 60px;
            padding: 30px;
            border-radius: 10px;
            background: #132a44;
        }
    </style>
</head>

<body>

    <div class="container-box">

        <!-- Button trigger modal -->
        <button type="button" id="addVehicleBtn" class="btn btn-primary">
            Add Vehicle
        </button>

        <!-- Modal -->
        <div class="modal fade" id="myModal">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title text-dark">Add registration</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body" id="modalContent">
                        <!-- AJAX content will load here -->
                    </div>

                </div>
            </div>
        </div>
        <h2>Vehicle List</h2>

        <div class="table-responsive">
            <table class="table table-dark table-bordered">

                <tr>
                    <th>ID</th>
                    <th>Vehicle Number</th>
                    <th>Vehicle Type</th>
                    <th>Entry Time</th>
                    <th>Exit Time</th>
                    <th>Total Amount</th>
                    <th>Created</th>
                    <th>action</th>
                </tr>

                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {

                        $total_amount = NULL;

                        if (!empty($row['exit_time'])) {
                            $entry = strtotime($row['entry_time']);
                            $exit = strtotime($row['exit_time']);
                            $hours = ceil(($exit - $entry) / 3600);

                            if ($row['vehical_type'] == 'bike') {
                                $total_amount = $hours * 40;
                            } elseif ($row['vehical_type'] == 'car') {
                                $total_amount = $hours * 20;
                            }
                        }
                ?>

                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= $row['vehical_number']; ?></td>
                            <td><?= $row['vehical_type']; ?></td>
                            <td><?= $row['entry_time']; ?></td>
                            <td><?= $row['exit_time']; ?></td>
                            <td><?= $total_amount; ?></td>
                            <td><?= $row['created']; ?></td>
                                <td>

                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>

                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Delete</a>

                            </td>

                        </tr>

                <?php
                    }
                }
                ?>
            </table>
        </div>

    </div>


    <script>

        $(document).ready(function() {

            $("#addVehicleBtn").click(function() {

                $.ajax({
                    url: "add.php",
                    type: "POST",

                    success: function(response) {

                            $("#myModal").modal("show");
                        $("#modalContent").html(response);
                     


                       
                    }
                });

            });

          
        });
    </script>

</body>

</html>