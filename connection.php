<?php
$server="localhost";
$user="root";
$password="";
$dbname="jobportal";
$conn =mysqli_connect($server,$user,$password,$dbname);
if(!$conn)
{
    echo "something went wrong";
}

?>