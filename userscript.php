<?php
session_start();
$conn = new mysqli("localhost", "root", "", "lunaria_core");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $username = $_POST["username"];
  $password = $_POST["password"];

  $stmt = $conn->prepare("SELECT id, password_hash, school_zone FROM users WHERE username = ?");
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $password_hash, $school_zone);
    $stmt->fetch();

    if (password_verify($password, $password_hash)) {
      $_SESSION["user_id"] = $id;
      $_SESSION["school_zone"] = $school_zone;
      header("Location: zone.php");
      exit();
    } else {
      echo "Incorrect password.";
    }
  } else {
    echo "User not found.";
  }

  $stmt->close();
}
$conn->close();
?>
