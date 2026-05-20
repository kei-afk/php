<?php
$si = $ci = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p = $_POST['principal'];
    $r = $_POST['rate'];
    $t = $_POST['time'];
    // Simple Interest
    if (isset($_POST['simple'])) {
        $si = ($p * $r * $t) / 100;
    }
    // Compound Interest
    if (isset($_POST['compound'])) {
        $amount = $p * pow((1 + $r/100), $t);
        $ci = $amount - $p;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Interest Calculator</title>
</head>
<body>

<h2>Interest Calculator</h2>

<form method="post">
    <label>Principal:</label>
    <input type="number" name="principal" value="<?php echo $p;?>" required><br><br>

    <label>Rate (%):</label>
    <input type="number" name="rate" value="<?php echo $r;?>" required><br><br>

    <label>Time (years):</label>
    <input type="number" name="time" value="<?php echo $t;?>" required><br><br>

    <button type="submit" name="simple" >Calculate Simple Interest</button>
    <button type="submit" name="compound" >Calculate Compound Interest</button>
</form>

<h3>Result:</h3>

<?php
if ($si !== "") {
    echo "Simple Interest = " . $si;
}

if ($ci !== "") {
    echo "<br>Compound Interest = " . $ci;
}
?>

</body>
</html>