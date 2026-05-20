<?php
// --- STORE OR MODIFY (SAME PROCESS) ---
if (isset($_POST['save'])) {
    setcookie("book_name", $_POST['book_name'], time() + 3600, "/");
    setcookie("author", $_POST['author'], time() + 3600, "/");
    setcookie("price", $_POST['price'], time() + 3600, "/");
    echo "Book Data stored / Modified successfully! <br>";
}

// --- DELETE ---
if (isset($_POST['delete'])) {
    setcookie("book_name", "", time() - 3600, "/");
    setcookie("author", "", time() - 3600, "/");
    setcookie("price", "", time() - 3600, "/");
    echo "Cookies Deleted! <br>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modify Books cookies</title>
</head>
<body>
    <h2>Modify Book Details</h2>
    <form method="post">
        Book Name: <input type="text" name="book_name" value="<?php echo isset($_COOKIE['book_name']) ? $_COOKIE['book_name'] : ''; ?>"><br><br>
        Author: <input type="text" name="author" value="<?php echo isset($_COOKIE['author']) ? $_COOKIE['author'] : ''; ?>"><br><br>
        Price: <input type="text" name="price" value="<?php echo isset($_COOKIE['price']) ? $_COOKIE['price'] : ''; ?>"><br><br>
        
        <button type="submit" name="save">save/modify</button>
        <button type="submit" name="delete">Delete</button>
    </form>

    <hr>
    <h2>Current Book Data</h2>

<?php
// --- RETRIEVE ---
if (isset($_COOKIE['book_name'])) {
    echo "Book Name: " . $_COOKIE['book_name'] . "<br>";
    echo "Author: " . $_COOKIE['author'] . "<br>";
    echo "Price: " . $_COOKIE['price'] . "<br>";
} else {
    echo "No data found!";
}
?>
</body>
</html>