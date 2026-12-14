<?php
  include "db.php";
  $result = $db->query("SELECT * FROM buecher");
?>
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Unsere Bücher</title>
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
    <h1>Unsere Bücher</h1>
    <p>Eine kleine Bibliothek voller Geschichten</p>
  </div>
  <div class="spitze"></div>

  <div class="inhalt">
    <h2>Das Bücherregal</h2>
    <div class="zierde">❧</div>
    <div class="table-responsive">
      <table class="table">
        <tr>
          <th>Titel</th><th>Autor</th><th>Genre</th><th>Seiten</th>
          <th>Jahr</th><th>Einband</th><th>Gelesen</th><th>Bewertung</th>
        </tr>
        <?php
          while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td class='titel'>" . htmlspecialchars($row["titel"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["autor"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["genre"]) . "</td>";
            echo "<td>" . $row["seiten"] . "</td>";
            echo "<td>" . $row["erscheinungsjahr"] . "</td>";
            echo "<td>" . htmlspecialchars($row["einband"]) . "</td>";

            if ($row["gelesen"] == 1) {
              echo "<td>Ja</td>";
            } else {
              echo "<td>Nein</td>";
            }

            echo "<td>" . $row["bewertung"] . "</td>";
            echo "</tr>";
          }
        ?>
      </table>
    </div>
  </div>

  <div class="spitze"></div>
  <div class="fuss">
    <p>Es war einmal ein Bücherregal …</p>
    <span>❧ ❦ ☙</span>
  </div>
</div>
</body>
</html>