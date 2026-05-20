<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_FILES['photo']['error']) && $_FILES['photo']['error'] == 0) {
        if (isset($_FILES['photo']['size']) && $_FILES['photo']['size'] <= 1000000000) {
            if (isset($_FILES['photo']['type']) && $_FILES['photo']['type'] == 'image/png') {
                move_uploaded_file($_FILES['photo']['tmp_name'],'photos/' . $_FILES['photo']['name']);
            } else {
                echo "Please upload png file only";
            }
        } else {
            echo "Please upload upto 100mb file";
        }
    } else {
        echo "Please choose file";
    }
    echo "Success";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>
<body>
<h1>File Upload</h1>
<form action="" method="post" enctype="multipart/form-data">
<label for="image">Image</label>
<input type="file" name="photo" />
<input type="submit" value="Upload" />
</form>
</body>
</html>