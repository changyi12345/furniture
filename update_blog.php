<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Update</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>
    <?php include('connection.php');
    error_reporting(1);

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header('location:blog.php');
        exit();
    }

    $id = $_GET['id'];

    $old_data_query = "SELECT * FROM blog WHERE id=$id";
    $data_result = $connection->query($old_data_query);
    
    if ($data_result->num_rows == 0) {
        header('location:blog.php');
        exit();
    }
    
    $result_row = mysqli_fetch_array($data_result);

    $old_image = $result_row['image'];
    $old_title = $result_row['title'];
    $old_content = $result_row['content'];
    $old_date = $result_row['date'];
    $old_author = $result_row['author'];

    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $date = $_POST['date'];
        $author = $_POST['author'];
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

        $query = "UPDATE blog SET 
              title='$title',
              content='$content',
              image='$image',
              date='$date',
              author='$author'
            WHERE id=$id";

        $connection->query($query);
        header('location:blog.php');
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Update Blog Form</h3>

            <input type="text" name="title" value="<?php echo $old_title; ?>" placeholder="Enter blog title" class="box" required>
            <textarea name="content" placeholder="Enter blog content" class="box" rows="5" required><?php echo $old_content; ?></textarea>
            <input type="text" name="date" value="<?php echo $old_date; ?>" placeholder="Enter date (e.g., 21st may, 2023)" class="box" required>
            <input type="text" name="author" value="<?php echo $old_author; ?>" placeholder="Enter author name" class="box" required>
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
