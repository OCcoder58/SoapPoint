<?php
session_start();
include "includes/cookies.php";
require_once "includes/dbaccess.php";

$cart = $_SESSION["cart"] ?? [];
$items = [];
$total = 0.0;

if (!empty($cart)) {
    $ids = array_keys($cart);
    $placeholders = implode(",", array_fill(0, count($ids), "?"));
    $types = str_repeat("i", count($ids));

    $stmt = $db_obj->prepare("SELECT produktID, name, preis FROM produkt WHERE produktID IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $pid = (int) $row["produktID"];
        $qty = (int) $cart[$pid];
        $row["qty"] = $qty;
        $row["sum"] = $qty * (float) $row["preis"];
        $total += $row["sum"];
        $items[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Warenkorb</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <div class="container-fluid">
        <?php include "includes/nav.php"; ?>
    </div>

    <div class="container mt-5 pt-5 mb-5">
        <h1>Shopping Cart</h1>

        <?php if (empty($items)): ?>
            <div class="alert alert-info">Dein Warenkorb ist leer.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Artikel</th>
                            <th>Menge</th>
                            <th>Preis</th>
                            <th>Summe</th>
                            <th>Aktionen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td><?= htmlspecialchars($it["name"]) ?></td>
                                <td><?= (int) $it["qty"] ?></td>
                                <td><?= htmlspecialchars(number_format((float) $it["preis"], 2, ',', '.')) ?> €</td>
                                <td><?= htmlspecialchars(number_format((float) $it["sum"], 2, ',', '.')) ?> €</td>
                                <td class="d-flex gap-2">

                                   
                                    <form method="post" action="addToCart.php" class="m-0">
                                        <input type="hidden" name="produktID" value="<?= (int) $it["produktID"] ?>">
                                        <button type="submit" class="btn btn-success btn-sm">+1</button>
                                    </form>

                                    
                                    <form method="post" action="removeFromCart.php" class="m-0">
                                        <input type="hidden" name="produktID" value="<?= (int) $it["produktID"] ?>">
                                        <button type="submit" class="btn btn-warning btn-sm">-1</button>
                                    </form>

                                   
                                    <form method="post" action="removeItem.php" class="m-0"
                                        onsubmit="return confirm('Artikel entfernen?');">
                                        <input type="hidden" name="produktID" value="<?= (int) $it["produktID"] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Entfernen</button>
                                    </form>

                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <h4>Total: <?= htmlspecialchars(number_format($total, 2, ',', '.')) ?> €</h4>

            <form method="post" action="clearCart.php" class="mt-3">
                <button type="submit" class="btn btn-secondary">Bestellen</button>
            </form>
        <?php endif; ?>
    </div>

    <?php include "includes/footer.php"; ?>
</body>

</html>