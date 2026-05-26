<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.html");
  exit;
}

if (isset($_POST['submit'])) {
  session_destroy();
  header("Location: main.php");
  exit;
}
?>
