<?php
$conn=new mysqli("localhost","root","","medinova");
if($conn->connect_error){
    die("Connection Failed!".$conn->connect_error);

}
?>