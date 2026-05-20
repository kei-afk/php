<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$err = [];
$name = $email = $password = $phone = $gender = $faculty = "";
// Name Validation
if (isset($_POST['name']) && !empty($_POST['name']) && trim($_POST['name'])) {
$name = $_POST['name'];
if (!preg_match('/^[A-Za-z ]+$/', $name)) {
$err['name'] = "Enter valid Name";
}
} else {
$err['name'] = "Enter Name";
}

//Email Validation
if(isset($_POST['email'])&& !empty($_POST['email'])&&trim($_POST['email'])){
$email=$_POST['email'];
if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    $err['email']="Enter valid email";
}
}else{
    $err['email']="Enter email";
}

// Password validation
if (isset($_POST['password']) && !empty($_POST['password']) && trim($_POST['password'])) {
$password = $_POST['password'];

if (strlen($password) < 3) {
$err['password'] = 'Password must be at least 3 characters';
}

} else {
$err['password'] = 'Enter password';
}

//Phone number Validation
if(isset($_POST['phone'])&& !empty($_POST['phone'])&& trim($_POST['phone'])){
$phone=$_POST['phone'];
if(!filter_var($phone,FILTER_VALIDATE_INT)){
    $err['phone']="Enter valid phone";
}
}else{
$err['phone']="Enter phone";
}

// Gender Validation
if (isset($_POST['gender']) && !empty($_POST['gender']) && trim($_POST['gender'])) {
$gender = $_POST['gender'];
if (!preg_match('/^[A-Za-z]+$/', $gender)) {
$err['gender'] = "Enter valid gender";
}
} else {
$err['gender'] = "Enter gender";
}

// Faculty Validation
if (isset($_POST['faculty']) && !empty($_POST['faculty']) && trim($_POST['faculty'])) {
$faculty = $_POST['faculty'];
if (!preg_match('/^[A-Za-z ]+$/', $faculty)) {
$err['faculty'] = "Enter valid faculty";
}
} else {
$err['faculty'] = "Enter faculty";
}

if (count($err) == 0) {
$connect = new mysqli('localhost','root','','project');
if (!$connect) {
die('Database Connection Error');
}
$sql = "INSERT INTO registrations(Name,Email,Password,Phone,Gender,Faculty)
VALUES('$name','$email','$password','$phone','$gender','$faculty')";
//execute sql
$connect->query($sql);
if ($connect->affected_rows == 1) {
echo "Success";
} else {
echo "Failed";
}
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Form</title>
</head>
<body>

<h1>Registration Form</h1>

<form action="" method="post" novalidate>

<label>Name</label>
<input type="text" name="name" placeholder="Enter Name" value="<?php echo isset($name) ? $name : ''; ?>">
<?php echo isset($err['name']) ? $err['name'] : ''; ?>
<br><br>

<label>Email</label>
<input type="text" name="email" placeholder="Enter Email" value="<?php echo isset($email) ? $email : ''; ?>">
<?php echo isset($err['email']) ? $err['email'] : ''; ?>
<br><br>

<label>Password</label>
<input type="password" name="password" placeholder="Enter password" value="<?php echo isset($password) ? $password : ''; ?>">
<?php echo isset($err['password']) ? $err['password'] : ''; ?>
<br><br>

<label>Phone</label>
<input type="name" name="phone" placeholder="Enter Phone" value="<?php echo isset($phone) ? $phone : ''; ?>">
<?php echo isset($err['phone']) ? $err['phone'] : ''; ?>
<br><br>

<label>Gender</label>
<input type="text" name="gender" placeholder="Enter Gender" value="<?php echo isset($gender) ? $gender : ''; ?>">
<?php echo isset($err['gender']) ? $err['gender'] : ''; ?>
<br><br>

<label>Faculty</label>
<input type="text" name="faculty" placeholder="Enter Faculty" value="<?php echo isset($faculty) ? $faculty : ''; ?>">
<?php echo isset($err['faculty']) ? $err['faculty'] : ''; ?>
<br><br>

<input type="submit" name="register" value="Register" >

</form>

</body>
</html>