<?php
    include("controller.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <style>
        .logout
        {
            margin-left: 900px;
            margin-top: 50px;
        }
        body {
            background-image: linear-gradient(to right, red, yellow);
        }
    </style>
</head>
<body class="bg-secondary">
<a class='btn btn-danger logout' href="logout.php">Log Out</a>
    <div class="contaier p-3 ">
        <div class="row p-3">
            <div class="col"></div>
            <div class="col">
                <div class="row p-5 border border-dark">
                    <div class="col">
                        <a class='btn btn-info w-100' href="addcharge.php"><b>Add Charge</b></a> <br><br>
                        <a class='btn btn-info w-100' href="passbooking.php"><b>Pass Booking</b></a><br><br>
                        <a class='btn btn-info w-100' href="addstate.php"><b>Add State</b></a>
                    </div>
                    <div class="col">
                        <a class='btn btn-info w-100' href="viewcHarge.php"><b>View Charge</b></a><br><br>
                        <a class='btn btn-info w-100' href="viewpassbooking.php"><b>View Pass Booking</b></a><br><br>
                        <a class='btn btn-info w-100' href="viewstate.php"><b>View State</b></a><br>
                    </div>
                </div>
            </div>
            <div class="col"></div>
        </div>
    </div>                  
</body>
</html>
