<?php
include("controller.php");
$result=$obj->particulardata($_GET["ID"],"addcharge");
if(isset($_POST["charge"]))
{
    $btnid= $_POST["charge"];
    $chargeid=$_POST['chargeid'];
    $billedon=$_POST['billedon'];
    $passid=$_POST['passid'];
    $stationintime=$_POST['stationintime'];
    $stationouttime=$_POST['stationouttime'];
    $amount=$_POST['amount'];
    $cashreceivedby=$_POST['cashreceivedby'];

   $array=array("chargeid"=>"$chargeid","billedon"=>"$billedon","passid"=>"$passid","stationintime"=>"$stationintime","stationouttime"=>"$stationouttime","amount"=>"$amount","cashreceivedby"=>"$cashreceivedby");
   $obj->update($array,$btnid,"addcharge");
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
            <form action="updatecharge.php" method="POST">
                <b><p>Charge Details</p></b>
                <?php
                foreach($result as $value)
                {?>
                <label for="chargeid">Charge ID</label><br>
                <input type="text" name="chargeid" id="chargeid" placeholder="" autofocus="on" value="<?php echo $value["chargeid"];  ?>"><br>
                <label for="billedon">Billed on</label><br>
                <input class="dat" type="date" name="billedon" id="billedon" value="<?php echo $value["billedon"];  ?>"><br>
                <label for="passid">Pass ID</label><br>
                <input type="text" name="passid" id="passid" value="<?php echo $value["passid"];  ?>"><br>
                <label for="stationintime">Station In Time</label><br>
                <input type="time" name="stationintime" id="stationintime" value="<?php echo $value["stationintime"];  ?>"><br>
                <label for="stationouttime">Station Out Time</label><br>
                <input type="time" name="stationouttime" id="stationouttime" value="<?php echo $value["stationouttime"];  ?>"><br>
                <label for="amount">Amount</label><br>
                <input type="text" name="amount" id="amount" value="<?php echo $value["amount"];  ?>"><br>
                <label for="cashreceivedby">Cash Received By</label><br>
                <input type="text" name="cashreceivedby" id="cashreceivedby" value="<?php echo $value["cashreceivedby"];  ?>"><br><br>
                <?php
                }
                ?>
                 <button type="submit" name="charge" class="btn btn-success" VALUE="<?php echo $value["id"];  ?>">Update</button>
                <button id="btn" type="reset" class="btn btn-info">clear</button>
            </form>
        </div>
</body>
</html>