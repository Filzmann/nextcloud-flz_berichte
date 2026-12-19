<?php
/** @var bool $demoActive */
$demoActive = (bool)($demoActive ?? false);
?>
<section class="flz-berichte-demo-panel" aria-labelledby="flz-berichte-demo-heading">
  <h2 id="flz-berichte-demo-heading"><?php p($l->t('Demo-Pack')); ?></h2>
  <p><?php p($l->t('Das Demo-Pack legt die synthetische Empfängergruppe „flz-demo-berichte-empfaenger“ mit fünf Demokonten (k ≥ 5) an. Berichte werden weiterhin pro Aufruf berechnet; es werden keine Exporte oder E-Mails ausgelöst.')); ?></p>
  <p id="flz-berichte-demo-status" role="status" aria-live="polite"><?php p($demoActive ? $l->t('Demo-Pack ist aktiv.') : $l->t('Demo-Pack ist nicht aktiv.')); ?></p>
  <p id="flz-berichte-demo-notice" role="status" aria-live="polite" hidden></p>
  <p>
    <label for="flz-berichte-demo-confirm"><input id="flz-berichte-demo-confirm" type="checkbox"> <?php p($l->t('Ich bestätige die Installation synthetischer Demodaten.')); ?></label>
    <button id="flz-berichte-demo-install" type="button" class="primary" disabled><?php p($l->t('Demo-Pack installieren')); ?></button>
  </p>
  <p>
    <label for="flz-berichte-demo-cleanup-confirm"><input id="flz-berichte-demo-cleanup-confirm" type="checkbox"> <?php p($l->t('Ich bestätige die Entfernung der synthetischen Demodaten.')); ?></label>
    <button id="flz-berichte-demo-cleanup" type="button" disabled><?php p($l->t('Demo-Pack entfernen')); ?></button>
  </p>
</section>
