
<?php
include "boss.php";
if(isset($_POST['submit']))
{
    
    $name=$_POST['name'];
    $experience=$_POST['experience'];
    $post=$_POST['post'];
    $contact=$_POST['contact'];
    $qualification=$_POST['qualification'];
    $address=$_POST['address'];
    $salary=$_POST['sallary'];
    $description=$_POST['description'];
    $skill=$_POST['skill'];
    $folder="eupload/";
    $image=basename($_FILES["gallary"]["name"]);
    $path=$folder.$image;
    $filetype=strtolower(pathinfo($path,PATHINFO_EXTENSION));
    $formats=["jpg","png","jpeg"];
    if(in_array($filetype,$formats)){
    if(move_uploaded_file($_FILES["gallary"]["tmp_name"],$path)){

    $result = $conn->query("SELECT * FROM ownerform WHERE name='$name'");
    if ($result->num_rows > 0) {
        echo "
        <script>
        alert('$exist')
        </script>";
    } 
    else {
        $sql ="INSERT INTO `ownerform`(`name`, `contact`, `salary`, `address`,`description`,`skill`,`experience`,`post`,`qualification`,`path`) VALUES
         ('$name','$salary','$contact','$address','$description','$skill','$experience','$post','$qualification','$path')";
        if ($conn->query($sql) === TRUE) {
            // Redirect to login page if insertion is successful
            header("Location: owner_home.php");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
}}}}





$fetchquery="SELECT * FROM `eregister`";
$result =mysqli_query($conn,$fetchquery);
$data=mysqli_fetch_all($result,MYSQLI_ASSOC);
// echo "<pre>";
// print_r($data);
// echo "</pre>";
?>
