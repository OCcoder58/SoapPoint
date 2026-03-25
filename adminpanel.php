<?php
session_start();
include "includes/cookies.php";
require_once "includes/dbaccess.php";

// Nur Admin darf rein
if (empty($_SESSION["is_admin"]) || $_SESSION["is_admin"] != 1) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["create_news"])) {
    $titel = trim($_POST["news_titel"] ?? "");
    $text = trim($_POST["news_text"] ?? "");
    $datum = $_POST["news_datum"] ?? "";

    if ($titel === "" || $text === "" || $datum === "") {
        $error = "Bitte Titel, Text und Datum ausfüllen.";
    } else {
        $stmt = $db_obj->prepare(
            "INSERT INTO news (titel, text, datum) VALUES (?, ?, ?)"
        );

        if (!$stmt) {
            $error = "DB-Fehler (prepare): " . $db_obj->error;
        } else {
            $stmt->bind_param("sss", $titel, $text, $datum);
            if ($stmt->execute()) {
                $success = "News gespeichert!";
            } else {
                $error = "DB-Fehler (execute): " . $stmt->error;
            }
            $stmt->close();
        }
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_news_id"])) {
    $nid = (int) $_POST["delete_news_id"];

    $stmt = $db_obj->prepare("DELETE FROM news WHERE newsID = ?");
    if ($stmt) {
        $stmt->bind_param("i", $nid);
        $stmt->execute();
        $stmt->close();
        $success = "News gelöscht!";
    } else {
        $error = "DB-Fehler (delete): " . $db_obj->error;
    }
}
$news_list = [];
$res = $db_obj->query(
    "SELECT newsID, titel, text, datum 
     FROM news 
     ORDER BY datum DESC"
);

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $news_list[] = $row;
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_id"])) {
    $deleteId = (int) ($_POST["delete_id"] ?? 0);

   
    $img = null;
    $get = $db_obj->prepare("SELECT bild FROM produkt WHERE produktID = ? LIMIT 1");
    if ($get) {
        $get->bind_param("i", $deleteId);
        $get->execute();
        $res = $get->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $img = $row["bild"] ?? null;
        $get->close();
    }

    $del = $db_obj->prepare("DELETE FROM produkt WHERE produktID = ?");
    if (!$del) {
        $error = "DB-Fehler (delete prepare): " . $db_obj->error;
    } else {
        $del->bind_param("i", $deleteId);
        if ($del->execute()) {
            
            if (!empty($img)) {
                $path = __DIR__ . "/uploads/" . $img;
                if (is_file($path)) {
                    @unlink($path);
                }
            }
            $success = "Artikel gelöscht!";
        } else {
            $error = "DB-Fehler (delete execute): " . $del->error;
        }
        $del->close();
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["create_article"])) {
    $name = trim($_POST["name"] ?? "");
    $beschreibung = trim($_POST["beschreibung"] ?? "");
    $preis = trim($_POST["preis"] ?? "");
    $datum = trim($_POST["datum"] ?? "");

    if ($name === "" || $beschreibung === "" || $preis === "" || $datum === "") {
        $error = "Bitte alle Felder ausfüllen (Name, Beschreibung, Preis, Datum).";
    } elseif (!is_numeric($preis)) {
        $error = "Preis muss eine Zahl sein.";
    } else {
      
        $bildName = null;
        if (!empty($_FILES["picture"]["name"])) {
            if (!is_dir(__DIR__ . "/uploads")) {
                mkdir(__DIR__ . "/uploads", 0777, true);
            }

            $tmp = $_FILES["picture"]["tmp_name"];
            $orig = basename($_FILES["picture"]["name"]);
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

            $allowed = ["jpg", "jpeg", "png", "webp"];
            if (!in_array($ext, $allowed, true)) {
                $error = "Nur jpg, jpeg, png, webp erlaubt.";
            } else {
                $bildName = uniqid("img_", true) . "." . $ext;
                if (!move_uploaded_file($tmp, __DIR__ . "/uploads/" . $bildName)) {
                    $error = "Bild-Upload fehlgeschlagen.";
                }
            }
        }

        if ($error === "") {
            $stmt = $db_obj->prepare("INSERT INTO produkt (name, bild, beschreibung, preis, datum) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) {
                $error = "DB-Fehler (insert prepare): " . $db_obj->error;
            } else {
                $preisNum = (float) $preis;
                $stmt->bind_param("sssds", $name, $bildName, $beschreibung, $preisNum, $datum);

                if ($stmt->execute()) {
                    $success = "Artikel gespeichert!";
                } else {
                    $error = "DB-Fehler (insert execute): " . $stmt->error;
                }
                $stmt->close();
            }
        }
    }
}


$produkte = [];
$list = $db_obj->query("SELECT produktID, name, preis, datum, bild FROM produkt ORDER BY produktID DESC");
if ($list) {
    while ($row = $list->fetch_assoc()) {
        $produkte[] = $row;
    }
} else {
    if ($error === "")
        $error = "DB-Fehler beim Laden: " . $db_obj->error;
}
?>
<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<head>
    <title>Admin panel</title>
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

    <div class="container mt-5 pt-5 mb-5">
        <h1>Admin Panel</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <h3 class="mt-4">Artikel anlegen</h3>
        <form enctype="multipart/form-data" method="post" action="adminpanel.php">
            <input type="hidden" name="create_article" value="1">

            <label for="name">Name:</label><br />
            <input type="text" id="name" name="name" required /><br /><br />

            <label for="beschreibung">Beschreibung:</label><br />
            <textarea id="beschreibung" name="beschreibung" required></textarea><br /><br />

            <label for="preis">Preis:</label><br />
            <input type="text" id="preis" name="preis" required /><br /><br />

            <label for="datum">Datum:</label><br />
            <input type="date" id="datum" name="datum" required /><br /><br />

            <label for="picture">Bild (optional):</label><br />
            <input type="file" id="picture" name="picture"><br /><br />

            <input type="submit" value="Artikel speichern">
        </form>

        <h3 class="mt-5">Artikel löschen</h3>

        <?php if (count($produkte) === 0): ?>
            <div class="alert alert-info">Noch keine Artikel vorhanden.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-striped align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Preis</th>
                            <th>Datum</th>
                            <th>Bild</th>
                            <th>Aktion</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produkte as $p): ?>
                            <tr>
                                <td><?= (int) $p["produktID"] ?></td>
                                <td><?= htmlspecialchars($p["name"]) ?></td>
                                <td><?= htmlspecialchars(number_format((float) $p["preis"], 2, ',', '.')) ?> €</td>
                                <td><?= htmlspecialchars($p["datum"]) ?></td>
                                <td><?= htmlspecialchars($p["bild"] ?? "") ?></td>
                                <td>
                                    <form method="post" action="adminpanel.php"
                                        onsubmit="return confirm('Artikel wirklich löschen?');">
                                        <input type="hidden" name="delete_id" value="<?= (int) $p["produktID"] ?>">
                                        <input type="submit" value="Löschen">
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>


        <h3 class="mt-5">News posten</h3>

        <form method="post" action="adminpanel.php">
            <input type="hidden" name="create_news" value="1">

            <label>Titel:</label><br>
            <input type="text" name="news_titel" required><br><br>

            <label>Text:</label><br>
            <textarea name="news_text" required></textarea><br><br>

            <label>Datum:</label><br>
            <input type="date" name="news_datum" required><br><br>

            <input type="submit" value="News speichern">
        </form>

        <h3 class="mt-4">News verwalten</h3>

        <?php if (empty($news_list)): ?>
            <div class="alert alert-info">Noch keine News vorhanden.</div>
        <?php else: ?>
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titel</th>
                        <th>Datum</th>
                        <th>Aktion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($news_list as $n): ?>
                        <tr>
                            <td><?= (int) $n["newsID"] ?></td>
                            <td><?= htmlspecialchars($n["titel"]) ?></td>
                            <td><?= htmlspecialchars($n["datum"]) ?></td>
                            <td>
                                <form method="post" action="adminpanel.php"
                                    onsubmit="return confirm('News wirklich löschen?');">
                                    <input type="hidden" name="delete_news_id" value="<?= (int) $n["newsID"] ?>">
                                    <input type="submit" value="Löschen">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>

    <?php include "includes/footer.php"; ?>
</body>

</html>