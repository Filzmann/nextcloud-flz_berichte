<?php

declare(strict_types=1);

namespace OCA\FlzBerichte\Service;

use OCP\IGroupManager;
use OCP\IL10N;
use OCP\IUser;

/** Nur Berechtigungen und statische UI-Texte für die OrgSuite-Vorschau. */
final class SuiteViewProvider
{
    public function __construct(
        private IGroupManager $groups,
        private IL10N $l10n,
    )
    {
    }

    /** @return array{visible:bool,sections:list<array{label:string,controls:list<string>}>,complete:bool} */
    public function __invoke(IUser $target, bool $includeControls): array
    {
        $sections = [];
        $admin = $this->groups->isAdmin($target->getUID());
        if ($includeControls)
        {
            $sections[] = ['label' => $this->l10n->t('Pilot (ZM-05)'), 'controls' => []];
            if ($admin)
            {
                $sections[] = ['label' => $this->l10n->t('Demo-Pack'), 'controls' => []];
            }
        }
        return ['visible' => true, 'sections' => $sections, 'complete' => !$admin];
    }
}
