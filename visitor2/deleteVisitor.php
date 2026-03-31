<?php
$conn = new mysqli("localhost","root","","visitormanagedb");

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // delete query
    $sql = "DELETE FROM visitor WHERE visitor_id=$id";

    if($conn->query($sql) === TRUE){
        // redirect back to dashboard after delete
        header("Location: updateStatus.php?msg=deleted");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "No ID received";
}
?>