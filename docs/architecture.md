# Architektur – Aggregierte Berichte (flz_berichte)

## Stand

Pilot für die Vormerkung ZM-05 im systemweiten Zukunftsplan. Die App besitzt keine fachliche Logik, keine Datenbank und keine Schreibendpunkte; die einzige Route ist die lesende Einstiegsseite `GET /`.

## Runtime- und Navigationsvertrag

- Kategorie A ohne gemeinsame Laufzeitabhängigkeit (ADR 0001): kein LocalBase, keine Abhängigkeit zu flz_organization. Der `StandaloneNavigationListener` (LoadAdditionalEntriesEvent, Order 88) ist eine dünne Subklasse des zentralen SuiteNavigation-Moduls aus flz_shared 0.5.0 (app-lokales Vendor-Bundle `vendor/flz-shared`, Autoloader in `Application::__construct` und `tests/bootstrap.php`): Das Vendor-Modul implementiert die orgsuite-SuiteMenuCapability-Consumer-Regel (eigener Eintrag, wenn OrgSuite nicht aktiv ist ODER `menu_enabled === false` ODER die eigene App-ID in `menu_apps` der Suite `flz` fehlt — Fallback gegen stilles Verschwinden, verbindlicher SuiteMenu-Vertrag 2026-12-01); app-lokal bleiben nur App-ID, Suite und der exakte Navigationseintrag „Aggregierte Berichte“ (Order 88, Route `flz_berichte.page.index`). Der Capability-Vertrag wird ausschließlich über die öffentliche `OCP\Capabilities\ICapabilitiesManager`-API (Vendor `SuiteMenuReader`) gelesen, nicht über `Server::get('\OC\CapabilitiesManager')`. Keine statische `<navigations>`-Deklaration in `info.xml`. Navigation erteilt keine Rechte.
- Controller bleiben dünn: `PageController::index` liefert ausschließlich ein `TemplateResponse`.
- Assets: `css/app.css`, `js/app.js`, `img/app.svg`; Standard-Layout wie alle FLZ-Apps mit `orgsuite-host`-Quermenü im Template und deckendem App-Hintergrund (`background: var(--color-main-background)`, volle Breite).
- Lokalisierung (JS): Der l10n-Adapter kommt als Kategorie-A-Modul aus dem flz_shared-Browser-Bundle (`js/shared/l10n.js`, Lock `js/shared/flz-shared.lock.json`, `window.OCA.FlzBerichte.Shared.l10n`); das App-Global `window.FlzBerichte.l10n` bleibt bewahrt, `js/app.js` konsumiert es unverändert. Die app-lokale Kopie `js/l10n.js` entfällt.

## Daten und Datenschutz

- Für die OrgSuite-Vorschau prüft die App die native Adminrolle des ausgewählten Kontos. Der app-lokale Katalog in `resources/privacy-processing.json` dokumentiert `report_view_visibility`. Der optionale `ProcessingMetadataProvider` liefert die Metadaten über das öffentliche Registrierungsereignis des Datenschutz-Centers.
- Die Vorschau erzeugt keine eigenen gespeicherten Personenwerte oder fachlichen Berechtigungen. Die native Administration entscheidet über die Sichtbarkeit des Demo-Bereichs. `PersonalDataProvider` und `PermissionProvider` sind für den aktuellen Umfang nicht anwendbar. Bei neuen Datenklassen oder Berechtigungen ist diese Entscheidung neu zu prüfen.
- Es gibt keine SQL-, Reflection-, Datei-, AppConfig- oder Migrator-Fallbacks für fehlende Provider.

## Cross-App-Grenzen

- Keine direkten Zugriffe auf Tabellen, Controller, interne Klassen, Assets oder Dateipfade anderer Apps. Optionale Integrationen erfolgen ausschließlich über kleine öffentliche, versionierte Event-Verträge; ein fehlender Provider ist ein gültiger Standalone-Zustand und erteilt keine Rechte.
