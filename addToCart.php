<?php
session_start();

$pid = (int) ($_POST["produktID"] ?? 0);
if ($pid <= 0) {
    header("Location: article.php");
    exit;
}

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$_SESSION["cart"][$pid] = ($_SESSION["cart"][$pid] ?? 0) + 1;

header("Location: warenkorb.php");
exit;
