<?php
include "boss.php";
$exist="already Exists";
if(isset($_POST['submit']))
{
    
    $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $email=$_POST['email'];
    $contact=$_POST['contact'];
    $address=$_POST['address'];
    $skill=$_POST['skill'];
    $qualification=$_POST['qualification'];
    $description=$_POST['description'];
    $post=$_POST['post'];
    $experience=$_POST['experience'];
    $folder="eupload/";
$image=basename($_FILES["gallary"]["name"]);
$path=$folder.$image;
$filetype=strtolower(pathinfo($path,PATHINFO_EXTENSION));
$formats=["jpg","png","jpeg"];
if(in_array($filetype,$formats)){
if(move_uploaded_file($_FILES["gallary"]["tmp_name"],$path)){
 
    $result = $conn->query("SELECT * FROM eregister WHERE email='$email'");
    if ($result->num_rows > 0) {
        echo "
        <script>
        alert('$exist')
        </script>";
        header("Location: employe_home.php");
    } 
    else {
        $sql ="INSERT INTO `eregister`(`fname`,`lname`, `email`, `contact`, `skill`,`qualification`,`experience`,`description`, `address`,`post`,`path`) VALUES ('$fname','$lname','$email','$contact','$skill','$qualification','$experience','$description','$address','$post','$path')";
        if ($conn->query($sql) === TRUE) {
            // Redirect to login page if insertion is successful
            header("Location: employe_home.php");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
}
}}}
    


//$fetchquery="SELECT * FROM `ownerform`";
//$result =mysqli_query($conn,$fetchquery);
//$data=mysqli_fetch_all($result,MYSQLI_ASSOC);
// echo "<pre>";
// print_r($data);
// echo "</pre>";
?>
