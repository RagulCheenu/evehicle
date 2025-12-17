<?php
class mydatabase
{
    public $host="localhost";
    public $username="root";
    public $password="";
    public $dbname="evehicledb";
    public $conn;

# connection query starts here
function myconnection()
{
    $this->conn=new mysqli($this->host,$this->username,$this->password,$this->dbname);
        
    if($this->conn->connect_error)
    {
        echo $this->conn->connect_error;
    }
}

# conection close starts here
function close()
{
    $this->conn->close();
}
# conection close starts here

}

?>