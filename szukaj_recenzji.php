<?php
require_once "funkcje.php";

// pobieramy autora z get i robimy bezpiecznie zeby nie wlecial sql injection
$autor = trim($_GET["autor"] ?? "");
$autor_db = mysqli_real_escape_string($con, $autor);

// glowne zapytanie sql - pokazuje wszystkie recenzje albo tylko od wybranego autora
$sql = "
SELECT r.data_dodania, u.nazwa AS autor_recenzji,
       k.tytul, k.autor AS autor_ksiazki, k.gatunek,
       r.ocena, r.tresc
FROM recenzje r
JOIN uzytkownicy u ON u.id = r.id_uzytkownika
JOIN ksiazki k ON k.id = r.id_ksiazki
";

if ($autor != "") {
  $sql .= " WHERE u.nazwa LIKE '%$autor_db%' ";
}

$sql .= " ORDER BY r.data_dodania DESC ";
$wynik = mysqli_query($con, $sql);
?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <title>Szukaj recenzji</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="kontener">

  <h1>Szukaj recenzji po autorze recenzji</h1>
  <?php wypisz_menu(); ?>

  <form method="get">
    <label>Autor recenzji:
      <input type="text" name="autor" value="<?php echo h($autor); ?>">
    </label>
    <button type="submit">Szukaj</button>
  </form>

  <?php while ($wynik && ($row = mysqli_fetch_assoc($wynik))): ?>
    <div class="pudelko">
      <div class="male"><strong><?php echo h($row["autor_recenzji"]); ?></strong> | <?php echo h($row["data_dodania"]); ?></div>
      <div><strong><?php echo h($row["tytul"]); ?></strong> — <?php echo h($row["autor_ksiazki"]); ?> (<?php echo h($row["gatunek"]); ?>)</div>
      <div>Ocena: <strong><?php echo (int)$row["ocena"]; ?>/10</strong></div>
      <div><?php echo nl2br(h($row["tresc"])); ?></div>
    </div>
  <?php endwhile; ?>

</div>
</body>
</html>