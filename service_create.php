<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>
    <?php include('connection.php');
    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $image = $_FILES['image']['name'];
        
        $query = "INSERT INTO services (title, description, image) VALUES('$title', '$description', '$image')";
        $connection->query($query);
        move_uploaded_file($_FILES['image']['tmp_name'], 'image/' . $image);
        header('location:about.php');
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Service Create Form</h3>

            <input type="text" name="title" placeholder="Enter service title" class="box" required>
            <textarea name="description" placeholder="Enter service description" class="box" rows="4" required></textarea>
            <input type="file" name="image" placeholder="Upload service image" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>
