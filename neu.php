<?php
  include "db.php";
  $meldung = "";

  // Nur wenn das Formular abgeschickt wurde
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Eingaben holen und absichern
    $titel = mysqli_real_escape_string($db, $_POST["titel"]);
    $autor = mysqli_real_escape_string($db, $_POST["autor"]);
    $genre = mysqli_real_escape_string($db, $_POST["genre"]);
    $seiten = mysqli_real_escape_string($db, $_POST["seiten"]);
    $jahr = mysqli_real_escape_string($db, $_POST["jahr"]);
    $einband = mysqli_real_escape_string($db, $_POST["einband"]);
    $gelesen = mysqli_real_escape_string($db, $_POST["gelesen"]);
    $bewertung = mysqli_real_escape_string($db, $_POST["bewertung"]);

    // Leere Bewertung wird als NULL gespeichert
    if ($bewertung == "") {
      $bewertung = "NULL";
    }

    // Buch in die Datenbank schreiben
    $db->query("INSERT INTO buecher (titel, autor, genre, seiten, erscheinungsjahr, einband, gelesen, bewertung)
                VALUES ('$titel', '$autor', '$genre', '$seiten', '$jahr', '$einband', '$gelesen', $bewertung)");
    $meldung = "Buch gespeichert!";
  }
?>
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Neues Buch</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="seite">
  <div class="menue">
    <a href="index.php">Alle Bücher</a>
    <span>❦</span>
    <a href="neu.php">Neues Buch</a>
  </div>

  <div class="titelbild">
    <h1>Ein neues Kapitel</h1>
    <p>Füge eurer Bibliothek ein Buch hinzu</p>
  </div>
  <div class="spitze"></div>

  <div class="inhalt">
    <h2>Neues Buch</h2>
    <div class="zierde">❧</div>
    <p class="text-center"><?php echo $meldung; ?></p>

    <form action="neu.php" method="post" class="karte">
      <p>Titel: <input class="form-control" type="text" name="titel" required></p>
      <p>Autor: <input class="form-control" type="text" name="autor" required></p>
      <p>Genre: <input class="form-control" type="text" name="genre" required></p>
      <p>Seiten: <input class="form-control" type="number" name="seiten" min="1" required></p>
      <p>Erscheinungsjahr: <input class="form-control" type="number" name="jahr" required></p>
      <p>Einband:
        <select class="form-select" name="einband">
          <option>Hardcover</option>
          <option>Taschenbuch</option>
        </select>
      </p>
      <p>Gelesen:
        <select class="form-select" name="gelesen">
          <option value="1">Ja</option>
          <option value="0">Nein</option>
        </select>
      </p>
      <p>Bewertung (1-5): <input class="form-control" type="number" name="bewertung" min="1" max="5"></p>
      <div class="text-center"><input class="knopf" type="submit" value="Speichern"></div>
    </form>
  </div>

  <div class="spitze"></div>
  <div class="fuss">
    <p>Es war einmal ein Bücherregal …</p>
    <span>❧ ❦ ☙</span>
  </div>
</div>
</body>
</html>