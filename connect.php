<?php

$host="localhost";
$user="root";
$pass="";
$db="login_base";
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error){
    echo "Error".$conn->connect_error;
}
?>