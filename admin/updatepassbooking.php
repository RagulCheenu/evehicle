<?php
include("controller.php");
$result=$obj->particulardata($_GET["ID"],"addpassbooking");
if(isset($_POST["updatepass"]))
{
    $btnid= $_POST["updatepass"];
   $passid=$_POST['passid1'];
   $username=$_POST['username1'];
   $mobilenumber=$_POST['mobilenumber1'];
   $mail=$_POST['mail1'];
   $vehiclenumber=$_POST['vehiclenumber1'];
   $vehicletype=$_POST['vehicletype1'];
   $state=$_POST['state1'];
   $city=$_POST['city1'];
   $stationid=$_POST['stationid1'];

   $array=array("passid"=>"$passid","username"=>"$username","mobilenumber"=>"$mobilenumber","vehiclenumber"=>"$vehiclenumber","vehicletype"=>"$vehicletype","state"=>"$state","city"=>"$city","stationid"=>"$stationid");
   $obj->update($array,$btnid,"addpassbooking");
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
            <form action="updatepassbooking.php" method="POST">
                <b><p>Pass Details</p></b>
                <?php
                foreach($result as $value)
                {?>
                <?php echo $value["id"];  ?>
                <label for="passid1">Pass ID</label><br>
                <input value="<?php echo $value["passid"];  ?>" type="text" name="passid1" id="passid" placeholder="" autofocus="on"><br>
                <label for="username1">User Name</label><br>
                <input value="<?php echo $value["username"];  ?>" type="text" name="username1" id="username"><br>
                <label for="mobilenumber1">User Mobile Number</label><br>
                <input value="<?php echo $value["mobilenumber"];  ?>" type="text" name="mobilenumber1" id="mobilenumber"><br>
                <label for="mail1">User Email ID</label><br>
                <input value="<?php echo $value["email"];  ?>" type="text" name="mail1" id="mail"><br>
                <label for="vehiclenumber1">Vehicle Number</label><br>
                <input value="<?php echo $value["vehiclenumber"];  ?>" type="text" name="vehiclenumber1" id="vehiclenumber"><br>
                <label for="vehicletype1">Vehicle Type</label><br>
                <input value="<?php echo $value["vehicletype"];  ?>" type="text" name="vehicletype1" id="vehicletype"><br>
                <label for="state1">State</label><br>
                <input value="<?php echo $value["state"];  ?>" type="text" name="state1" id="state"><br>
                <label for="city1">City</label><br>
                <input value="<?php echo $value["city"];  ?>" type="text" name="city1" id="city"><br>
                <label for="stationid1">Station ID</label><br>
                <input value="<?php echo $value["stationid"];  ?>" type="text" name="stationid1" id="stationid"><br><br>
                <?php
                }
                ?>
                <button type="submit" name="updatepass" class="btn btn-success" VALUE="<?php echo $value["id"];  ?>">Update</button>
                <button id="btn" type="reset" class="btn btn-info">clear</button>
            </form>
        </div>
    
</body>
</html>