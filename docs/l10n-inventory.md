# L10N-Inventar – Aggregierte Berichte (flz_berichte)

Stand: Pilot. Quellsprache ist Deutsch (Suite-Konvention ZM-06); sichtbare
Texte sind mit `t()`/`IL10N::t()` unter der App-ID `flz_berichte` markiert; die
Kataloge `l10n/en.json`/`en.js` und `l10n/en_GB.json`/`en_GB.js` liefern
Englisch. Ohne Katalogeintrag greift der deutsche Quelltext als Fallback; die
Locale kommt aus Nextcloud (`document.documentElement.dataset.locale`,
serverseitig `config.php locale`), fachlicher Fallback `de-DE`.

## Unveränderte Maschinenverträge

- App-ID, Routen, DOM-IDs (`flz-berichte-*`), CSS-Klassen und `data-*`-Attribute
  bleiben sprachunabhängig.
- `ZM-05` und `ROADMAP.md` sind technische Referenzen und werden nicht übersetzt.

## Serverseitig sichtbare Texte

| Bereich | Datei | Quelltexte |
| --- | --- | --- |
| Einstiegsseite | `templates/index.php` | `Aggregierte Berichte`, `Pilot – noch keine fachlichen Funktionen.`, `Pilot (ZM-05)`, Pilot-Absatz |
| Navigation | `lib/Listener/StandaloneNavigationListener.php` | `Aggregierte Berichte` |
| App-Metadaten | `appinfo/info.xml` | `name`, `summary`, `description` |

## Clientseitig sichtbare Texte

| Bereich | Datei | Quelltexte |
| --- | --- | --- |
| Statusmeldung | `js/app.js` via `js/shared/l10n.js` (`window.FlzBerichte.l10n.t`) | `Pilot ZM-05 – Aggregierte Berichte: Seite betriebsbereit, fachliche Funktionen folgen.` |

`tests/Ui/L10nCatalogContractTest.php` erzwingt, dass jeder Quelltext in
jedem Katalog vorhanden ist; `tests/Ui/TemplateLocalizationContractTest.php`
erzwingt die `t()`-Markierung im Template. Neue sichtbare Texte landen nur
markiert in den Katalogen (Rohtext-Gate).
