<?php
$conn = new mysqli("localhost", "root", "", "lunaria_core");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];
  $email = $_POST["email"];

  // Hash the password
  $password_hash = password_hash($password, PASSWORD_DEFAULT);

  // Prepare and execute insert
  $stmt = $conn->prepare("INSERT INTO users (username, password_hash, email) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $username, $password_hash, $email);

  if ($stmt->execute()) {
    echo "You are marked. Welcome to Lunaria.";
  } else {
    echo "Registration failed: " . $stmt->error;
  }

  $stmt->close();
}
$conn->close();
?>
