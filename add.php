 <!--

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
        span{
            color: red;
        }
    </style>
</head>

<body> -->

 <div class="task-box">

     <?php
        include "dbconnection.php";
        session_start();
        ?>

     <form id="myform">

         <h2 class="text-center mb-4"></h2>

         <div class="mb-2">
             <label class="form-label" style="color: black;">Vehicle Number</label>
             <input type="text" class="form-control" name="vnumber">
             <span class="error vnumberErr"><?php echo $_SESSION['vnumberErr'] ?? '';
                                            unset($_SESSION['vnumberErr']); ?></span>
         </div>

         <div class="mb-2">
             <label class="form-label">Vehicle Type</label>
             <select class="form-select" name="vtype">
                 <option value="">select vehicle type</option>
                 <option value="car">car</option>
                 <option value="bike">bike</option>
             </select>
             <span class="error vtypeErr"><?php echo $_SESSION['vtypeErr'] ?? '';
                                            unset($_SESSION['vtypeErr']); ?></span>
         </div>

         <div class="mb-2">
             <label class="form-label">Entry Time</label>
             <input type="datetime-local" class="form-control" name="entry_time">
             <span class="error entry_timeErr"><?php echo $_SESSION['entry_timeErr'] ?? '';
                                                unset($_SESSION['entry_timeErr']); ?></span>
         </div>


         <button type="submit" name="submit" class="btn btn-primary w-100">Add</button>
     </form>
 </div>

 <script>
     $("#myform").submit(function(e) {
         e.preventDefault();

         var form = document.getElementById('myform');
         var formData = new FormData(form);

         $.ajax({
             url: "addvali.php",
             method: "POST",
             data: formData,
             /* The `contentType: false` option in the AJAX request configuration is used to prevent
             jQuery from automatically setting the `Content-Type` header for the request. */
             contentType: false,
             processData: false,
             
             success: function(data) {
                console.log(data);
                
                if(data == "return"){
                    return;
                }
                  $("#myModal").modal("hide");
                //  alert("submitted sucessfully");
                 
             }
         });
     });
 </script>
 <!-- </div>

</body>

</html> -->