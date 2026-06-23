<?php
include('connection.php');
error_reporting(1);

$default_category_id = null;
$category_query = "SELECT id FROM category ORDER BY id LIMIT 1";
$category_result = $connection->query($category_query);
if ($row = mysqli_fetch_assoc($category_result)) {
    $default_category_id = $row['id'];
}

if (!$default_category_id) {
    die('No category available. Please create a category first.');
}

if (isset($_POST['submit'])) {
    $product_name = $_POST['product_name'];
    $image = $_FILES['image']['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category_id = $default_category_id;

    $query = "INSERT INTO products (product_name, price, product_image, quantity, category_id) VALUES('$product_name', '$price', '$image', '$quantity', '$category_id')";
    $connection->query($query);
    move_uploaded_file($_FILES['image']['tmp_name'], 'image/' . $image);
    header('location:shop.php');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Product Create Form</h3>



            <input type="text" name="product_name" placeholder="Enter your product name" class="box" required>
            <input type="number" name="price" placeholder="Enter your price" class="box" required>
            <input type="number" name="quantity" placeholder="Enter your quantity" class="box" required>
            <input type="file" name="image" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>