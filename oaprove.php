<?php
include "connection.php";

if (isset($_GET['id']) && isset($_GET['proposal'])) {
    $id = ($_GET['id']); 
    $action = $_GET['proposal'];

    if ($action === 'approved') {
        // Approve 
        $query = "UPDATE `ownerform` SET `status` = 'approved' WHERE `id` = $id";
        if (mysqli_query($conn, $query)) {
            //employe_home.php after approval
            header('Location: employe_home.php');
            exit;
        } else {
            echo "Error updating record: ";
        }
    } elseif ($action === 'rejected') {
        // Delete the record
        $query = "DELETE FROM `ownerform` WHERE `id` = $id";
        if (mysqli_query($conn, $query)) {
            //  after deletion
            header('Location: admin.php'); 
            exit;
        } else {
            echo "Error deleting record: " ;
        }
    } else {
        echo "Invalid action.";
    }
} else {
    echo "No ID or action specified.";
}
?>
