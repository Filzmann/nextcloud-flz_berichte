<?php
script('flz_berichte','shared/l10n');
script('flz_berichte','shared/app-shell');
script('flz_berichte','shared/components');
script('flz_berichte','shared/api-client');
script('flz_berichte','app');
style('flz_berichte','app');
?>
<main id="flz-berichte-app" class="flz-app-shell" aria-labelledby="flz-berichte-title">
<?php require __DIR__ . '/partials/frontend/header.php'; ?>
<?php require __DIR__ . '/partials/frontend/panel-pilot.php'; ?>
<?php if (!empty($_['isAdmin'])): ?>
<?php require __DIR__ . '/partials/frontend/panel-demo.php'; ?>
<?php endif; ?>
</main>
