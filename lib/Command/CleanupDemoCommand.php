<?php

declare(strict_types=1);

namespace OCA\FlzBerichte\Command;

use OCA\FlzBerichte\Service\BerichteDemoPackService;
use OCP\IL10N;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/** Zweck: Räumt das Demo-Pack der aggregierten Berichte (Demo-Empfängergruppe und Demokonten) vollständig wieder auf. */
final class CleanupDemoCommand extends Command {
    public function __construct(private BerichteDemoPackService $demoPack, private ?IL10N $l10n = null) { parent::__construct(); }

    /** Lokalisierung fachlicher Texte; im Test ohne IL10N identity. */
    private function t(string $text): string
    {
        return $this->l10n?->t($text) ?? $text;
    }

    protected function configure(): void { $this->setName('flz_berichte:demo:cleanup')->setDescription($this->t('Entfernt die synthetische Demo-Empfängergruppe flz-demo-berichte-empfaenger samt Demokonten vollständig wieder.')); }

    protected function execute(InputInterface $input, OutputInterface $output): int {
        $result = $this->demoPack->cleanup();
        $output->writeln('<info>' . $result['group'] . ' ' . $this->t('wurde als Demo-Empfängergruppe entfernt.') . '</info>');
        $output->writeln((string)$result['deletedUsers'] . ' ' . $this->t('Demokonten und') . ' ' . (string)$result['deletedGroups'] . ' ' . $this->t('Demogruppen entfernt.'));
        return self::SUCCESS;
    }
}
