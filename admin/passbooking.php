<?php
include("controller.php");
if(isset($_POST["addpass"]))
{
   $passid=$_POST['passid'];
   $username=$_POST['username'];
   $mobilenumber=$_POST['mobilenumber'];
   $mail=$_POST['mail'];
   $vehiclenumber=$_POST['vehiclenumber'];
   $vehicletype=$_POST['vehicletype'];
   $state=$_POST['state'];
   $city=$_POST['city'];
   $stationid=$_POST['stationid'];

   $array=array("passid"=>"$passid","username"=>"$username","mobilenumber"=>"$mobilenumber","email"=>"$mail","vehiclenumber"=>"$vehiclenumber","vehicletype"=>"$vehicletype","state"=>"$state","city"=>"$city","stationid"=>"$stationid");
   $obj->insert($array,"addpassbooking");
   header("Location:http://localhost/collegeproject/electricvehicle/viewpassbooking.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <style>
        .edit
        {
            margin-top:50px;
        }
        form
        {
            margin-top: 30px;
            margin-left: 500px;
        }
        
    </style>
</head>
<body class="bg-secondary"> 
    <div class="container-fluid edit">
        <a href="dashboard.php" class="btn btn-primary">Move to Dashboard</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
        <div class="container-fluid">
            <form action="passbooking.php" method="POST">
                <b><p>Pass Details</p></b>
                <label for="passid">Pass ID</label><br>
                <input type="text" name="passid" id="passid" placeholder="" autofocus="on"><br>
                <label for="username">User Name</label><br>
                <input type="text" name="username" id="username"><br>
                <label for="mobilenumber">User Mobile Number</label><br>
                <input type="text" name="mobilenumber" id="mobilenumber"><br>
                <label for="mail">User Email ID</label><br>
                <input type="text" name="mail" id="mail"><br>
                <label for="vehiclenumber">Vehicle Number</label><br>
                <input type="text" name="vehiclenumber" id="vehiclenumber"><br>
                <label for="vehicletype">Vehicle Type</label><br>
                <input type="text" name="vehicletype" id="vehicletype"><br>
                <label for="state">State</label><br>
                <input type="text" name="state" id="state"><br>
                <label for="city">City</label><br>
                <input type="text" name="city" id="city"><br>
                <label for="stationid">Station ID</label><br>
                <input type="text" name="stationid" id="stationid"><br><br>
                <button name="addpass" type="submit" class="btn btn-info">Save</button>
                <button id="btn" type="reset" class="btn btn-info">clear</button>
            </form>
        </div>
    
</body>
</html>