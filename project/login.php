<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registration_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form data is sent
if (isset($_POST['email']) && isset($_POST['pwd'])) {
    $email = $_POST['email'];
    $pwd = $_POST['pwd'];

   $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($pwd, $user['pwd'])) {
            echo "<h2>Login Successful</h2>";
            echo "Welcome back, " . htmlspecialchars($user['name']) . "!";
            header("Location: courses.html");
            exit;
        } else {
            echo "<h3 style='color:red;'>Invalid email or password</h3>";
        }
    } else {
        echo "<h3 style='color:red;'>Invalid email or password</h3>";
    }

    $stmt->close();
}

$conn->close();
?>
