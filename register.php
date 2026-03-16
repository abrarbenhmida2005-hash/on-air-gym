<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "onairgym";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$age = $_POST['age'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$goal = $_POST['goal'];
$gender = $_POST['gender'];

$sql = "INSERT INTO members (name, age, phone, email, goal, gender)
VALUES ('$name','$age','$phone','$email','$goal','$gender')";

if ($conn->query($sql) === TRUE) {
echo "Registration successful!";
} else {
echo "Error: " . $conn->error;
}

$conn->close();

?>