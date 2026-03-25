<?php
session_start();

$pid = (int)($_POST["produktID"] ?? 0);
if ($pid > 0 && isset($_SESSION["cart"][$pid])) {
  unset($_SESSION["cart"][$pid]);
}

header("Location: warenkorb.php");
exit;
