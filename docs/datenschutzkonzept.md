# Datenschutzkonzept – Aggregierte Berichte (flz_berichte, ZM-05)

**Stand: 28. November 2026 — Konzept (Freigabe Simon zur Konzepterstellung).**
Keine fachliche Umsetzung; die App bleibt Pilot ohne Datenbank, Schreibendpunkte
und persistierte personenbezogene Daten. Dieses Dokument beantwortet die offenen
Punkte aus dem systemweiten Zukunftsplan (ZM-05) als Entscheidungsgrundlage. Punkte,
die fachlich/rechtlich noch nicht entschieden sind, bleiben `PRIVACY-DECISION-REQUIRED`
und aktivieren keine technische Maßnahme.

## 1. Zweck und Datenarten

Aggregierte Berichte sollen Führungskräften und Gremien Auswertungen über
Personaldaten liefern, ohne dass Einzelpersonen erkennbar sind.

- Verarbeitete Datenarten (geplant): Kennzahlen aus den Fachapps (z. B. Urlaubs-,
  Schicht-, Stunden- und Bewerbungsstatistiken), aggregiert auf Organisationseinheiten
  (Rolle, Bereich, Team) und Zeiträume (Monat, Quartal, Jahr).
- Ausgeschlossen: Namen, Kontaktdaten, Gesundheitsdaten, einzelne Buchungs- oder
  Akteninhalte. Freitextfelder werden nicht ausgewertet.
- Datenquellen: ausschließlich öffentliche V1-Event-/Snapshot-Verträge der
  Provider-Apps (z. B. `flz_organization` und Fachapps); niemals direkter
  Tabellen-, Datei- oder AppConfig-Zugriff auf fremde Apps.

## 2. Empfänger und Granularität (Reidentifikationsrisiko)

- Empfänger (geplant): Nextcloud-Gruppen mit fachlicher Berichtspflicht (z. B.
  Geschäftsführung, Personalreferat, Betriebsrat), serverseitig über eigene
  App-Berechtigungen geprüft; native Nextcloud-Admin-Rechte erteilen keinen
  fachlichen Zugriff (Deny by default, ADR 0004 bleibt unberührt).
- Granularität: Mindestschwelle **k ≥ 5** pro Aggregationszelle; Zellen unter der
  Schwelle werden in die nächsthöhere Einheit hochaggregiert oder unterdrückt.
- Zeitbezug: maximal Jahresscheiben in Berichten; keine tagesgenauen Personenbezüge.
- Reidentifikationsrisiko: Das Restrisiko durch Differenzbildung (Bericht minus
  Vorperiode) wird durch die k-Schwelle und Jahresscheiben begrenzt. Kleinere
  Organisationseinheiten (z. B. einzelne Teams) dürfen in Berichten nicht
  ausweisbar sein. Ob k ≥ 5 ausreicht, ist `PRIVACY-DECISION-REQUIRED` (fachliche
  Risikoentscheidung, abhängig von Betriebsgröße und Datenkategorien).

## 3. Rechtsgrundlagen

- Geplant: Art. 6 Abs. 1 lit. f DSGVO (berechtigtes Interesse an
  Personalsteuerung) bzw. § 26 Abs. 1 BDSG (betriebliche Erforderlichkeit), je
  Berichtstyp; bei Gremienberichten ggf. Mitbestimmungsbezug. **Entscheidungsbedarf
  pro Berichtstyp bleibt `PRIVACY-DECISION-REQUIRED`**, bis der Processing-Katalog
  der App geführt wird (spätestens vor fachlicher Fertigstellung).

## 4. Export und Aufbewahrung

- Export: nur als menschenlesbares PDF/CSV im Browser des berechtigten Nutzers;
  kein Massenexport, keine E-Mail-Versandfeature, keine externen Empfänger.
  Wasserzeichen mit Ersteller-UID und Erstellungszeitpunkt, damit Weitergaben
  rückverfolgbar bleiben.
- Aufbewahrung: Berichte werden nicht persistiert, sondern bei jedem Aufruf neu
  aggregiert (keine eigene Datenhaltung). Gecachte Aggregationsstände werden
  nach spätestens 24 Stunden verworfen. `PRIVACY-DECISION-REQUIRED`: betrieblicher
  Backupdurchgriff auf etwaige Caches.

## 5. Betroffenenrechte

- Art. 15 (Auskunft): Aggregierte Berichte enthalten keine personenbezogenen Daten
  mehr; eine Subject-Auskunft über die App bleibt daher leer. Die Auskunft über
  Quelldaten erfolgt in den Quell-Apps über deren PersonalDataProvider.
- Art. 16/17/18: Berichtigungen/Löschungen/Einschränkungen erfolgen im Quellsystem;
  die Berichte spiegeln sie beim nächsten Aufruf automatisch.
- Es gibt keine automatisierten Entscheidungen mit rechtlicher Wirkung (Art. 22).

## 6. technisch-organisatorische Maßnahmen

- Serverseitige Berechtigungsprüfung bei jedem Berichtabruf; UI-Sichtbarkeit ist
  keine Berechtigung.
- Pseudonyme Zwischenverarbeitung: Quell-UIDs werden vor der Aggregation gehasht;
  die k-Schwelle wird serverseitig erzwungen.
- Keine Logs mit Rohdaten; Audit-Log nur mit Berichtstyp, Empfängergruppe und
  Zeitraum.
- Tests: Negativtests für k-Schwellen-Unterdrückung, unterdrückte Differenzbildung
  und verweigerten Zugriff ohne Berechtigung.

## 7. Offene Entscheidungen vor Umsetzung

- k-Schwelle und Aggregations-/Zeitgranularität (fachliche Risikoentscheidung).
- Rechtsgrundlage je Berichtstyp.
- Produktgrenze, Owner und Releaseweg (siehe ROADMAP).
- Aufnahme in den FLZ-Suite-Bereich von orgsuite (gesonderter Cross-App-Auftrag).
