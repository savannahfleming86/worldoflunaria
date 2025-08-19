<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: zone.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Welcome to Lunaria</title>
  <link rel="stylesheet" href="styles/world.css" />
  <script src="scripts/map.js" defer></script>
</head>
<body>
  <div class="particle-overlay"></div>

  <div id="world-container">
    <!-- Login Gate -->
    <div class="login-container">
      <h1>Gate to Lunaria</h1>
      <p>The world awaits... but only the marked may enter.</p>

      <!-- Tab Buttons -->
      <div class="tab-buttons">
        <button onclick="showTab('login')">Enter</button>
        <button onclick="showTab('register')">Mark Me</button>
      </div>

      <!-- Login Form -->
      <form id="login" class="tab-content" action="login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Enter</button>
      </form>

      <!-- Register Form -->
      <form id="register" class="tab-content hidden" action="register.php" method="POST">
        <input type="text" name="username" placeholder="Choose a name" required>
        <input type="email" name="email" placeholder="Your scrollmail (email)">
        <input type="password" name="password" placeholder="Create a secret phrase" required>
        <button type="submit">Mark Me</button>
      </form>
    </div>
  </div>

  <script>
    function showTab(tabId) {
      document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
      });
      document.getElementById(tabId).classList.remove('hidden');
    }
  </script>
</body>
</html>
