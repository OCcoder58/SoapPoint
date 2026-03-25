<?php
session_start();
include "includes/cookies.php";
require_once "includes/dbaccess.php";

$sort = $_GET['sort'] ?? 'datum_desc';
$suche = trim($_GET['suche'] ?? '');

$orderBy = "produktID DESC";

switch ($sort) {
  case 'preis_asc': $orderBy = "preis ASC"; break;
  case 'preis_desc': $orderBy = "preis DESC"; break;
  case 'name_asc': $orderBy = "name ASC"; break;
  case 'name_desc': $orderBy = "name DESC"; break;
  case 'datum_asc': $orderBy = "datum ASC"; break;
  case 'datum_desc': $orderBy = "datum DESC"; break;
}

$sort = $_GET['sort'] ?? 'datum_desc';

$orderBy = "produktID DESC"; 

switch ($sort) {
  case 'preis_asc':
    $orderBy = "preis ASC";
    break;
  case 'preis_desc':
    $orderBy = "preis DESC";
    break;
  case 'name_asc':
    $orderBy = "name ASC";
    break;
  case 'name_desc':
    $orderBy = "name DESC";
    break;
  case 'datum_asc':
    $orderBy = "datum ASC";
    break;
  case 'datum_desc':
    $orderBy = "datum DESC";
    break;
}

$produkte = [];
$error = "";


if ($suche !== '') {
  $sql = "SELECT produktID, name, beschreibung, preis, datum, bild
          FROM produkt
          WHERE name LIKE ? OR beschreibung LIKE ?
          ORDER BY $orderBy";
  $stmt = $db_obj->prepare($sql);
  $like = "%$suche%";
  $stmt->bind_param("ss", $like, $like);
  $stmt->execute();
  $res = $stmt->get_result();
} else {
  $sql = "SELECT produktID, name, beschreibung, preis, datum, bild
          FROM produkt
          ORDER BY $orderBy";
  $res = $db_obj->query($sql);
}
if (!$res) {
  $error = "DB-Fehler beim Laden der Artikel: " . $db_obj->error;
} else {
  while ($row = $res->fetch_assoc()) {
    $produkte[] = $row;
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Article</title>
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
    <h1>Articles</h1>

    <form method="get" class="mb-4 d-flex gap-2">
  <input 
    type="text" 
    name="suche" 
    class="form-control" 
    placeholder="Produkt suchen..." 
    value="<?= htmlspecialchars($suche) ?>">

  <?php if (!empty($sort)): ?>
    <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
  <?php endif; ?>

  <button type="submit" class="btn btn-primary">Suchen</button>
</form>

    <div class="mb-4 d-flex flex-wrap gap-2">
      <a href="article.php?sort=preis_asc" class="btn btn-outline-primary">Preis ↑</a>
      <a href="article.php?sort=preis_desc" class="btn btn-outline-primary">Preis ↓</a>

      <a href="article.php?sort=name_asc" class="btn btn-outline-primary">Name A–Z</a>
      <a href="article.php?sort=name_desc" class="btn btn-outline-primary">Name Z–A</a>

      <a href="article.php?sort=datum_asc" class="btn btn-outline-primary">Datum ↑</a>
      <a href="article.php?sort=datum_desc" class="btn btn-outline-primary">Datum ↓</a>
    </div>


    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!$error && count($produkte) === 0): ?>
      <div class="alert alert-info">Noch keine Artikel vorhanden.</div>
    <?php endif; ?>

    <div class="row g-4 mt-2">
      <?php foreach ($produkte as $p): ?>
        <?php
        $name = $p["name"] ?? "";
        $beschreibung = $p["beschreibung"] ?? "";
        $preis = $p["preis"] ?? "";
        $datum = $p["datum"] ?? "";
        $bild = $p["bild"] ?? null;

        $imgSrc = !empty($bild) ? "uploads/" . $bild : null;
        ?>

        <div class="col-12 col-md-6 col-lg-4">
          <div class="card h-100">
            <?php if ($imgSrc): ?>
              <img src="<?= htmlspecialchars($imgSrc) ?>" class="card-img-top" alt="Produktbild">
            <?php endif; ?>

            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($name) ?></h5>
              <p class="card-text text-dark"><?= nl2br(htmlspecialchars($beschreibung)) ?></p>
            </div>

            <div class="card-footer d-flex flex-column gap-2">
              <div class="d-flex justify-content-between align-items-center">
                <strong><?= htmlspecialchars(number_format((float) $preis, 2, ',', '.')) ?> €</strong>
                <small><?= htmlspecialchars($datum) ?></small>
              </div>

              
              <form method="post" action="addToCart.php">
                <input type="hidden" name="produktID" value="<?= (int) $p["produktID"] ?>">
                <button type="submit" class="btn btn-primary w-100">
                  In den Warenkorb
                </button>
              </form>
             
            </div>
          </div>
        </div>

      <?php endforeach; ?>
    </div>
  </div>

  <?php include "includes/footer.php"; ?>
</body>

</html>