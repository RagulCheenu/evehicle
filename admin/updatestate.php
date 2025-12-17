<?php
include("controller.php");
$result=$obj->particulardata($_GET["ID"],"addstate");
if(isset($_POST["state"]))
{
   $btnid= $_POST["state"];
   $Stateid=$_POST['stateid'];
   $Statename=$_POST['statename'];
   $Cityid=$_POST['cityid'];
   $Cityname=$_POST['cityname'];
   $place=$_POST['place'];
   $Numberofstation=$_POST['numberofstation'];

   $array=array("stateid"=>"$Stateid","statename"=>"$Statename","cityid"=>"$Cityid","cityname"=>"$Cityname","place"=>"$place","numberofstation"=>"$Numberofstation");
   $obj->update($array,$btnid,"addstate");
   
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
            <form action="updatestate.php" method="POST">
                <b><p>State Details</p></b>
                <?php
                foreach($result as $value)
                {?>
                <label for="stateid">State ID</label><br>
                <input value="<?php echo $value["stateid"];  ?>" type="text" name="stateid" id="stateid" autofocus="on"><br>
                <label for="statename">State Name</label><br>
                <input value="<?php echo $value["statename"];  ?>" type="text" name="statename" id="statename"><br>
                <label for="cityid">City ID</label><br>
                <input value="<?php echo $value["cityid"];  ?>" type="text" name="cityid" id="cityid" placeholder=""><br>
                <label for="cityname">City Name</label><br>
                <input value="<?php echo $value["cityname"];  ?>" type="text" name="cityname" id="cityname"><br>
                <label for="place">Place</label><br>
                <input value="<?php echo $value["place"];  ?>" type="text" name="place" id="place"><br>
                <label for="numberofstation">Number of Station</label><br>
                <input value="<?php echo $value["numberofstation"];  ?>" type="text" name="numberofstation" id="numberofstation"><br><br>
                <?php
                }
                ?>
               <button type="submit" name="state" class="btn btn-success" VALUE="<?php echo $value["id"];  ?>">Update</button>
                <button id="btn" type="reset" class="btn btn-info">clear</button>
            </form>
        </div>
</body>
</html>