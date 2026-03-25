<?php
session_start();
include "includes/cookies.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Impressum</title>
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
    <div class="d-flex justify-content-center pt-5 mb-5">
      <h1 class=>Impressum</h1>
    </div>
    <div class="row mb-5">
      <div class="col-md 4">
        <p><b>Shop name:</b> SoapPoint</p>
        <p><b>Owners</b>: Alex & Oguzhan</p>
      </div>
      <div class="col-md 4">
        <p><b>Adress:</b></p>
        <p>Erlachgasse 79</p>
        <p>1100 Wien</p>
        <p>Österreich</p>
      </div>

      <div class="col-md 4">
        <p><b>Contact</b></p>
        <p>Phone: +43 (0)1 234 56 78</p>
        <p>soappoint@store.at</p>
      </div>
    </div>
    <div class="row mb-5">
      <div class="col-md 4">
        <p><b>Business Activity: </b>Online retail of consumer goods</p>
      </div>

      <div class="col-md 4">
        <p><b>VAT Number: ATU67676767</b></p>
        <p><b>Company Register Number: </b>FN 55555 a</p>
        <p><b>Company Register Court</b>Commpercial Court of Vienna</p>
        <p><b>Supervisory Authority according to the ECG (E-Commerce Act):</b>Distinct Authority for the15th District
        </p>
      </div>

      <div class="col-md 4">
        <p><b>Member of: </b>Vienna Economic Chamber - Trade Division</p>
      </div>
    </div>
    <div class="row">
      <div class="col-md 4">
        <p>
          <b>Responsible for Content according to § 24 MedienG Austrian Media Act:
          </b>
        </p>
        <p>Alex & Oguzhan, Erlachgasse 79, 1100 Vienna</p>
      </div>
      <div class="col-md 4">
      </div>
      <div class="col-md 4">
        <p><b>Online Dispute Resolution:</b></p>
        <p>European Commission's Online Dispute Resolution platform (OS):</p>
        <p><a href="https://ec.europa.eu/commission/presscorner/detail/en/ip_25_2730"
            target="_blank">https://ec.europa.eu/commission/presscorner/detail/en/ip_25_2730</a></p>
      </div>
    </div>
  </div>

  <?php include "includes/footer.php"; ?>

</body>

</html>