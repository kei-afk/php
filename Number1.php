<?php
// Sample array (data source)
$students = [
    ["name" => "Ram", "age" => 20, "course" => "BCA"],
    ["name" => "Shyam", "age" => 21, "course" => "BIM"],
    ["name" => "Hari", "age" => 19, "course" => "CSIT"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Content Example</title>
    <style>
        .card {
            border: 1px solid #ccc;
            padding: 10px;
            margin: 10px;
            width: 200px;
            display: inline-block;
            border-radius: 8px;
            box-shadow: 2px 2px 5px gray;
        }
    </style>
</head>
<body>

<h2>1. Dynamic HTML List</h2>
<ul>
    <?php
    foreach($students as $s) {
        echo "<li>" . $s['name'] . "</li>";
    }
    ?>
</ul>

<h2>2. Dynamic HTML Table</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Course</th>
    </tr>
    <?php
    foreach($students as $s) {
        echo "<tr>";
        echo "<td>{$s['name']}</td>";
        echo "<td>{$s['age']}</td>";
        echo "<td>{$s['course']}</td>";
        echo "</tr>";
    }
    ?>
</table>

<h2>3. Dynamic Card Layout</h2>
<?php
foreach($students as $s) {
    echo "<div class='card'>";
    echo "<h3>{$s['name']}</h3>";
    echo "<p>Age: {$s['age']}</p>";
    echo "<p>Course: {$s['course']}</p>";
    echo "</div>";
}
?>

</body>
</html>