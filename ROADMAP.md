# Roadmap

Pilot für ZM-05 (Aggregierte Berichte) aus dem systemweiten Zukunftsplan. **Datenschutzkonzept liegt vor** (`docs/datenschutzkonzept.md`, 28.11.2026, Freigabe Simon): k≥5 je Aggregationszelle, Jahresscheiben, keine Persistenz von Berichten, Export nur mit Wasserzeichen. Die fachlichen Entscheidungen zur Umsetzung stehen noch aus:

- Empfänger, Granularität, Export, Aufbewahrung und Reidentifikationsrisiko aggregierter Berichte
- Produktgrenze, Owner, Daten, Rechte, Datenschutz, Runtimegrenze und Releaseweg sind vor fachlicher Umsetzung zu entscheiden.
- Aufnahme in den FLZ-Suite-Bereich von orgsuite (`SuiteTargetCatalog`) ist eine gesondert zu beauftragende Cross-App-Änderung.
- L10N (ZM-06): manuelle Browserabnahme der Einstiegsseite in beiden Locales (de, en); jeder neue sichtbare Text landet vorab markiert in `l10n/en.*`/`l10n/en_GB.*` (Rohtext-Gate, siehe `docs/l10n-inventory.md`).

## Marktanalyse 2026-12-06 (Quelle: Parent docs/market-analysis/, siehe roadmap-empfehlungen.md, produkte/flz_berichte.md, review-2026-12-06.md)

### MKT-BER-01 – Zurückgestellt bis ZM-05; Datenschutzkonzept als Design-Vorgabe

- Aufgabe: Zurückgestellt bis ZM-05-Umsetzung; das verbindliche Datenschutzkonzept (k≥5 je Aggregationszelle, Wasserzeichen-Export, keine Persistenz) als Design-Vorgabe für künftige Auswertungen im Portfolio übernehmen.
- Begründung: Der Pilot wartet auf die ZM-05-Entscheidungen; k≥5 je Aggregationszelle ist verbreiteter Anker in HR-Dashboards (Parent `docs/market-analysis/roadmap-empfehlungen.md`, `docs/market-analysis/produkte/flz_berichte.md`, `docs/market-analysis/produkte/flz_data_protection.md`).
- Status: zurückgestellt
