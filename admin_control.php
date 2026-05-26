<?php
include "connection.php";
//total users//
$sql = "SELECT COUNT(*) AS count FROM signup WHERE post IN ('employee','owner');";
$buildquery =mysqli_query($conn,$sql);
$data=mysqli_fetch_assoc($buildquery);
//total employee//
$sql = "SELECT COUNT(*) AS count FROM signup WHERE post ='employee';";
$buildquery =mysqli_query($conn,$sql);
$employee=mysqli_fetch_assoc($buildquery);
//total owner//
$sql = "SELECT COUNT(*) AS count FROM signup WHERE post ='owner'";
$buildquery =mysqli_query($conn,$sql);
$owner=mysqli_fetch_assoc($buildquery);
//total vaccancy//
$sql = "SELECT MAX(id) AS vac FROM ownerform";
$buildquery =mysqli_query($conn,$sql);
$vaccancy=mysqli_fetch_assoc($buildquery);
//total registred//
$sql = "SELECT MAX(id) AS reg FROM eregister";
$buildquery =mysqli_query($conn,$sql);
$registred=mysqli_fetch_assoc($buildquery);
//employee//
$fetchquery="SELECT * FROM `eregister` WHERE `status`='pending'";
$result =mysqli_query($conn,$fetchquery);
$eaprove=mysqli_fetch_all($result,MYSQLI_ASSOC);
//owmer//
$fetchquery="SELECT * FROM `ownerform` WHERE `status`='pending'";
$result =mysqli_query($conn,$fetchquery);
$oaprove=mysqli_fetch_all($result,MYSQLI_ASSOC);
//delete employee//
if(isset($_GET['id'])){
$id=$_GET['id'];
$sql="DELETE FROM `eregister` WHERE id=$id";
if(mysqli_query($conn,$sql))
{
    header("Location:admin.php");
}else{
    echo "something went wrong";
}}
//delete owner//
if(isset($_GET['id'])){
    $id=$_GET['id'];
    $sql="DELETE FROM `ownerform` WHERE id=$id";
    if(mysqli_query($conn,$sql))
    {
        header("Location:admin.php");
    }else{
        echo "something went wrong";
    }}
    //aprove
   $sql=" SELECT COUNT(*) AS count 
    FROM eregister e, ownerform o
    WHERE e.status = 'pending'";
    $buildquery =mysqli_query($conn,$sql);
$aprove=mysqli_fetch_assoc($buildquery);
//owner
$fetchquery="SELECT * FROM `ownerform` WHERE `status`='approved'";
$result =mysqli_query($conn,$fetchquery);
$org=mysqli_fetch_all($result,MYSQLI_ASSOC);
//employee
$fetchquery="SELECT * FROM `eregister` WHERE `status`='approved'";
$result =mysqli_query($conn,$fetchquery);
$emplo=mysqli_fetch_all($result,MYSQLI_ASSOC);
?>