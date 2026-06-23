<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Update</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>
    <?php include('connection.php');
    error_reporting(1);

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header('location:about.php');
        exit();
    }

    $id = $_GET['id'];

    $old_data_query = "SELECT * FROM services WHERE id=$id";
    $data_result = $connection->query($old_data_query);
    
    if ($data_result->num_rows == 0) {
        header('location:about.php');
        exit();
    }
    
    $result_row = mysqli_fetch_array($data_result);

    $old_image = $result_row['image'];
    $old_title = $result_row['title'];
    $old_description = $result_row['description'];

    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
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

        $query = "UPDATE services SET 
              title='$title',
              description='$description',
              image='$image'
            WHERE id=$id";

        $connection->query($query);
        header('location:about.php');
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Update Service Form</h3>

            <input type="text" name="title" value="<?php echo $old_title; ?>" placeholder="Enter service title" class="box" required>
            <textarea name="description" placeholder="Enter service description" class="box" rows="4" required><?php echo $old_description; ?></textarea>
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
