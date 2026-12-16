<?php
script('flz_berichte','shared/l10n');
script('flz_berichte','app');
style('flz_berichte','app');
?>
<main id="flz-berichte-app" aria-labelledby="flz-berichte-title">
  <div class="orgsuite-host" data-orgsuite data-suite="flz" data-current-app="flz_berichte"></div>
  <header>
    <h1 id="flz-berichte-title"><?php p($l->t('Aggregierte Berichte')); ?></h1>
    <p id="flz-berichte-status" role="status"><?php p($l->t('Pilot – noch keine fachlichen Funktionen.')); ?></p>
  </header>
  <section aria-labelledby="flz-berichte-pilot-title">
    <h2 id="flz-berichte-pilot-title"><?php p($l->t('Pilot (ZM-05)')); ?></h2>
    <p><?php p($l->t('Diese App ist ein Pilot für die Vormerkung ZM-05 im systemweiten Zukunftsplan. Fachliche Funktionen werden erst nach den offenen Entscheidungen in ROADMAP.md umgesetzt.')); ?></p>
  </section>
</main>
