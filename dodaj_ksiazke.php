<?php
require_once "funkcje.php";


$komunikat = "";
$klasa = "";
// sprawdzamy czy to post i pobieramy dane z formularza
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $tytul = trim($_POST["tytul"] ?? "");
  $autor = trim($_POST["autor"] ?? "");
  $gatunek = trim($_POST["gatunek"] ?? "");
  $rok = trim($_POST["rok"] ?? "");
  $uzytkownik = trim($_POST["uzytkownik"] ?? "");
  // podstawowe sprawdzenie czy wszystko jest
  if ($tytul=="" || $autor=="" || $gatunek=="" || $uzytkownik=="") {
    $komunikat = "Błąd: Tytuł, autor, gatunek i użytkownik dodający są wymagane.";
    $klasa = "blad";
  } else {
    $id_dodal = pobierz_lub_dodaj_uzytkownika($con, $uzytkownik);

    $tytul_db = mysqli_real_escape_string($con, $tytul);
    $autor_db = mysqli_real_escape_string($con, $autor);
    $gatunek_db = mysqli_real_escape_string($con, $gatunek);

    // glowne zapytanie insert do bazy
    $rok_i = (int)$rok;
    $sql = "INSERT INTO ksiazki(tytul, autor, gatunek, rok, id_dodal)
            VALUES('$tytul_db','$autor_db','$gatunek_db',$rok_i,$id_dodal)";
    
    mysqli_query($con, $sql);
    $komunikat = "OK: dodano książkę.";
    $klasa = "sukces";
  }
}
?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <title>Dodaj książkę</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="kontener">

  <h1>Dodaj książkę</h1>
  <?php wypisz_menu(); ?>

  <?php if ($komunikat != ""): ?>
    <div class="pudelko"><strong class="<?php echo h($klasa); ?>"><?php echo h($komunikat); ?></strong></div>
  <?php endif; ?>

  <form method="post">
    <label>Tytuł (wymagane):
      <input type="text" name="tytul" required>
    </label>

    <label>Autor książki (wymagane):
      <input type="text" name="autor" required>
    </label>

    <label>Gatunek (wymagane):
      <input type="text" name="gatunek" required placeholder="np. fantasy, kryminał">
    </label>

    <label>Rok wydania (wymagane):
      <input type="number" name="rok" min="0" max="2026" required>
    </label>

    <label>Użytkownik dodający (wymagane):
      <input type="text" name="uzytkownik" required placeholder="np. Jan Kowalski">
    </label>

    <button type="submit">Dodaj</button>
  </form>

</div>
</body>
</html>