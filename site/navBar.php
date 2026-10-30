<?php
if ($_SESSION["loggedIn"]) {
    include("adminDash.php");
} else { ?>
    <div class="topnav">
      <div class="country-logo">
        <img src="/noun_Earth_2199992.svg" alt="Logo" style="height: auto; max-height: 45px;">
        <h5 class="region-name"><a href="https://treatise.geolex.org/" style="color: orange; text-decoration: none;">Treatise</a></h5>
      </div>
      <a href="index.php">Home</a>
      <a href="plotOrderDiversity.php">Plot Diversity Curves</a>
      <a href="tree.php"> Tree of Life</a>
      <a href="aboutPageTreatise.php">About</a>
      <a style="margin-left: auto; padding-right: 10px;" href="/login.php">Admin Login</a>
    </div>
  <?php
} ?>
