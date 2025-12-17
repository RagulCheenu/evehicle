<?php
 include("controller.php");
 $result=$obj->selectdata("addstate");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Data View Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>
<body class="bg-secondary">
    <div class="container p-2"> 
        <h2 class="text-allign-center">Welcome</h2>
        <a href="dashboard.php"><button class="btn btn-primary">Move To Dashboard</button></a><br><br>
        <table class="table table-bordered">
            <thead>
                <tr>
                <th>ID</th>
                <th>State ID</th>   
                <th>State Name</th>
                <th>Sity ID</th>
                <th>City Name</th>
                <th>Place</th>
                <th>Number Of Station</th>
                <th>View</th>
                <th>Update</th>
                <th>Delete</th>
                </tr>
            </thead>

       
            <?php
                foreach($result as $value)
                {?>
                <tr>
                <td> <?php echo $value["id"];  ?></td> 
                <td> <?php echo $value["stateid"];  ?></td>   
                <td> <?php echo $value["statename"];  ?> </td>
                <td> <?php echo $value["cityid"]; ?> </td>
                <td> <?php echo $value["cityname"]; ?> </td>
                <td> <?php echo $value["place"];  ?> </td>
                <td> <?php echo $value["numberofstation"]; ?> </td>
                <td><a href="singledataforstate.php?ID=<?php echo $value["id"]; ?>"><button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#View" name="view">View</button></td></a>
                <td><a href="updatestate.php?ID=<?php echo $value["id"]; ?>"><button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#Update">Update</button></td></a>
                <td><a href="delete.php?ID=<?php echo $value["id"]; ?>"><button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#Delete">Delete</button></td></a>
                </tr>          
            <?php
            }
            ?>
        </table>
    </div>   
    
</body>
</html>