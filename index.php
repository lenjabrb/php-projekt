<?php
  ini_set('display_errors', 1);   // Fehler im Browser anzeigen
  error_reporting(E_ALL);
  include "db.php";   

  $result = $db->query("SELECT * FROM buecher");
?>
<!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <title>Unsere Bücher</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">
  <h1>Unsere Bücher</h1>
  <table class="table table-striped">
    <tr>
      <th>Titel</th><th>Autor</th><th>Genre</th><th>Seiten</th>
      <th>Jahr</th><th>Einband</th><th>Gelesen</th><th>Bewertung</th>
    </tr>
    <?php
      while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["titel"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["autor"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["genre"]) . "</td>";
        echo "<td>" . $row["seiten"] . "</td>";
        echo "<td>" . $row["erscheinungsjahr"] . "</td>";
        echo "<td>" . $row["einband"] . "</td>";
        echo "<td>" . ($row["gelesen"] ? "Ja" : "Nein") . "</td>";
        echo "<td>" . $row["bewertung"] . "</td>";
        echo "</tr>";
      }
    ?>
  </table>
</body>
</html>