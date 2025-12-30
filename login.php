<?php
session_start();

// Look for the KEY names, not the values
$host = getenv('MYSQLHOST');
$user = getenv('MYSQLUSER');
$pass = getenv('MYSQLPASSWORD');
$db   = getenv('MYSQLDATABASE');
$port = getenv('MYSQLPORT');

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_input = $_POST['username'];
    $pass_input = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $user_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // password_verify checks the hashed password in the DB
        if (password_verify($pass_input, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            echo "Login successful! Welcome.";
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "User not found.";
    }
}
?>