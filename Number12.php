<?php
// DELETE books data cookies
setcookie("book_name", "", time() - 3600);
setcookie("author", "", time() - 3600);
setcookie("price", "", time() - 3600);
echo "Books data cookies deleted successfully!";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Books cookies</title>
</head>
<body>
<h2>Current Book Data</h2>
<?php
// check if cookies exist
if (isset($_COOKIE['book_name'])) {
    echo "Book Name: " . $_COOKIE['book_name'] . "<br>";
    echo "Author: " . $_COOKIE['author'] . "<br>";
    echo "price : " . $_COOKIE['price'];
} else {
    echo "No book data found";
}
?>
</body>
</html>