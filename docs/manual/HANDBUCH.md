# Filzmann Aggregierte Berichte

Filzmann Berichte bündelt aggregierte Auswertungen über die FLZ-Fach-Apps — ohne
Individualbezug und ohne eigene Datenhaltung.

## Für Anwenderinnen und Anwender

### Berichtsübersicht (Hauptansicht)

Die Hauptansicht listet die verfügbaren aggregierten Berichte. Alle Daten werden
read-only über öffentliche V1-Verträge der Quell-Apps geladen; ohne aktiven Provider
erscheinen die betroffenen Berichte leer mit entsprechendem Provider-Status — ein
gültiger Standalone-Zustand, kein Fehler.

![Hauptansicht mit synthetischen Demo-Daten](screenshots/hauptansicht.png)

### Bedienung

Über Filter wählen Sie Zeitraum und Aggregationsebene. Die Anzeige enthält einen
klaren Fehlinterpretationsschutz: aggregierte Auswertungen dienen nicht der
Leistungsbewertung von Einzelpersonen.

![Bedienung mit synthetischen Demo-Daten](screenshots/bedienung.png)

## Für Administratorinnen und Administratoren

### Einrichtung

Die App legt keine Datenbankstruktur an; aktivieren Sie sie in der App-Verwaltung.
Der Admin-Bereich zeigt den Demo-Content-Schalter und die Provider-Status der
angeschlossenen Apps.

![Admin-Bereich mit synthetischen Demo-Daten](screenshots/admin.png)

### Demo-Content

`occ flz_berichte:demo:seed` / `occ flz_berichte:demo:cleanup` legen synthetische
Demo-Daten an bzw. räumen auf; zentral (de-)aktivierbar über `flz_organization`.

### Querverträge zu anderen Apps

Die App konsumiert ausschließlich öffentliche V1-Verträge (z. B. `PlannedShiftQueryEvent`
aus flzplaner, `CapacityQueryEvent` aus flz_kapazitaet) und liest den
Datenschutz-Status über `flz_data_protection`. Deshalb ist es ratsam, die
Berichte-App zusammen mit den Quell-Apps zu betreiben — fehlt ein Provider, bleibt
dessen Anteil kontrolliert leer.

## Anhang für Entwicklerinnen und Entwickler: offene Verträge (V1)

- `ProductFamilyCapability` (Version 1.0), Produktfamilie `flz`.
- Consumer öffentlicher V1-Events anderer Apps; fail-closed-Regel: fehlender
  Provider → leeres Teilergebnis mit `providerStatus`, nie Fallback-Daten, nie
  Rechte.
- Demo-Content-Vertrag DC-01: `flz_berichte:demo:seed` / `flz_berichte:demo:cleanup`.

Alle Screenshots in diesem Handbuch zeigen ausschließlich synthetische Demo-Daten.
