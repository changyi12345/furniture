<?php
error_reporting(1); 
include 'connection.php'; 

$id = $_GET['id']; 
$submit = $_POST['submit']; 

if(isset($submit)) {
    $result = $connection->query("SELECT product_image FROM products WHERE id=$id"); 
    $data = $result->fetch_assoc(); 
    $image = $data['product_image']; 

    if (!empty($image) && file_exists("image/" . $image)) { 
        unlink("image/" . $image); 
    } 

    $query = "DELETE FROM products WHERE id=$id"; 
    $connection->query($query); 
}

header('location:shop.php'); 
?>
