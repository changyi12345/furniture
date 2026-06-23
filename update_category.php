<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>category Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>
    <?php include('connection.php');
    error_reporting(1);

    // ID ကို GET method ဖြင့် ယူပြီး စစ်ဆေးပါမည်
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        header('location:shop.php');
        exit();
    }

    $id = $_GET['id'];

    // old data ကို ရှာပါ
    $old_data_query = "SELECT * FROM category WHERE id=$id";
    $data_result = $connection->query($old_data_query);
    
    // data မရှိပါက shop.php သို့ ပြန်ပို့ပါ
    if ($data_result->num_rows == 0) {
        header('location:shop.php');
        exit();
    }
    
    $result_row = mysqli_fetch_array($data_result);

    // image old and name old
    $old_image = $result_row['images'];
    $old_name = $result_row['category_name'];

    if (isset($_POST['submit'])) {
        $category_name = $_POST['category_name'];
        // image upload
        $new_image = $_FILES['image']['name'];

        if (!empty($new_image)) {
            $image = $new_image;
            move_uploaded_file($_FILES['image']['tmp_name'], 'image/' . $image);

            // delete old image
            if (!empty($old_image) && file_exists('image/' . $old_image)) {
                unlink('image/' . $old_image);
            }
        } else {
            $image = $old_image;
        }

        // update query (IMPORTANT: column names are ccategory_name and images)
        $query = "UPDATE category SET 
              category_name='$category_name',
              images='$image'
            WHERE id=$id";

        $connection->query($query);
        header('location:shop.php');
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Update Category Form</h3>

            <input type="text" name="category_name" value="<?php echo $old_name; ?>" placeholder="Enter your category name" class="box" required>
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