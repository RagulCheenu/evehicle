<?php
include("controller.php");
if(isset($_POST["loginsubmit"]))
{
    $uname=$_POST['username'];
    $pw=$_POST['password'];
 
    $obj->login($uname,$pw,"admin");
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
    body {
        background-image: linear-gradient(to right, red, yellow);
        }

    </style>
</head>
<body class="bg-secondary">
    <div class="container pt-5">
       <div class="row">
        <div class="col"></div>
        <div class="col">
            <form action="index.php" method="POST">
                <h1>Admin Login</h1>
                <label for="username">User Name</label><br>
                <input type="text" name="username" id="username" placeholder="User Name" autofocus="on" class="form-control"><br>
                <label for="password">Password</label><br>
                <input type="password" name="password" id="password" placeholder="Password" class="form-control"><br><br>
                <div class="row">
                    <div class="col">
                        <button name="loginsubmit" type="submit" class="btn btn-success w-100">Login</button>
                    </div>
                    <div class="col">
                        <button id="btn" type="reset" class="btn btn-danger w-100">clear</button>
                    </div>
                </div><br><br>
                <a href="adminregister.php" class="btn btn-warning w-100">Don't have an account?</a>
            </form>
        </div>
        <div class="col"></div>
       </div>
    </div>
    
</body>
</html>