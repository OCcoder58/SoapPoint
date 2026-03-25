<nav class="navbar navbar-expand-sm bg-dark navbar-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">SoapPoint</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
      aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link" href="index.php">Main Page</a>
        <a class="nav-link" href="impressum.php">Impressum</a>
        <a class="nav-link" href="article.php">Article</a>

      </div>

    
      <div class="navbar-nav ms-auto">
        
        <?php if (!isset($_SESSION["user_id"])): ?>
          <a class="nav-link" href="signup.php">Sign up</a>
          <a class="nav-link" href="login.php">Login</a>
        <?php endif; ?>

       
        <?php if (isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] == 1): ?>
          <a class="nav-link" href="adminpanel.php">Adminpanel</a>
          <a class="nav-link" href="warenkorb.php">Shopping Cart</a>
        <?php endif; ?>

        
        <?php if (isset($_SESSION["user_id"])): ?>
          <a class="nav-link" href="warenkorb.php">Shopping Cart</a>
          <a class="nav-link" href="logout.php">Logout</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>