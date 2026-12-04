# Changelog

## Unveröffentlicht

### Neu (Rechte)
- Rechte pro Benutzergruppe: Unter „Öffnungszeiten“ der Gruppe (und des Benutzers) wählt man, welche Bereiche bearbeitet werden dürfen: Orte, Zeitpläne (inkl. Zeitfenster), Ausnahmen, Schließungen. Beispiel: Eine Gruppe mit nur „Ausnahmen“ sieht die Ortsliste, kann aber nur die Ausnahmen pflegen. Ohne Auswahl ist der Zugriff nicht eingeschränkt (wie bisher); Administratoren sind nie eingeschränkt
- Neue Spalte `opentimes_permissions` in `tl_user_group` und `tl_user` (Datenbank im Contao-Installtool aktualisieren)

### Geändert (Übersicht)
- Übersicht: Der Abschnitt „Ausnahmen und Feiertage“ erscheint nur, wenn im Zeitraum etwas eingetragen ist; ohne Einträge entfällt er ganz

### Geändert (Duplizieren)
- Ort und Zeitplan haben nur noch eine Duplizieren-Schaltfläche; sie kopiert immer alle Unterelemente (Ort: Zeitpläne, Zeitfenster, Ausnahmen, Schließungen; Zeitplan: Zeitfenster)

### Neu (Ausnahmen mit Wochentagen)
- Ausnahmen mit „Abweichende Zeiten“ können auf Wochentage beschränkt werden (neues Feld „Wochentage“ mit Schnellauswahl). Ohne Auswahl gelten die Zeiten an allen Tagen des Zeitraums wie bisher; mit Auswahl sind die übrigen Tage des Zeitraums geschlossen
- Übersicht: Solche Ausnahmen werden je Wochentag aufgeführt, z. B. „Mo–Fr 10:00 bis 14:00 Uhr; Sa–So Geschlossen“
- Neue Spalte `weekdays` in `tl_oh_exception` (Datenbank im Contao-Installtool aktualisieren)

### Neu (Hinweise)
- Neues Feld „Allgemeine Hinweise“ beim Ort: gilt immer, z. B. „Letzter Einlass eine Stunde vor Schließung“. Eine Zeile je Hinweis
- Neues Feld „Hinweise zur Saison“ bei Saisonzeiten: erscheint nur, solange die Saison aktiv ist, z. B. „Witterungsabhängig“
- Ausgabe: Die Hinweise stehen in allen Layouts unter den Zeiten; in der Übersicht gehören Saison-Hinweise zum jeweiligen Saison-Block
- Neue Spalten `notice` in `tl_oh_location` und `tl_oh_schedule` (Datenbank im Contao-Installtool aktualisieren)

### Neu (Duplizieren)
- Backend: Orte, Zeitpläne, Zeitfenster, Ausnahmen und Schließungen lassen sich duplizieren. Bei Orten und Zeitplänen gibt es zusätzlich „mit Unterelementen duplizieren“ (Ort inkl. Zeitpläne, Zeitfenster, Ausnahmen, Schließungen). Kopierte Orte erhalten den Zusatz „(Kopie)“
- Übersicht: Der Standard-Block zeigt die Bezeichnung des Standardplans aus dem Backend (z. B. „Regulär“); ohne Titel bleibt „Standard“
- Übersicht: Der aktuell gültige Zeitraum (Saison oder Standard) steht jetzt oben, danach Standard und die weiteren Saisons

### Geändert (Backend und Ausgabe)
- Backend: Je nach „Darstellung“ erscheinen nur die passenden Felder: „Kompakt“ nur die Orte, „Voll“ zusätzlich Anzahl Tage und Wochenübersicht, „Übersicht“ zusätzlich den Vorschau-Zeitraum
- Übersicht: Überschriften der Blöcke sind keine `h3` mehr, sondern `span`, damit die Überschriftenhierarchie der Seite nicht gestört wird

- Dokumentation: Anwendung in sechs Schritten mit Screenshots

### Geändert
- Ort(e): Es gibt nur noch die Checkbox-Auswahl „Orte“. Beide Layouts („Voll“, „Kompakt“) geben einen oder mehrere Orte aus; die frühere „Ortsliste“ entfällt (entspricht „Kompakt“ mit mehreren Orten)
- Bestehende Elemente mit einem Einzel-Ort werden beim Öffnen im Backend übernommen und funktionieren bis dahin unverändert

### Neu
- Layout „Übersicht“: fasst alle Zeiten auf einen Blick zusammen: Standard (Wochentage mit gleichen Zeiten gebündelt, z. B. „Mo–Fr“), Saisonzeiten (aktuelle Saison markiert) sowie Ausnahmen und Feiertage der nächsten Monate. Der Vorschau-Zeitraum (1 bis 24 Monate) ist einstellbar. Neue Spalte `opentimes_months` in `tl_content` und `tl_module` (Datenbank im Contao-Installtool aktualisieren). Saisons und Ausnahmen zeigen ihre Bezeichnung
- Feiertage je Bundesland (Auswahl beim Ort)
- Vorschau im Backend beim Ort, mit Hinweisen auf Unstimmigkeiten
- Schnellauswahl der Wochentage („Mo–Fr“, „Wochenende“, „Alle Tage“)
- Frontend-Modul „Öffnungszeiten“ neben dem Content-Element
- Layouts „Voll“, „Kompakt“ und „Ortsliste“; Anzahl der Tage der Wochenübersicht einstellbar
- Englische Sprachdateien
- Cache bis zur nächsten Statusänderung (60 s bis 5 min) und Cache-Tags
- Tests mit Datenbank (SQLite), PHPStan und Release-Workflow in GitHub Actions

### Neu
- Frontend-Modul „Schließungs-Hinweis“ fürs Seiten-Layout: zeigt einen Hinweis, solange eine Schließung läuft (mit Text und voraussichtlichem Ende), sonst bleibt es leer. Nur Schließungen mit dem Haken „Als Alert ausspielen“ erscheinen dort (neue Spalte `alert` in `tl_oh_closure`). Schaltet sich zu Beginn und Ende einer Schließung automatisch ein und aus

### Geändert
- Die Ausgabe wird über den Dienst `HoursRenderer` befüllt, Content-Element und Modul teilen sich die Templates
- Datenbank: neue Spalten `holiday_region` (tl_oh_location), `opentimes_layout`, `opentimes_locations`,
  `opentimes_days` (tl_content, tl_module) – Datenbank im Contao-Install-Tool aktualisieren

## 0.1.2
- Enddatum vor dem Beginn wird verhindert und beim Auslesen toleriert

## 0.1.1
- Zweites Zeitfenster bei Standard- und Saisonzeiten
- Wochenübersicht als Beschreibungsliste, Statusfarben, Texte über den Controller
- Uhrzeiten als HH:MM, Altdaten werden umgerechnet; neues Icon für Ausnahmen

## 0.1.0
- Erste Version: Orte, Standard- und Saisonzeiten, Ausnahmen, Schließungen, schema.org-Daten
