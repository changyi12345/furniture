<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Update</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>
    <?php include('connection.php');
    error_reporting(1);

    $check_query = "SELECT * FROM about LIMIT 1";
    $check_result = $connection->query($check_query);

    if ($check_result->num_rows == 0) {
        $insert_default = "INSERT INTO about (welcome_text, title, description1, description2, image) VALUES ('welcome to our shop', 'we make your home more astonishing', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid fugit labore facere non autem soluta tempora natus, sequi obcaecati esse officia aspernatur impedit dignissimos ut porro praesentium similique numquam magnam.', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Numquam sequi illo cum expedita, eius laboriosam? Blanditiis quisquam, iure nisi, ex amet odit obcaecati eaque voluptatibus porro repudiandae sit libero debitis!', 'about-img.jpg')";
        $connection->query($insert_default);
        header('location:about_update.php');
        exit();
    }

    $old_data_query = "SELECT * FROM about LIMIT 1";
    $data_result = $connection->query($old_data_query);
    $result_row = mysqli_fetch_array($data_result);

    $old_image = $result_row['image'];
    $old_welcome = $result_row['welcome_text'];
    $old_title = $result_row['title'];
    $old_desc1 = $result_row['description1'];
    $old_desc2 = $result_row['description2'];

    if (isset($_POST['submit'])) {
        $welcome = $_POST['welcome_text'];
        $title = $_POST['title'];
        $desc1 = $_POST['description1'];
        $desc2 = $_POST['description2'];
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

        $query = "UPDATE about SET 
              welcome_text='$welcome',
              title='$title',
              description1='$desc1',
              description2='$desc2',
              image='$image'
            WHERE id=1";

        $connection->query($query);
        header('location:about.php');
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Update About Form</h3>

            <input type="text" name="welcome_text" value="<?php echo $old_welcome; ?>" placeholder="Enter welcome text" class="box" required>
            <input type="text" name="title" value="<?php echo $old_title; ?>" placeholder="Enter title" class="box" required>
            <textarea name="description1" placeholder="Enter description 1" class="box" rows="4" required><?php echo $old_desc1; ?></textarea>
            <textarea name="description2" placeholder="Enter description 2" class="box" rows="4" required><?php echo $old_desc2; ?></textarea>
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
