<?php
error_reporting(1); 
include 'connection.php'; 

$id = $_GET['id']; 
$submit = $_POST['submit']; 

if(isset($submit)) {
    $result = $connection->query("SELECT image FROM team WHERE id=$id"); 
    $data = $result->fetch_assoc(); 
    $image = $data['image']; 

    if (!empty($image) && file_exists("image/" . $image)) { 
        unlink("image/" . $image); 
    } 

    $query = "DELETE FROM team WHERE id=$id"; 
    $connection->query($query); 
}

header('location:team.php'); 
?>
