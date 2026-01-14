<?php
require_once "funkcje.php";
?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <title>Portal recenzji książek</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="kontener">

  <h1>Portal recenzji książek</h1>
  <?php wypisz_menu(); ?>

  <div class="pudelko">
    <h2>Funkcjonalności</h2>
    <ul>
      <li>Dodawanie książek.</li>
      <li>Dodawanie recenzji do istniejącej książki.</li>
      <li>Wyszukiwanie książek.</li>
      <li>Wyszukiwanie recenzji po autorze recenzji.</li>
    </ul>
  </div>

</div>
</body>
</html>
