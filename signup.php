<?php
session_start();
include "includes/cookies.php";
require_once "includes/dbaccess.php"; 

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $fname = trim($_POST["fname"] ?? "");
  $lname = trim($_POST["lname"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $pw1 = $_POST["password"] ?? "";
  $pw2 = $_POST["password2"] ?? "";


  if ($pw1 !== $pw2) {
    $error = "Passwörter stimmen nicht überein.";
  } else {
    
    $stmt = $db_obj->prepare("SELECT UID FROM user WHERE email = ? LIMIT 1");
    if (!$stmt) {
      $error = "DB-Fehler (prepare).";
    } else {
      $stmt->bind_param("s", $email);
      $stmt->execute();
      $stmt->store_result();

      if ($stmt->num_rows > 0) {
        $error = "Dieser Username/E-Mail ist bereits vergeben.";
      } else {
      
        $hash = password_hash($pw1, PASSWORD_DEFAULT);

        $ins = $db_obj->prepare("INSERT INTO user (vorname, nachname, email, password) VALUES (?, ?, ?, ?)");
        if (!$ins) {
          $error = "DB-Fehler (insert prepare).";
        } else {
          $ins->bind_param("ssss", $fname, $lname, $email, $hash);

          if ($ins->execute()) {
            $success = "Registrierung erfolgreich! Du kannst dich jetzt einloggen.";
          } else {
            $error = "Registrierung fehlgeschlagen (DB): " . $ins->error;
          }
          $ins->close();
        }
      }
      $stmt->close();
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registrieren</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <div class="container-fluid">
    <?php include "includes/nav.php"; ?>
  

  </div>
  <div class="container  mt-5 pt-5 mb-5">
    <div>
      <h1>Welcome to the sign up page</h1>
    </div>

    <div>
      <?php if ($error): ?>
        <div class="alert alert-danger">
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success">
          <?= htmlspecialchars($success) ?>
        </div>
      <?php endif; ?>
      <form action="signup.php" method="post">
        <label for="fname">First name:</label><br />
        <input type="text" id="fname" name="fname" required /><br />
        <label for="lname">Last name:</label><br />
        <input type="text" id="lname" name="lname" required /><br />
        <label for="email">E-Mail:</label><br />
        <input type="email" id="email" name="email" required /><br />
        <label for="password">Password:</label><br />
        <input type="password" id="password" name="password" required /><br />
        <label for="password">Repeat Password:</label><br />
        <input type="password" id="password2" name="password2" required /><br /><br /><br /><br />
        <input type="submit" value="Submit" />
      </form>
    </div>
  </div>

  <?php include "includes/footer.php"; ?>
</body>

</html>