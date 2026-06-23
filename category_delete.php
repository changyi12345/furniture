<?php
error_reporting(1);
include 'connection.php';

 $id = (int)$_GET['id'];
 $submit = $_POST['submit'];

if (isset($submit)) {
    $result = $connection->query("SELECT images FROM category WHERE id=$id");
    $data = $result->fetch_assoc();
    $image = $data['images'];

    if (!empty($image) && file_exists("image/" . $image)) {
        unlink("image/" . $image);
    }

    // Delete products belonging to this category (remove their images first)
    $prodRes = $connection->query("SELECT product_image, id FROM products WHERE category_id=$id");
    if ($prodRes) {
        while ($p = $prodRes->fetch_assoc()) {
            $pimg = $p['product_image'];
            if (!empty($pimg) && file_exists("image/" . $pimg)) {
                unlink("image/" . $pimg);
            }
        }
        // Remove product rows referencing this category
        $connection->query("DELETE FROM products WHERE category_id=$id");
    }

    // Now safe to remove the category
    $query = "DELETE FROM category WHERE id=$id";
    $connection->query($query);
}

header('location:shop.php');
