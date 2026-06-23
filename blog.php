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

    <?php
    // session_start();

    // if (!isset($_SESSION['username'])) {
    //     header('Location: login.php');
    //     exit();
    // }
    ?>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>


    <?php include('navbar.php'); ?>

    <!-- heading section start -->

    <section class="heading">
        <h3>our blog</h3>
        <p><a href="index.php">home</a> / <span>blog</span></p>
    </section>

    <!-- heading section end -->

    <!-- blog section start -->

    <section class="blog">
        <h1 class="title"> <span>our blogs</span> <button onclick="window.location.href='blog_create.php'" class="btn title-btn">Add new blog</button> </h1>

        <div class="box-container">
            <?php
            include('connection.php');
            $query = "SELECT id, title, content, image, date, author FROM blog ORDER BY id DESC";
            $data = $connection->query($query);

            if ($data->num_rows > 0) {
                while (list($id, $title, $content, $image, $date, $author) = mysqli_fetch_array($data)) {
            ?>
                    <div class="box">
                        <div class="blog-actions">
                            <a href="update_blog.php?id=<?php echo $id; ?>" class="ri-edit-box-line"></a>
                            <form action="blog_delete.php?id=<?php echo $id; ?>" method="POST">
                                <button name="submit" type="submit" class="ri-delete-bin-line" onclick="return confirm('Are you sure you want to delete?')"></button>
                            </form>
                        </div>
                        <div class="image">
                            <?php 
                            $blog_image_path = 'image/' . $image;
                            if (file_exists($blog_image_path)) {
                                echo '<img src="image/' . $image . '" alt="">';
                            } else {
                                echo '<img src="image/blog-1.jpg" alt="">';
                            }
                            ?>
                        </div>
                        <div class="content">
                            <h3><?php echo $title; ?></h3>
                            <p><?php echo substr($content, 0, 150); ?>...</p>
                            <a href="#" class="btn">read more</a>
                            <div class="icons">
                                <a href="#"> <i class="fas fa-calendar"></i> <?php echo $date; ?></a>
                                <a href="#"> <i class="fas fa-user"></i> by <?php echo $author; ?></a>
                            </div>
                        </div>
                    </div>
            <?php 
                } 
            } else {
                for ($i = 1; $i <= 6; $i++) {
            ?>
                    <div class="box">
                        <div class="image">
                            <img src="image/blog-<?php echo $i; ?>.jpg" alt="">
                        </div>
                        <div class="content">
                            <h3>blog title goes here ...</h3>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed minus, iusto quasi laboriosam
                                voluptatibus at esse maxime quod quae mollitia molestiae magnam aperiam aspernatur eius
                                obcaecati enim eveniet quis fugit!</p>
                            <a href="#" class="btn">read more</a>
                            <div class="icons">
                                <a href="#"> <i class="fas fa-calendar"></i> 21st may, 2023</a>
                                <a href="#"> <i class="fas fa-user"></i> by admin</a>
                            </div>
                        </div>
                    </div>
            <?php 
                }
            } ?>
        </div>
    </section>

    <!-- blog section end -->



    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>