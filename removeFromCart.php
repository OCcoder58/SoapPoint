<?php
session_start();

$pid = (int) ($_POST["produktID"] ?? 0);
if ($pid <= 0) {
    header("Location: warenkorb.php");
    exit;
}

if (!isset($_SESSION["cart"]) || !isset($_SESSION["cart"][$pid])) {
    header("Location: warenkorb.php");
    exit;
}

$_SESSION["cart"][$pid] -= 1;
if ($_SESSION["cart"][$pid] <= 0) {
    unset($_SESSION["cart"][$pid]);
}

header("Location: warenkorb.php");
exit;
