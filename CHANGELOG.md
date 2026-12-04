# Changelog

## Unreleased

- Migration auf das zentrale SuiteNavigation-Modul aus flz_shared 0.5.0: `lib/Listener/StandaloneNavigationListener.php` ist nur noch eine dünne Subklasse des Vendor-Listeners (app-lokal nur App-ID `flz_berichte`, Suite `flz` und der unveränderte Navigationseintrag „Aggregierte Berichte“, Order 88, Route `flz_berichte.page.index`); neues app-lokales Vendor-Bundle `vendor/flz-shared` (Lock 0.5.0, `.gitignore`-Negation, Bundle-Autoloader in `Application::__construct` und `tests/bootstrap.php`); der orgsuite-SuiteMenuCapability-Vertrag wird ausschließlich über die öffentliche `ICapabilitiesManager`-API (Vendor `SuiteMenuReader`) gelesen — die private `Server::get('\OC\CapabilitiesManager')`-Abfrage entfällt. Apps ohne `menu_apps`-Eintrag erhalten den Fallback gegen stilles Verschwinden (verbindlicher SuiteMenu-Vertrag 2026-12-01).
- Provider-Anwendbarkeit für den unveränderten Pilotumfang präzisiert: Auch der `ProcessingMetadataProvider` ist mangels fachlicher personenbezogener Verarbeitung derzeit nicht anwendbar; Neubewertung und Katalogpflege vor einer Scopeerweiterung bleiben verbindlich.

- Initialer Pilot `flz_berichte` (ZM-05): App-Scaffold mit Einstiegsseite, Standalone-Navigation, Fast-Tests und CI; keine fachlichen Funktionen, keine Datenbank.
- L10N-Migration (ZM-06, erstes App-Repo nach `flzcalendar`-Vorbild): deutsche Quelltexte mit `t()`/`IL10N::t()` markiert, Kataloge `l10n/en.*` + `l10n/en_GB.*`, JS-Adapter `js/l10n.js`, Inventar `docs/l10n-inventory.md`; Vertragstests erzwingen Katalogvollständigkeit und Template-Markierung.
