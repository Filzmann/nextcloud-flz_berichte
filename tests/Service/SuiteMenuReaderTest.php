<?php

declare(strict_types=1);

namespace OC {
    class CapabilitiesManager {
        public function registerCapability(callable $callable): void {}
        public function getCapabilities(bool $public = false, bool $initialState = false): array { return []; }
    }
}

namespace {
    use OCA\FlzBerichte\Vendor\Filzmann\Shared\SuiteNavigation\SuiteMenuReader;
    use OC\CapabilitiesManager;

    // Normalisierung des oeffentlichen SuiteMenuCapability-Vertrags ueber den
    // Vendor-SuiteMenuReader (flz_shared 0.5.0, SuiteNavigation):
    // (['orgsuite' => ['menu_enabled' => bool, 'menu_apps' => ['flz' => list<string>, ...]]]).

    $makeReader = static function (?array $capabilities, bool $throws = false): SuiteMenuReader {
        return new SuiteMenuReader(new class($capabilities, $throws) extends CapabilitiesManager {
            public function __construct(private ?array $capabilities, private bool $throws) {}
            public function registerCapability(callable $callable): void {}
            public function getCapabilities(bool $public = false, bool $initialState = false): array {
                if ($this->throws) {
                    throw new RuntimeException('capabilities broken');
                }
                return $this->capabilities ?? [];
            }
        });
    };

    $full = $makeReader([
        'orgsuite' => [
            'menu_enabled' => false,
            'menu_apps' => ['flz' => ['flzcalendar', 'flz_berichte'], 'br' => ['brtop']],
        ],
    ])->read('flz');
    if ($full !== ['menu_enabled' => false, 'menu_apps' => ['flzcalendar', 'flz_berichte']]) {
        throw new RuntimeException('Vollstaendige Capability wird nicht korrekt normalisiert.');
    }

    $missingMenuApps = $makeReader([
        'orgsuite' => ['menu_enabled' => true],
    ])->read('flz');
    if ($missingMenuApps !== ['menu_enabled' => true, 'menu_apps' => null]) {
        throw new RuntimeException('Fehlendes menu_apps muss als null gemeldet werden (alte OrgSuite).');
    }

    $nonStringEntries = $makeReader([
        'orgsuite' => [
            'menu_enabled' => true,
            'menu_apps' => ['flz' => ['flzcalendar', 42, null, 'flz_berichte']],
        ],
    ])->read('flz');
    if ($nonStringEntries !== ['menu_enabled' => true, 'menu_apps' => ['flzcalendar', 'flz_berichte']]) {
        throw new RuntimeException('menu_apps.flz muss auf String-IDs gefiltert werden.');
    }

    // menu_apps.flz vorhanden, aber kein Array: wie "menu_apps fehlt" behandeln
    $garbageMenuApps = $makeReader([
        'orgsuite' => ['menu_enabled' => true, 'menu_apps' => ['flz' => 'flzcalendar']],
    ])->read('flz');
    if ($garbageMenuApps !== ['menu_enabled' => true, 'menu_apps' => null]) {
        throw new RuntimeException('Nicht-Array menu_apps.flz muss wie fehlendes menu_apps behandelt werden.');
    }

    // andere Suite (br) wird unabhaengig von flz gelesen
    $otherSuite = $makeReader([
        'orgsuite' => [
            'menu_enabled' => true,
            'menu_apps' => ['flz' => ['flzcalendar'], 'br' => ['brtop']],
        ],
    ])->read('br');
    if ($otherSuite !== ['menu_enabled' => true, 'menu_apps' => ['brtop']]) {
        throw new RuntimeException('menu_apps der Suite br muss unabhaengig von flz gelesen werden.');
    }

    // Capability-Zugriff wirft: gueltiger Standalone-Zustand (null)
    if ($makeReader(null, throws: true)->read('flz') !== null) {
        throw new RuntimeException('Fehlerhafte Capability-Quelle muss null liefern.');
    }

    $badCases = [
        'leeres Array' => [],
        'orgsuite fehlt' => ['files' => ['sharing' => []]],
        'menu_enabled kein bool' => ['orgsuite' => ['menu_enabled' => '0', 'menu_apps' => ['flz' => []]]],
        'menu_enabled fehlt' => ['orgsuite' => ['menu_apps' => ['flz' => []]]],
        'orgsuite kein Array' => ['orgsuite' => 'x'],
    ];
    foreach ($badCases as $label => $input) {
        if ($makeReader($input)->read('flz') !== null) {
            throw new RuntimeException('Ungueltige Capability-Struktur darf nicht als gueltig normalisiert werden: ' . $label);
        }
    }

    echo "SuiteMenuReaderTest: OK\n";
}
