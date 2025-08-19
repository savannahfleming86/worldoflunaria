<?php
session_start();
$conn = new mysqli("localhost", "root", "", "lunaria_core");

$user_id = $_SESSION["user_id"] ?? null;

if (!$user_id) {
  header("Location: index.html");
  exit();
}

$stmt = $conn->prepare("SELECT username, school_zone FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $school_zone);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Lunaria Zone Portal</title>
  <link rel="stylesheet" href="styles/map.css">
</head>
<body>
  <div class="container">
    <header>
      <h1>Welcome to Lunaria, <?php echo htmlspecialchars($username); ?> 🌙</h1>
      <p>
        <?php
          if ($school_zone) {
            echo "Your soul has aligned with <strong>$school_zone</strong>. Enter your realm.";
          } else {
            echo "You have not yet chosen your path. Begin at the <a href='placement.php'>Initiation Grounds</a>.";
          }
        ?>
      </p>
    </header>

    <main>
      <div class="zone-grid">
        <?php
          $zones = ["Hearthstone", "Horizon", "Elf Academy"];
          foreach ($zones as $zone) {
            $class = ($school_zone === $zone) ? "zone unlocked" : "zone locked";
            echo "<div class='$class'>$zone</div>";
          }

          if (!$school_zone) {
            echo "<div class='zone available'><a href='placement.php'>Initiation Grounds</a></div>";
          }
        ?>
      </div>
    </main>
  </div>
</body>
</html>
