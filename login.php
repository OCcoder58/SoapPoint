<?php
session_start();
include "includes/cookies.php";
require_once "includes/dbaccess.php"; 

$error = "";


$ADMIN_USER = "admin";
$ADMIN_PASS = "passwort";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $pw = $_POST["password"] ?? "";

  
  if ($email === $ADMIN_USER && $pw === $ADMIN_PASS) {
    $_SESSION["user_id"] = -1; 
    $_SESSION["email"] = "admin";
    $_SESSION["vorname"] = "Admin";
    $_SESSION["nachname"] = "";
    $_SESSION["is_admin"] = 1;

    header("Location: index.php");
    exit;
  }

  
  $stmt = $db_obj->prepare("SELECT UID, vorname, nachname, email, password FROM user WHERE email = ? LIMIT 1");
  if (!$stmt) {
    $error = "DB-Fehler (prepare).";
  } else {
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if (!$user || !password_verify($pw, $user["password"])) {
      $error = "Falsche E-Mail oder Passwort.";
    } else {
      $_SESSION["user_id"] = (int)$user["UID"];
      $_SESSION["email"] = $user["email"];
      $_SESSION["vorname"] = $user["vorname"];
      $_SESSION["nachname"] = $user["nachname"];
      $_SESSION["is_admin"] = 0;

      header("Location: index.php");
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<head>
  <title>Login</title>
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

  <div class="container mt-5">
    <div class="d-flex justify-content-center pt-5">
      <h1>Login Page</h1>
    </div>

    <div class="text-center pt-5">
      <div class="mb-4">

        <?php if ($error): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
          <label for="email">E-Mail:</label><br />
          <input type="text" id="email" name="email" required /><br />
          <label for="password">Password:</label><br />
          <input type="password" id="password" name="password" required />
          <br /><br /><br /><br />
          <input type="submit" value="Submit" />
        </form>
      </div>

      <div>
        <p>
          No account yet? Sign up <a href="signup.php">here!</a>
        </p>
      </div>
    </div>
  </div>

  <?php include "includes/footer.php"; ?>
</body>
</html>
