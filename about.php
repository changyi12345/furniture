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
        <h3>about us</h3>
        <p><a href="index.php">home</a> / <span>about</span></p>
    </section>

    <!-- heading section end -->



    <!-- about section start -->

    <section class="about">
        <?php
        include('connection.php');
        $about_query = "SELECT * FROM about LIMIT 1";
        $about_data = $connection->query($about_query);

        if ($about_data->num_rows > 0) {
            $about_row = mysqli_fetch_array($about_data);
            $about_image = $about_row['image'];
            $about_welcome = $about_row['welcome_text'];
            $about_title = $about_row['title'];
            $about_desc1 = $about_row['description1'];
            $about_desc2 = $about_row['description2'];
        } else {
            $about_image = 'about-img.jpg';
            $about_welcome = 'welcome to our shop';
            $about_title = 'we make your home more astonishing';
            $about_desc1 = 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid fugit labore facere non autem soluta tempora natus, sequi obcaecati esse officia aspernatur impedit dignissimos ut porro praesentium similique numquam magnam.';
            $about_desc2 = 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Numquam sequi illo cum expedita, eius laboriosam? Blanditiis quisquam, iure nisi, ex amet odit obcaecati eaque voluptatibus porro repudiandae sit libero debitis!';
        }
        ?>

        <div class="about-actions">
            <a href="about_update.php" class="ri-edit-box-line"></a>
        </div>

        <div class="image">
            <?php 
            $about_img_path = 'image/' . $about_image;
            if (file_exists($about_img_path)) {
                echo '<img src="image/' . $about_image . '" alt="">';
            } else {
                echo '<img src="image/about-img.jpg" alt="">';
            }
            ?>
        </div>

        <div class="content">
            <span><?php echo $about_welcome; ?></span>
            <h3><?php echo $about_title; ?></h3>
            <p><?php echo $about_desc1; ?></p>
            <p><?php echo $about_desc2; ?></p>
            <a href="#" class="btn">read more</a>
        </div>

    </section>

    <!-- about section end -->


    <!-- services section start -->

    <section class="services">

        <h1 class="title"> <span>our services</span> <button onclick="window.location.href='service_create.php'" class="btn title-btn">Add new service</button> </h1>

        <div class="box-container">
            <?php
            $service_query = "SELECT id, title, description, image FROM services ORDER BY id DESC";
            $service_data = $connection->query($service_query);

            if ($service_data->num_rows > 0) {
                while (list($id, $title, $description, $image) = mysqli_fetch_array($service_data)) {
            ?>
                    <div class="box">
                        <div class="service-actions">
                            <a href="service_update.php?id=<?php echo $id; ?>" class="ri-edit-box-line"></a>
                            <form action="service_delete.php?id=<?php echo $id; ?>" method="POST">
                                <button name="submit" type="submit" class="ri-delete-bin-line" onclick="return confirm('Are you sure you want to delete?')"></button>
                            </form>
                        </div>
                        <?php 
                        $serv_img_path = 'image/' . $image;
                        if (file_exists($serv_img_path)) {
                            echo '<img src="image/' . $image . '" alt="">';
                        } else {
                            echo '<img src="image/serv-1.png" alt="">';
                        }
                        ?>
                        <h3><?php echo $title; ?></h3>
                        <p><?php echo substr($description, 0, 100); ?>...</p>
                        <a href="#" class="btn">read more</a>
                    </div>
            <?php 
                } 
            } else {
                for ($i = 1; $i <= 3; $i++) {
            ?>
                    <div class="box">
                        <div class="service-actions">
                            <a href="#" class="ri-edit-box-line"></a>
                            <a href="#" class="ri-delete-bin-line"></a>
                        </div>
                        <img src="image/serv-<?php echo $i; ?>.png" alt="">
                        <h3><?php echo ['product selling', 'product designing', '24 / 7 support'][$i-1]; ?></h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Possimus id necessitatibus atque quod dicta. Esse perferendis sit vel quam deleniti voluptate. Provident molestias quibusdam recusandae quas illum ratione natus hic.</p>
                        <a href="#" class="btn">read more</a>
                    </div>
            <?php 
                }
            } ?>
        </div>

    </section>

    <!-- services section end -->






    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>