
<?php
include "connection.php";
$exist="Email already exists";
if(isset($_POST['submit']))
{
    
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $post=$_POST['post'];
    $pass=$_POST['pass'];
    
    $result = $conn->query("SELECT * FROM signup WHERE email='$email'");
    if ($result->num_rows > 0) {
        echo "
        <script>
        alert('$exist')
        </script>";
    } 
    else {
        $sql ="INSERT INTO `signup`(`name`, `email`, `contact`, `post`,`pass`) VALUES ('$name','$email','$phone','$post','$pass')";
        if ($conn->query($sql) === TRUE) {
            // Redirect to login page if insertion is successful
            header("Location: login.html");
            exit();
        } else {
            echo "Error: " . $conn->error;
        }
}}
?>