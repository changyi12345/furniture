<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>
    <?php include('connection.php');
    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $date = $_POST['date'];
        $author = $_POST['author'];
        $image = $_FILES['image']['name'];
        
        $query = "INSERT INTO blog (title, content, image, date, author) VALUES('$title', '$content', '$image', '$date', '$author')";
        $connection->query($query);
        move_uploaded_file($_FILES['image']['tmp_name'], 'image/' . $image);
        header('location:blog.php');
    }
    ?>

    <!-- register form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Blog Create Form</h3>

            <input type="text" name="title" placeholder="Enter blog title" class="box" required>
            <textarea name="content" placeholder="Enter blog content" class="box" rows="5" required></textarea>
            <input type="text" name="date" placeholder="Enter date (e.g., 21st may, 2023)" class="box" required>
            <input type="text" name="author" placeholder="Enter author name" class="box" required>
            <input type="file" name="image" placeholder="Upload blog image" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>
