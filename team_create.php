<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>
    <?php include('connection.php');
    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $position = $_POST['position'];
        $image = $_FILES['image']['name'];
        
        $query = "INSERT INTO team (name, position, image) VALUES('$name', '$position', '$image')";
        $connection->query($query);
        move_uploaded_file($_FILES['image']['tmp_name'], 'image/' . $image);
        header('location:team.php');
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Team Create Form</h3>

            <input type="text" name="name" placeholder="Enter team member name" class="box" required>
            <input type="text" name="position" placeholder="Enter position" class="box" required>
            <input type="file" name="image" placeholder="Upload team member image" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>
