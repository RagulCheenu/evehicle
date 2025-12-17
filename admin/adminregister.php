<?php
include("controller.php");
if(isset($_POST["register"]))
{
   $fname=$_POST['fname'];
   $lname=$_POST['lname'];
   $username=$_POST['username'];
   $mail=$_POST['mail'];
   $pw=$_POST['pw'];

   $array=array("firstname"=>"$fname","lastname"=>"$lname","username"=>"$username","email"=>"$mail","password"=>"$pw");
   $obj->insert($array,"admin");
   header("Location:adminlogin.php");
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
        .row
        {
            border:solid;
            margin-left: 300px;
            margin-right: 300px;
        }
    </style>
</head>
<body class="bg-secondary">
<div class="contaier p-5">
        <div class="row">
            <div class="col p-3">
                <center><h2>Admin Registeration</h2></center>
                     <form action="adminregister.php" method="POST">
                        <label for="name1">First Name</label>
                            <input type="text" class="form-control" name="fname" id="fname" auto-complete="off" autofocus>
                        <label for="name2">Last Name</label>
                            <input type="text" class="form-control" name="lname" id="lname" auto-complete="off">
                        <label for="username">User Name</label>
                            <input type="text" class="form-control" name="username" id="username" auto-complete="off">
                        <label for="mail">Email</label>
                            <input type="text" class="form-control" name="mail" id="mail" auto-complete="off">
                        <label for="pw">Password</label>
                            <input type="text" class="form-control" name="pw" id="pw" auto-complete="off">
                        <label for="confirmpw">Confirm Password</label>
                            <input type="password" class="form-control" name="confirmpw" id="confirmpw" auto-complete="off"><br>
                            <button name="register" type="submit" class="btn btn-info">Register</button>
                            <button type="reset" class="btn btn-info">Reset</button>
                            <a class='btn btn-info' href="index.php">Go To Admin Login</a>
                    </form>
             </div>
        </div>
    </div>  
</body>
</html>