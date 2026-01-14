<?php
require_once "polaczenie.php";

function h($tekst) {
  return htmlspecialchars($tekst, ENT_QUOTES, "UTF-8");
}

// sprawdza id użytkownika, jeśli nie ma to go zakłada
function pobierz_lub_dodaj_uzytkownika($con, $nazwa) {
  $nazwa = trim($nazwa);
  $nazwa_db = mysqli_real_escape_string($con, $nazwa);

  $sql = "SELECT id FROM uzytkownicy WHERE nazwa='$nazwa_db' LIMIT 1";
  $wynik = mysqli_query($con, $sql);

  if ($wynik && mysqli_num_rows($wynik) > 0) {
    $row = mysqli_fetch_assoc($wynik);
    return (int)$row["id"];
  }

  mysqli_query($con, "INSERT INTO uzytkownicy(nazwa) VALUES('$nazwa_db')");
  return mysqli_insert_id($con);
}

// do wypisania menu
function wypisz_menu() {
  echo '<div class="menu">
    <a href="index.php">Start</a>
    <a href="dodaj_ksiazke.php">Dodaj książkę</a>
    <a href="dodaj_recenzje.php">Dodaj recenzję</a>
    <a href="szukaj_ksiazek.php">Szukaj książek</a>
    <a href="szukaj_recenzji.php">Szukaj recenzji</a>
  </div>';
}
