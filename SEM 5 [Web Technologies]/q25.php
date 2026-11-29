<!--
23. Write a PHP script to connect to a MySQL database and fetch data from a table.
-->

<?php

$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS mydatabase");
$conn->select_db("mydatabase");

$conn->query("CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
)");

$check = $conn->query("SELECT COUNT(*) AS total FROM students");
$row = $check->fetch_assoc();

if ($row["total"] == 0) {

    $stmt = $conn->prepare("INSERT INTO students (name, email) VALUES (?, ?)");

    $students = [
        ["Rahul", "rahul@gmail.com"],
        ["Priya", "priya@gmail.com"],
        ["Amit", "amit@gmail.com"]
    ];

    foreach ($students as $student) {
        $name = $student[0];
        $email = $student[1];

        $stmt->bind_param("ss", $name, $email);
        $stmt->execute();
    }

    $stmt->close();
}

$result = $conn->query("SELECT * FROM students");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
</head>
<body>

<h2>Student Records</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
    ?>

    <tr>
        <td><?php echo htmlspecialchars($row["id"]); ?></td>
        <td><?php echo htmlspecialchars($row["name"]); ?></td>
        <td><?php echo htmlspecialchars($row["email"]); ?></td>
    </tr>

    <?php
        }
    } else {
        echo "<tr><td colspan='3'>No records found.</td></tr>";
    }
    ?>

</table>

</body>
</html>

<?php
$conn->close();
?>