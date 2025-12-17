<?php
session_start();
include("database.php");
class Controller extends mydatabase
{

# login logic
function login($user,$password,$table)
{
    $log=$this->conn->prepare("SELECT * FROM $table WHERE username=? and password=?");
    $log->bind_param('ss',$user,$password);
    $log->execute();
    $correct=$log->fetch();

    if($correct)
    {
        $_SESSION['username']=$user;
        $_SESSION['password']=$password;
        header("location:dashboard.php");
    }
    else
    {
        $_SESSION['unsuccess']="Invalid Credentials";
       header("location:index.php");
        
    }
}

# logic logout
function logout()
{
    session_destroy();
    header("location:index.php");
}

# insert query starts here
function insert($array,$table)
{
    $adminfield=[];
    $adminval=[];
    $i=0;
    foreach($array as $key=>$value)
    {
    $adminfield[$i]=$key;
    $adminval[$i]="'$value'";
    $i=$i+1;
    }
    $myadminfield=implode(',',$adminfield);
    $myadminval=implode(',',$adminval);
    
    $sqli="INSERT INTO $table ($myadminfield) VALUES ($myadminval)";

    if ($this->conn->query($sqli) === TRUE) 
    {
       
    }
    else
    {
        echo "Error"; 
    }
      
}
# insert query ends here

# select query atarts here
function selectdata($table)
{
    $sqli="SELECT * FROM $table";
    $result=$this->conn->query($sqli);
    if($result->num_rows>0)
    {
        return $result;
    }
    else
    {
        return false;
    }
}
# select query ends here 

# particular data starts here
function particulardata($id,$table)
{
    $sqli="SELECT * FROM $table where id='$id'";
    $result=$this->conn->query($sqli);
    if($result->num_rows>0)
    {
        return $result;
    }
    else
    {
        return false;
    }
}
# particular data ends here

# delete query starts here
function delete($id,$table)
{
    
    $sqli="DELETE FROM $table WHERE id='$id'";
    if($this->conn->query($sqli)===true)
    {
        echo "record delect successfully";
        header("Location:dashboard.php");
    }
}
# delete query ends here

# update query starts here
function update($array,$id,$table)
{
    $fields=array();
    foreach($array as $key=>$val)
    {
        $fields[]="$key='$val'";
    }
    $result=implode(',',$fields);
    $sqli="UPDATE $table SET $result WHERE id='$id'";
    if($this->conn->query($sqli)===true)
    {
        header("Location:dashboard.php");
        return true;
    }
}

# search function
function search($any,$table)
{
    $sqli="SELECT * FROM $table WHERE cityname='$any' or place='$any' or statename='$any'";
    $result=$this->conn->query($sqli);
    if($result->num_rows>0)
    {
        return $result;
    }
    else
    {
        return false;
    }
}

}
$obj=new controller();
$obj->myconnection();
error_reporting(0);
?>