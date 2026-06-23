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
    if (isset($_POST['submit'])) {
        $category_name = $_POST['category_name'];
        $image = $_FILES['image']['name'];
        
        $query = "INSERT INTO category (category_name,images) VALUES('$category_name', '$image')";
        $connection->query($query);
        move_uploaded_file($_FILES['image']['tmp_name'], 'image/' . $image);
        header('location:shop.php');
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>category Create Form</h3>

            <input type="text" name="category_name" placeholder="Enter your category name" class="box" required>
            <input type="file" name="image" placeholder="Upload your category image" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>