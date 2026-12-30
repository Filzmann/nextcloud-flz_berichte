<?php

declare(strict_types=1);

namespace OCA\FlzBerichte\Service;

use OCA\FlzBerichte\AppInfo\Application;
use OCA\FlzBerichte\Vendor\Filzmann\Shared\DemoContent\DemoContentPackInterface;
use OCA\FlzBerichte\Vendor\Filzmann\Shared\Service\DemoAccountProvisioningService;
use OCP\IAppConfig;

/**
 * Zweck: Installiert die synthetische Demo-Empfängergruppe BR-Mitglieder
 * mit fünf Demokonten (flz-demo-berichte-1 … -5) und räumt sie vollständig wieder auf.
 *
 * Fachlicher Vertrag (ZM-05): Aggregierte Berichte werden pro Aufruf neu berechnet und
 * nie persistiert; der Export erfolgt ausschließlich als PDF/CSV im Browser. Dieses
 * Pack legt deshalb bewusst KEINE persistierten Berichtsdaten an und löst weder Exporte
 * noch E-Mail-Versand aus. Die Demo-Gruppe erfüllt die k>=5-Mindestschwelle und kann als
 * synthetische berichtspflichtige Empfängergruppe dienen.
 *
 * Demo-Content-Vertrag V1 (DC-01): install()/cleanup() wirken ausschließlich auf die über
 * die gemeinsame Suite-Demokonto-Registry registrierten Demokonten; setActive() setzt nur
 * den app-eigenen AppConfig-Status. Fremde Konten und Gruppen werden weder hier noch im
 * Provisioning-Service angefasst; beide Methoden sind idempotent.
 */
final class BerichteDemoPackService implements DemoContentPackInterface {
    public const PACK_ID = 'flz_berichte-demo';
    // Reale Rollengruppe: BR-Mitglieder (statt Demo-Gruppe), damit sie produktiv weiterverwendet wird.
    public const DEMO_GROUP = 'BR-Mitglieder';
    /** k>=5-Mindestschwelle (ZM-05) für berichtspflichtige Empfängergruppen. */
    private const MEMBER_COUNT = 5;
    private const ACTIVE_KEY = 'demo_content_active';

    public function __construct(
        private DemoAccountProvisioningService $accounts,
        private IAppConfig $config,
    ) {}

    public function packId(): string {
        return self::PACK_ID;
    }

    /**
     * @return array{accounts:array<string,mixed>,group:string,members:int}
     */
    public function install(): array {
        $fixtures = [];
        for ($i = 1; $i <= self::MEMBER_COUNT; $i++) {
            $fixtures[] = [
                'uid' => 'flz-demo-berichte-' . $i,
                'displayName' => "Demo Berichtskonto {$i} (Empfängergruppe)",
                'groups' => [self::DEMO_GROUP],
            ];
        }
        $accounts = $this->accounts->provision(self::PACK_ID, $fixtures);
        $this->setActive(true);
        return ['accounts' => $accounts, 'group' => self::DEMO_GROUP, 'members' => self::MEMBER_COUNT];
    }

    /**
     * Ruft das Cleanup der registrierten Demokonten/Demo-Gruppen des Packs auf.
     * Idempotent; Fremddaten werden weder hier noch im Provisioning-Service angefasst.
     *
     * @return array{group:string,deletedUsers:int,deletedGroups:int,keptGroups:list<string>}
     */
    public function cleanup(): array {
        $accounts = $this->accounts->cleanup(self::PACK_ID);
        $this->setActive(false);
        return ['group' => self::DEMO_GROUP] + $accounts;
    }

    public function isActive(): bool {
        return $this->config->getValueBool(Application::APP_ID, self::ACTIVE_KEY, false);
    }

    public function setActive(bool $active): void {
        $this->config->setValueBool(Application::APP_ID, self::ACTIVE_KEY, $active);
    }
}
