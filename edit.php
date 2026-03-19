<?php
session_start();
include "dbconnection.php";

$id = isset($_GET['id']) ? $_GET['id'] : "";


                          

$query = "SELECT * FROM vehicle WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vehicle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f8f9fa;
        }

        .task-box {
            width: 350px;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .err-msg {
            color: red;
            font-size: 0.8rem;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <div class="task-box">
        <form action="editvali.php?id=<?php echo $id; ?>" method="post">

            <h2 class="text-center mb-4">Edit registration</h2>

            <div class="mb-3">
                <label class="form-label">Vehicle Number</label>
                <input type="text" class="form-control" name="vnumber"
                    value="<?php echo $row['vehical_number'] ?? '' ?>">
                <span class="error vnumberErr"><?php echo $_SESSION['vnumberErr'] ?? '';
                                                unset($_SESSION['vnumberErr']); ?></span>
            </div>

            <div class="mb-3">
                <label class="form-label">Vehicle Type</label>
                <select class="form-select" name="vtype">
                    <option value="">select vehicle type</option>
                    <option value="car" <?php if ($row['vehical_type'] == 'car') echo 'selected'; ?>>car</option>
                    <option value="bike" <?php if ($row['vehical_type'] == 'bike') echo 'selected'; ?>>bike</option>
                </select>
                <span class="error vtypeErr"><?php echo $_SESSION['vtypeErr'] ?? '';
                                                unset($_SESSION['vtypeErr']); ?></span>
            </div>

            <div class="mb-3">
                <label class="form-label">Entry Time</label>
                <input type="datetime-local" class="form-control" name="entry_time"
                    value="<?php echo date('Y-m-d\TH:i', strtotime($row['entry_time'])); ?>">
                <span class="error entry_timeErr"><?php echo $_SESSION['entry_timeErr'] ?? '';
                                                unset($_SESSION['entry_timeErr']); ?></span>
            </div>

            <div class="mb-3">
                <label class="form-label">Exit Time</label>
                <input type="datetime-local" class="form-control" name="exit_time"
                    value="<?php echo ($row['exit_time']) ? date('Y-m-d\TH:i', strtotime($row['exit_time'])) : ''; ?>">
                <span class="error exit_timeErr"><?php echo $_SESSION['exit_timeErr'] ?? '';
                                                unset($_SESSION['exit_timeErr']); ?></span>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100">Update</button>
        </form>
    </div>

</body>

</html>