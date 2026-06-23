<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Update</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>
    <?php include('connection.php');
    error_reporting(1);

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header('location:shop.php');
        exit();
    }

    $id = $_GET['id'];

    $categories = [];
    $category_query = "SELECT id, category_name FROM category ORDER BY id";
    $category_result = $connection->query($category_query);
    while ($row = mysqli_fetch_assoc($category_result)) {
        $categories[] = $row;
    }

    $old_data_query = "SELECT * FROM products WHERE id=$id";
    $data_result = $connection->query($old_data_query);
    
    if ($data_result->num_rows == 0) {
        header('location:shop.php');
        exit();
    }
    
    $result_row = mysqli_fetch_array($data_result);

    $old_image = $result_row['product_image'];
    $old_name = $result_row['product_name'];
    $old_price = $result_row['price'];
    $old_quantity = $result_row['quantity'];
    $old_category_id = $result_row['category_id'];

    if (isset($_POST['submit'])) {
        $product_name = $_POST['product_name'];
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];
        $category_id = $_POST['category_id'];
        $new_image = $_FILES['image']['name'];

        if (!empty($new_image)) {
            $image = $new_image;
            move_uploaded_file($_FILES['image']['tmp_name'], 'image/' . $image);

            if (!empty($old_image) && file_exists('image/' . $old_image)) {
                unlink('image/' . $old_image);
            }
        } else {
            $image = $old_image;
        }

        $query = "UPDATE products SET 
              product_name='$product_name',
              price='$price',
              quantity='$quantity',
              category_id='$category_id',
              product_image='$image'
            WHERE id=$id";

        $connection->query($query);
        header('location:shop.php');
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Update Product Form</h3>

            <input type="text" name="product_name" value="<?php echo $old_name; ?>" placeholder="Enter your product name" class="box" required>
            <select name="category_id" class="box" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $old_category_id) echo 'selected'; ?>><?php echo $cat['category_name']; ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" name="price" value="<?php echo $old_price; ?>" placeholder="Enter your price" class="box" required>
            <input type="number" name="quantity" value="<?php echo $old_quantity; ?>" placeholder="Enter your quantity" class="box" required>
            <input type="file" name="image" class="box">
            <p style="font-size: 1.4rem; color: #b58d7e; padding: 1rem 0;">Current Image: <?php echo $old_image; ?></p>
            <input type="submit" name="submit" value="Update Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>
