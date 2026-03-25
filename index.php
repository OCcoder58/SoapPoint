<?php
session_start();
include "includes/cookies.php";

require_once "includes/dbaccess.php";

$news = [];
$nres = $db_obj->query(
  "SELECT titel, text, datum 
   FROM news 
   ORDER BY datum DESC 
   LIMIT 5"
);

if ($nres) {
  while ($row = $nres->fetch_assoc()) {
    $news[] = $row;
  }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SoapPoint</title>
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

  <div class="container mt-5 mb-5">

    <?php if (isset($_SESSION["vorname"])): ?>
      <div class="alert alert-success text-center">
        Willkommen <?= htmlspecialchars($_SESSION["vorname"]) ?> !
      </div>
    <?php endif; ?>

    <div class="row pt-5">
      <div class="col-md d-flex justify-content-center">
        <img id="img_bei_index"
          src="SoapPoint.png"
          alt="oh man" height="300px" />
      </div>
      <div class="col-md">
        <h1>Naturseife</h1>
        <p>
          Willkommen zu unserer Naturseife, wo wir Naturseife an Kunden
          verkaufen, die interessiert sind an Naturseife. Habe ich erzählt,
          dass wir Naturseife verkaufen?
        </p>
      </div>
    </div>
    <div class="container mt-5 mb-5">
      <h2>News</h2>

      <?php if (empty($news)): ?>
        <p>Noch keine News.</p>
      <?php else: ?>
        <?php foreach ($news as $n): ?>
          <div class="card bg-dark text-white mb-3">
            <div class="card-body">
              <h5 class="card-title">
                <?= htmlspecialchars($n["titel"]) ?>
              </h5>
              <small class="text-secondary">
                <?= htmlspecialchars($n["datum"]) ?>
              </small>
              <p class="card-text mt-2">
                <?= nl2br(htmlspecialchars($n["text"])) ?>
              </p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

    </div>
  </div>

  <?php include "includes/footer.php"; ?>

</body>

</html>