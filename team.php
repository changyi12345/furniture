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
        <h3>our team</h3>
        <p><a href="index.php">home</a> / <span>team</span></p>
    </section>

    <!-- heading section end -->

    <!-- team section start -->

    <section class="team">

        <h1 class="title"> <span>our team</span> <button onclick="window.location.href='team_create.php'" class="btn title-btn">Add new team</button> </h1>

        <div class="box-container">
            <?php
            include('connection.php');
            $query = "SELECT id, name, position, image FROM team ORDER BY id DESC";
            $data = $connection->query($query);

            if ($data->num_rows > 0) {
                while (list($id, $name, $position, $image) = mysqli_fetch_array($data)) {
            ?>
                    <div class="box">
                        <div class="share">
                            <a href="update_team.php?id=<?php echo $id; ?>" class="ri-edit-box-line"></a>
                            <form action="team_delete.php?id=<?php echo $id; ?>" method="POST">
                                <button name="submit" type="submit" class="ri-delete-bin-line" onclick="return confirm('Are you sure you want to delete?')"></button>
                            </form>
                        </div>
                        <div class="image">
                            <?php 
                            $team_image_path = 'image/' . $image;
                            if (file_exists($team_image_path)) {
                                echo '<img src="image/' . $image . '" alt="">';
                            } else {
                                echo '<img src="image/team-1.jpg" alt="">';
                            }
                            ?>
                        </div>
                        <div class="user">
                            <h3><?php echo $name; ?></h3>
                            <span><?php echo $position; ?></span>
                        </div>
                    </div>
            <?php 
                } 
            } else {
                for ($i = 1; $i <= 6; $i++) {
            ?>
                    <div class="box">
                        <div class="share">
                            <a href="#" class="ri-edit-box-line"></a>
                            <a href="#" class="ri-delete-bin-line"></a>
                        </div>
                        <div class="image">
                            <img src="image/team-<?php echo $i; ?>.jpg" alt="">
                        </div>
                        <div class="user">
                            <h3>john deo</h3>
                            <span>designer</span>
                        </div>
                    </div>
            <?php 
                }
            } ?>
        </div>
    </section>

    <!-- team section end -->







    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>