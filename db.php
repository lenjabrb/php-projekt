<?php
  // Verbindung: Server, Benutzer, Passwort, Datenbank
  $db = new mysqli("localhost", "root", "", "buecher_db");

  // Falls es nicht klappt: abbrechen und Fehler zeigen
  if ($db->connect_error) {
    die("Verbindungsfehler: " . $db->connect_error);
  }

  // Damit ä, ö und ü richtig angezeigt werden
  $db->set_charset("utf8mb4");
?>