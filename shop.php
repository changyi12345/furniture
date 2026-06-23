<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <?php include('css.php'); ?>

</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>

    <?php include('navbar.php'); ?>

    <!-- heading section start -->

    <section class="heading">
        <h3>our shop</h3>
        <p><a href="index.php">home</a> / <span>shop</span></p>
    </section>

    <!-- heading section end -->
            
    <!-- category section start -->
    <section class="category">
        <h1 class="title"> <span>our categories</span> <button onclick="window.location.href='category_create.php'" class="btn title-btn">Add new category</button> </h1>

        <div class="box-container">
            <?php
            include('connection.php');
            $query = "SELECT id, category_name, images FROM category ORDER BY id DESC";
            $data = $connection->query($query);
            $counter = 1;

            if ($data->num_rows > 0) {
                while (list($id, $category_name, $image) = mysqli_fetch_array($data)) {
            ?>
                    <div class="box">
                        <div class="icons">
                            <a href="update_category.php?id=<?php echo $id; ?>" class="ri-edit-box-line"></a>
                            <form action="category_delete.php?id=<?php echo $id; ?>" method="POST">
                                <button name="submit" type="submit" class="ri-delete-bin-line" onclick="return confirm('Are you sure you want to delete?')"></button>
                            </form>
                            <a href="#" class="ri-eye-line"></a>
                        </div>
                        <?php 
                        $cat_image_path = 'image/' . $image;
                        if (file_exists($cat_image_path)) {
                            echo '<img src="image/' . $image . '" alt="">';
                        } else {
                            echo '<img src="image/banner-1.jpg" alt="">';
                        }
                        ?>
                        <h3><?php echo $category_name; ?></h3>
                    </div>
            <?php 
                    if ($counter >= 4) { break; }
                    $counter++; 
                } 
            } else {
            ?>
               
            <?php } ?>
        </div>
    </section>

    <!-- category section end -->


    <!-- products section start -->

    <section class="products">
        <h1 class="title"> <span>our products</span> <button onclick="window.location.href='product_create.php'" class="btn title-btn">Add new product</button></h1>

        <div class="box-container">
            <?php
            $product_query = "SELECT id, product_name, price, product_image FROM products ORDER BY id DESC";
            $product_data = $connection->query($product_query);

            if ($product_data->num_rows > 0) {
                while (list($id, $product_name, $price, $product_image) = mysqli_fetch_array($product_data)) {
            ?>
                    <div class="box">
                        <div class="icons">
                            <a href="update_product.php?id=<?php echo $id; ?>" class="ri-edit-box-line"></a>
                            <form action="product_delete.php?id=<?php echo $id; ?>" method="POST">
                                <button name="submit" type="submit" class="ri-delete-bin-line" onclick="return confirm('Are you sure you want to delete?')"></button>
                            </form>
                            <a href="#" class="ri-eye-line"></a>
                        </div>
                        <div class="image">
                        <?php 
                        $image_path = 'image/' . $product_image;
                        if (file_exists($image_path)) {
                            echo '<img src="image/' . $product_image . '" alt="">';
                        } else {
                            echo '<img src="image/product-1.png" alt="">';
                        }
                        ?>
                    </div>
                        <div class="content">
                            <div class="price">$<?php echo number_format($price, 2); ?></div>
                            <h3><?php echo $product_name; ?></h3>
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
            <?php } 
            } else {
            ?>
                    <div class="no-products-message">
                        <p>No products available.</p>
                    </div>
            <?php } ?>
        </div>
    </section>

    <!-- products section end -->

    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>