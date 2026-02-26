<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registration_db";

// Database connection
$conn = new mysqli('localhost', 'root', '', 'registration_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data safely
$name = $_POST['name']??'';
$email = $_POST['email']??'';
$idnumber = $_POST['idnumber']??'';
$kcse_year = $_POST['kcse_year']??'';
$course = $_POST['course']??'';
$pwd = $_POST['pwd']??'';
$hashed_pwd = password_hash($pwd, PASSWORD_DEFAULT);

// Insert data
$sql = "INSERT INTO users (name, email, idnumber, kcse_year, course, pwd)
        VALUES ('$name', '$email', '$idnumber', '$kcse_year', '$course', '$hashed_pwd')";

if ($conn->query($sql) === TRUE) {
    echo '<script type="text/javascript">';
    echo 'alert("Registration Succesfull");';
    echo 'window.location.href ="login.html";';
    echo '</script>';
exit;

} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
