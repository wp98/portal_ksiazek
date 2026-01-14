<?php
require_once "funkcje.php";

$komunikat = "";
$klasa = "";

// pobieramy wszystkie książki żeby zrobić z nich listę w select
$ksiazki = [];
$wynik = mysqli_query($con, "SELECT id, tytul, autor FROM ksiazki ORDER BY tytul ASC");
while ($wynik && ($row = mysqli_fetch_assoc($wynik))) $ksiazki[] = $row;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_ksiazki = (int)($_POST["id_ksiazki"] ?? 0);
  $autor_recenzji = trim($_POST["autor_recenzji"] ?? "");
  $ocena = (int)($_POST["ocena"] ?? 0);
  $tresc = trim($_POST["tresc"] ?? "");

  // glowne sprawdzanie czy wszystko jest i wstawianie recenzji do bazy
  if ($id_ksiazki <= 0) { $komunikat="Błąd: wybierz książkę."; $klasa="blad"; }
  elseif ($autor_recenzji=="") { $komunikat="Błąd: podaj autora recenzji."; $klasa="blad"; }
  elseif ($ocena < 1 || $ocena > 10) { $komunikat="Błąd: ocena musi być 1..10."; $klasa="blad"; }
  elseif ($tresc=="") { $komunikat="Błąd: treść recenzji jest wymagana."; $klasa="blad"; }
  else {
    $id_uzytkownika = pobierz_lub_dodaj_uzytkownika($con, $autor_recenzji);
    $tresc_db = mysqli_real_escape_string($con, $tresc);

    mysqli_query($con, "INSERT INTO recenzje(id_ksiazki,id_uzytkownika,ocena,tresc)
                        VALUES($id_ksiazki,$id_uzytkownika,$ocena,'$tresc_db')");
    $komunikat="OK: dodano recenzję.";
    $klasa="sukces";
  }
}
?>
<!doctype html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <title>Dodaj recenzję</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="kontener">

  <h1>Dodaj recenzję</h1>
  <?php wypisz_menu(); ?>

  <?php if ($komunikat != ""): ?>
    <div class="pudelko"><strong class="<?php echo h($klasa); ?>"><?php echo h($komunikat); ?></strong></div>
  <?php endif; ?>

  <form method="post">
    <label>Książka:
      <select name="id_ksiazki" required>
        <option value="">-- wybierz --</option>
        <?php foreach ($ksiazki as $k): ?>
          <option value="<?php echo (int)$k["id"]; ?>">
            <?php echo h($k["tytul"]); ?> (<?php echo h($k["autor"]); ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </label>

    <label>Autor recenzji (użytkownik):
      <input type="text" name="autor_recenzji" required>
    </label>

    <label>Ocena (1–10):
      <input type="number" name="ocena" min="1" max="10" required>
    </label>

    <label>Treść recenzji:
      <textarea name="tresc" required></textarea>
    </label>

    <button type="submit">Dodaj recenzję</button>
  </form>

</div>
</body>
</html>