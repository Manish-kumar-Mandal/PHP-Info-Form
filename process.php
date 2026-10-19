<?php

require "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$father = $_POST['father'];
$college = $_POST['college'];
$branch = $_POST['branch'];
$regd = $_POST['regd'];
$gender = $_POST['gender'];
$ph_no = $_POST['ph_no'];

$sql = "INSERT INTO student2
        (name, email, password, father, college, branch, regd, gender, ph_no)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssssss",
    $name,
    $email,
    $password,
    $father,
    $college,
    $branch,
    $regd,
    $gender,
    $ph_no
);

if ($stmt->execute()) {

    echo "<h2>Data Inserted Successfully!</h2>";
    echo "<a href='index.php'>Go Back</a>";

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>