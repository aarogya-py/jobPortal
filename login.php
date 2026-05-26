<?php
include "connection.php";
$message="Invalid password";
if(isset($_POST['login']))
{
  $email =$_POST['email'];
  $pass=$_POST['pass'];
  $sql ="SELECT * FROM `signup` WHERE email='$email'";
  $buildquery =mysqli_query($conn,$sql);
  $data=mysqli_fetch_assoc($buildquery);
  session_start();
 if($pass==$data['pass'])
 {
    $_SESSION['email']=$email;
    $_SESSION['post']=$post;
 
if ( $data['post']=='owner'){
   header("Location: owner_home.php");
 }
 elseif ( $data['post']=='employee'){
   header("Location: employe_home.php");
 }
 else{
   echo "
   <script>
   alert('$message')
   </script>";
   header(" Location: login.html");
  }}
  elseif ( $email=="control@gmail.com" && $pass=="root"){
   header("Location: admin.php");
  }
}


if(isset($_POST['change']))
{
    $pass =$_POST['pass'];
    $new=$_POST['new'];
    $sql ="SELECT * FROM `signup` WHERE pass='$pass'";
$buildquery =mysqli_query($conn,$sql);
 $data=mysqli_fetch_assoc($buildquery);
 if ($data=['pass']==$pass){
   $a="UPDATE FROM `signup` WHERE 'pass'=$new";
 }
 else{ echo "error";}
}



?>

