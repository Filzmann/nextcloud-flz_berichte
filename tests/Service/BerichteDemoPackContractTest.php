<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
$service = file_get_contents($root . '/lib/Service/BerichteDemoPackService.php');
$command = file_get_contents($root . '/lib/Command/SeedDemoCommand.php');
$cleanupCommand = file_get_contents($root . '/lib/Command/CleanupDemoCommand.php');
$controller = file_get_contents($root . '/lib/Controller/DemoAdminController.php');
$routes = file_get_contents($root . '/appinfo/routes.php');
$info = file_get_contents($root . '/appinfo/info.xml');
$application = file_get_contents($root . '/lib/AppInfo/Application.php');
$listener = file_get_contents($root . '/lib/Listener/DemoContentStateChangedListener.php');
$template = file_get_contents($root . '/templates/index.php');
$partial = @file_get_contents($root . '/templates/partials/frontend/panel-demo.php');
$appJs = file_get_contents($root . '/js/app.js');
if (in_array(false, [$service, $command, $cleanupCommand, $controller, $routes, $info, $application, $listener, $template, $partial, $appJs], true)) throw new RuntimeException('flz_berichte-Demo-Pack ist unvollständig.');
foreach (['DemoContentPackInterface', 'DemoAccountProvisioningService', '->provision(self::PACK_ID', "PACK_ID = 'flz_berichte-demo'", "'flz-demo-berichte-empfaenger'", 'flz-demo-berichte-'] as $contract) if (!str_contains($service, $contract)) throw new RuntimeException("Berichte-Demo-Vertrag fehlt: {$contract}");
foreach (['function packId(', 'function install(', 'function cleanup(', 'function isActive(', 'function setActive(', '->cleanup(self::PACK_ID)', 'demo_content_active'] as $contract) if (!str_contains($service, $contract)) throw new RuntimeException("DemoContentPackInterface-Vertrag fehlt: {$contract}");
foreach (['BerichteDemoPackService', '->install()', 'flz_berichte:demo:seed'] as $contract) if (!str_contains($command, $contract)) throw new RuntimeException("Demo-Seed-Command delegiert nicht: {$contract}");
foreach (['BerichteDemoPackService', '->cleanup()', 'flz_berichte:demo:cleanup'] as $contract) if (!str_contains($cleanupCommand, $contract)) throw new RuntimeException("Demo-Cleanup-Command delegiert nicht: {$contract}");
foreach (['/api/admin/demo-pack/install', '/api/admin/demo-pack/cleanup', "'verb'=>'POST'", 'demo_admin#install', 'demo_admin#cleanup'] as $contract) if (!str_contains($routes, $contract)) throw new RuntimeException("Demo-Route fehlt: {$contract}");
foreach (['DemoContentStateChangedEvent', 'DemoContentStateChangedListener'] as $contract) if (!str_contains($application, $contract)) throw new RuntimeException("DemoContentStateChangedEvent-Listener-Registrierung fehlt: {$contract}");
foreach (['DemoContentStateChangedEvent', 'setActive(', 'isActive()'] as $contract) if (!str_contains($listener, $contract)) throw new RuntimeException("Demo-Event-Listener fehlt: {$contract}");
foreach (['<command>OCA\FlzBerichte\Command\SeedDemoCommand</command>', '<command>OCA\FlzBerichte\Command\CleanupDemoCommand</command>'] as $contract) if (!str_contains($info, $contract)) throw new RuntimeException("Command-Registrierung in info.xml fehlt: {$contract}");
foreach (['private function isAdmin()', '$this->groups->isAdmin(', 'Http::STATUS_FORBIDDEN', 'function install(', 'function cleanup(', '$confirmed !== true', 'Http::STATUS_BAD_REQUEST'] as $contract) if (!str_contains($controller, $contract)) throw new RuntimeException("Adminschutz fehlt: {$contract}");
if (str_contains($controller, 'NoCSRFRequired')) throw new RuntimeException('Demo-Aktionen umgehen CSRF.');
foreach (['id="flz-berichte-demo-status"', 'id="flz-berichte-demo-install"', 'id="flz-berichte-demo-cleanup"', 'id="flz-berichte-demo-confirm"', 'id="flz-berichte-demo-cleanup-confirm"', 'aria-live="polite"', 'role="status"'] as $contract) if (!str_contains($partial, $contract)) throw new RuntimeException("Demo-Adminoberfläche fehlt: {$contract}");
if (!str_contains($template, 'partials/frontend/panel-demo.php')) throw new RuntimeException('Template bindet das Demo-Partial nicht ein.');
foreach (['flz-berichte-demo-install', 'flz-berichte-demo-cleanup', '/api/admin/demo-pack/install', '/api/admin/demo-pack/cleanup'] as $contract) if (!str_contains($appJs, $contract)) throw new RuntimeException("Admin-JS fehlt: {$contract}");

echo "BerichteDemoPackContractTest: OK\n";
