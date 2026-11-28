# Roadmap

Pilot für ZM-05 (Aggregierte Berichte) aus dem systemweiten Zukunftsplan. **Datenschutzkonzept liegt vor** (`docs/datenschutzkonzept.md`, 28.11.2026, Freigabe Simon): k≥5 je Aggregationszelle, Jahresscheiben, keine Persistenz von Berichten, Export nur mit Wasserzeichen. Die fachlichen Entscheidungen zur Umsetzung stehen noch aus:

- Empfänger, Granularität, Export, Aufbewahrung und Reidentifikationsrisiko aggregierter Berichte
- Produktgrenze, Owner, Daten, Rechte, Datenschutz, Runtimegrenze und Releaseweg sind vor fachlicher Umsetzung zu entscheiden.
- Aufnahme in den FLZ-Suite-Bereich von orgsuite (`SuiteTargetCatalog`) ist eine gesondert zu beauftragende Cross-App-Änderung.
- L10N (ZM-06): manuelle Browserabnahme der Einstiegsseite in beiden Locales (de, en); jeder neue sichtbare Text landet vorab markiert in `l10n/en.*`/`l10n/en_GB.*` (Rohtext-Gate, siehe `docs/l10n-inventory.md`).
