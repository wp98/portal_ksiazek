<?php
require_once "funkcje.php";

// pobieramy parametry wyszukiwania z get
$fraza = trim($_GET["fraza"] ?? "");
$min = (int)($_GET["min"] ?? 1);
$max = (int)($_GET["max"] ?? 10);
$kierunek = $_GET["kierunek"] ?? "desc";

if ($min < 1) $min = 1;
if ($max > 10) $max = 10;
if ($min > $max) { $t=$min; $min=$max; $max=$t; }

$fraza_db = mysqli_real_escape_string($con, $fraza);

// glowne zapytanie - książki ze średnią oceną w wybranym zakresie
$sql = "
SELECT k.id, k.tytul, k.autor, k.gatunek, u.nazwa AS dodal,
       AVG(r.ocena) AS srednia_ocena, COUNT(r.id) AS liczba_recenzji
FROM ksiazki k
JOIN uzytkownicy u ON u.id = k.id_dodal
LEFT JOIN recenzje r ON r.id_ksiazki = k.id
";

if ($fraza != "") {
  $sql .= " WHERE (k.tytul LIKE '%$fraza_db%' OR k.autor LIKE '%$fraza_db%' OR k.gatunek LIKE '%$fraza_db%') ";
}

$sql .= " GROUP BY k.id ";
$sql .= " HAVING srednia_ocena IS NOT NULL AND srednia_ocena >= $min AND srednia_ocena <= $max ";

$sql .= ($kierunek=="asc")
  ? " ORDER BY srednia_ocena ASC, liczba_recenzji DESC, k.tytul ASC "
  : " ORDER BY srednia_ocena DESC, liczba_recenzji DESC, k.tytul ASC ";

$wynik = mysqli_query($con, $sql);
?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <title>Szukaj książek</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="kontener">

  <h1>Szukaj książek</h1>
  <?php wypisz_menu(); ?>

  <form method="get">
    <label>Fraza (tytuł/autor/gatunek):
      <input type="text" name="fraza" value="<?php echo h($fraza); ?>">
    </label>

    <label>Średnia ocena od:
      <select name="min">
        <?php for ($i=1; $i<=10; $i++): ?>
          <option value="<?php echo $i; ?>" <?php echo ($min==$i ? "selected" : ""); ?>><?php echo $i; ?></option>
        <?php endfor; ?>
      </select>
    </label>

    <label>Średnia ocena do:
      <select name="max">
        <?php for ($i=1; $i<=10; $i++): ?>
          <option value="<?php echo $i; ?>" <?php echo ($max==$i ? "selected" : ""); ?>><?php echo $i; ?></option>
        <?php endfor; ?>
      </select>
    </label>

    <label>Kierunek sortowania:
      <select name="kierunek">
        <option value="asc" <?php echo ($kierunek=="asc" ? "selected" : ""); ?>>od najgorszej do najlepszej</option>
        <option value="desc" <?php echo ($kierunek=="desc" ? "selected" : ""); ?>>od najlepszej do najgorszej</option>
      </select>
    </label>

    <button type="submit">Szukaj</button>
  </form>

  <div class="pudelko male">
    Wyniki pokazują tylko książki, które mają co najmniej jedną recenzję.
  </div>

  <table>
    <tr>
      <th>Tytuł</th>
      <th>Autor</th>
      <th>Gatunek</th>
      <th>Dodał</th>
      <th>Średnia ocena</th>
      <th>Liczba recenzji</th>
    </tr>
    <?php while ($wynik && ($row = mysqli_fetch_assoc($wynik))): ?>
      <tr>
        <td><?php echo h($row["tytul"]); ?></td>
        <td><?php echo h($row["autor"]); ?></td>
        <td><?php echo h($row["gatunek"]); ?></td>
        <td><?php echo h($row["dodal"]); ?></td>
        <td><?php echo number_format((float)$row["srednia_ocena"], 2); ?></td>
        <td><?php echo (int)$row["liczba_recenzji"]; ?></td>
      </tr>
    <?php endwhile; ?>
  </table>

</div>
</body>
</html>