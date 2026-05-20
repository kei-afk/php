<?php
session_start();

$email = $password = "";
$err = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Email validation
    if (isset($_POST['email']) && trim($_POST['email']) !== '') {
        $email = $_POST['email'];
    } else {
        $err['email'] = "Enter email";
    }

    // Password validation
    if (isset($_POST['password']) && trim($_POST['password']) !== '') {
        $password = $_POST['password'];
    } else {
        $err['password'] = "Enter password";
    }

    // If no errors → check database
    if (count($err) == 0) {

        $conn = new mysqli('localhost', 'root', '', 'project');

        if ($conn->connect_error) {
            die("Connection failed");
        }

        // Prepared statement (safe)
        $stmt = $conn->prepare("SELECT * FROM registrations WHERE Email = ? AND Password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            // Login success
            $_SESSION['email'] = $email;
            echo "Login Successful";
            // header("Location: dashboard.php"); // optional redirect
        } else {
            echo "Invalid Email or Password";
        }

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login Form</h2>

<form method="post">

<label>Email</label>
<input type="text" name="email" value="<?php echo $email ?? ''; ?>">
<?php echo $err['email'] ?? ''; ?>
<br><br>

<label>Password</label>
<input type="password" name="password">
<?php echo $err['password'] ?? ''; ?>
<br><br>

<input type="submit" value="Login">

</form>

</body>
</html>