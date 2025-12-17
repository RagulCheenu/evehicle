<?php
include("controller.php");
$result = []; // Initialize an empty result array
if(isset($_POST["search"])) {
   $place = strtolower($_POST['place']);
   $result = $obj->search($place, "addstate");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>
<style>
    body {
       background-image: linear-gradient(to right, red, yellow);
    }
</style>
<body>
    <?php
        include("header.php");
    ?>
    <!-- <section>
        <center><h2>Welcome To Electric Vehicle Recharge Station Search Application</h2></center>
        <div class="container p-3">
            <div class="input-group mb-3">
                <form action="services.php" method="post">
                    <input name="place" type="text" class="form-control" placeholder="Enter State or City or Place" aria-label="Search" aria-describedby="button-addon2"><br>
                    <button name="search" class="btn btn-primary" type="submit" id="button-addon2">Search</button>
                </form>
            </div>
        </div>
    </section> -->
    <section class="">
    <div class="container text-center">
        <h2 class="display-6 fw-bold text-dark mb-4 animate__animated animate__fadeInDown">
            🔌 Welcome to the EV Recharge Station Finder
        </h2>
        <p class="lead text-dark mb-4">
            Easily find Electric Vehicle charging stations in your area — just type a location and go!
        </p>

        <form action="services.php" method="post" class="row justify-content-center g-3 animate__animated animate__fadeInUp">
            <div class="col-md-6 col-sm-10">
                <input name="place" type="text" class="form-control form-control-lg" 
                       placeholder="Enter State, City, or Area..." aria-label="Search">
            </div>
            <div class="col-auto">
                <button name="search" class="btn btn-lg btn-success px-4" type="submit">
                    🔍 Search
                </button>
            </div>
        </form>
    </div>
</section>

    <?php if(!empty($result)) { // Show the table only if $result is not empty ?>
        <div class="container p-2 animate__animated animate__fadeInDown"> 
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>State ID</th>   
                        <th>State Name</th>
                        <th>City ID</th>
                        <th>City Name</th>
                        <th>Place</th>
                        <th>Number Of Station</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($result as $value) { ?>
                        <tr>
                            <td><?php echo $value["id"]; ?></td> 
                            <td><?php echo $value["stateid"]; ?></td>   
                            <td><?php echo $value["statename"]; ?></td>
                            <td><?php echo $value["cityid"]; ?></td>
                            <td><?php echo $value["cityname"]; ?></td>
                            <td><?php echo $value["place"]; ?></td>
                            <td><?php echo $value["numberofstation"]; ?></td>
                        </tr>          
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
</body>
</html>