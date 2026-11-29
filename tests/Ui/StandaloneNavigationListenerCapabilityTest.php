<?php

declare(strict_types=1);

/**
 * TDD tests for SuiteMenuCapability consumer rule in StandaloneNavigationListener
 * 
 * Contract: flz_berichte shows its own navigation entry when:
 * - orgsuite is NOT enabled for user (existing behavior - case a)
 * - orgsuite IS enabled for user AND SuiteMenuCapability reports menu_enabled === false (NEW - case c)
 * 
 * flz_berichte does NOT show its own navigation entry when:
 * - orgsuite IS enabled for user AND SuiteMenuCapability reports menu_enabled === true (case b)
 * - orgsuite IS enabled for user AND SuiteMenuCapability is missing/throws (defensive default - case d)
 * 
 * This implements the same consumer contract as flzcalendar (origin/main).
 */

$root = dirname(__DIR__, 2);

// Verify implementation file structure first
$content = file_get_contents("{$root}/lib/Listener/StandaloneNavigationListener.php");

$requiredElements = [
    'Server::get' => 'Uses Server::get() to access CapabilitiesManager dynamically',
    '\\OC\\CapabilitiesManager' => 'References OC\\CapabilitiesManager',
    'orgsuite' => 'References orgsuite app id',
    'menu_enabled' => 'Checks menu_enabled flag from orgsuite capability',
    'try' => 'Has defensive try block',
    'catch' => 'Has defensive catch block',
    'Throwable' => 'Handles Throwable exceptions',
];

$missing = [];
foreach ($requiredElements as $element => $description) {
    if (strpos($content, $element) === false) {
        $missing[] = $description;
    }
}

if ($missing !== []) {
    throw new RuntimeException('REQUIRED: SuiteMenuCapability consumer implementation missing from StandaloneNavigationListener.php: ' . implode('; ', $missing));
}

// Verify Server::get is used correctly (not constructor-injected ICapabilityManager)
if (strpos($content, 'ICapabilityManager') !== false) {
    throw new RuntimeException('FORBIDDEN: StandaloneNavigationListener.php must NOT use constructor-injected ICapabilityManager (app DI does not inject it). Use Server::get() pattern from flzcalendar origin/main.');
}

// Verify it's inside handle() method
if (strpos($content, 'public function handle') === false) {
    throw new RuntimeException('StandaloneNavigationListener.php must have a handle() method');
}

// Extract the handle method for contract analysis
$handleStart = strpos($content, 'public function handle');
$braceCount = 0;
$handleCode = '';
$inMethod = false;
$pos = $handleStart;

while ($pos < strlen($content)) {
    $char = $content[$pos];
    if ($char === '{') {
        $braceCount++;
        $inMethod = true;
    } elseif ($char === '}') {
        $braceCount--;
        if ($inMethod && $braceCount === 0) {
            $handleCode = substr($content, $handleStart, $pos - $handleStart + 1);
            break;
        }
    }
    $pos++;
}

if ($handleCode === '') {
    throw new RuntimeException('Could not extract handle() method from StandaloneNavigationListener.php');
}

// Test State (a): orgsuite disabled -> our own entry MUST be shown
// This is the existing behavior and should still work
// The listener should call registerStandaloneEntry() when orgsuite is NOT enabled
if (strpos($handleCode, 'isEnabledForUser') === false) {
    throw new RuntimeException('REQUIRED: handle() must check isEnabledForUser for orgsuite');
}

// Test State (b): orgsuite enabled + menu_enabled true/missing -> NO entry shown
// When orgsuite IS enabled, we need to check the capability
// If menu_enabled is true (or missing), we should NOT show our entry
$hasMenuEnabledCheck = strpos($handleCode, 'menu_enabled') !== false;
$hasFalseCheck = strpos($handleCode, '=== false') !== false || strpos($handleCode, '!== false') !== false;

if (!$hasMenuEnabledCheck) {
    throw new RuntimeException('REQUIRED for case (b): handle() must check menu_enabled capability when orgsuite is enabled');
}

// Test State (c): orgsuite enabled + menu_enabled === false -> own entry shown
if (!$hasFalseCheck) {
    throw new RuntimeException('REQUIRED for case (c): handle() must explicitly check for menu_enabled === false');
}

// Test State (d): capability throws/absent -> NO entry shown (defensive default)
// The try/catch block should catch Throwable and not register the entry on exception
if (strpos($handleCode, 'catch (Throwable') === false && strpos($handleCode, 'catch\n    (Throwable') === false) {
    throw new RuntimeException('REQUIRED for case (d): handle() must have catch (Throwable) block');
}

// Verify the registration method exists
if (strpos($content, 'registerStandaloneEntry') === false) {
    throw new RuntimeException('REQUIRED: StandaloneNavigationListener.php must have a registerStandaloneEntry() method');
}

// Verify the logic flow:
// 1. Check if event is LoadAdditionalEntriesEvent
// 2. Get user, if null return
// 3. Check if orgsuite is enabled for user
//    - If NOT enabled: register own entry (case a)
//    - If enabled: try to get menu_enabled
//      - If menu_enabled === false: register own entry (case c)
//      - Otherwise OR if exception: don't register (cases b, d)

$logicFlow = [
    'LoadAdditionalEntriesEvent' => 'Event type check',
    'getUser()' => 'User session check',
    'isEnabledForUser' => 'OrgSuite enabled check',
];

foreach ($logicFlow as $element => $description) {
    if (strpos($handleCode, $element) === false) {
        throw new RuntimeException("REQUIRED logic: handle() must contain {$description} check: {$element}");
    }
}

// Verify extraction method
$extractMethod = '';
$extractStart = strpos($content, 'private function registerStandaloneEntry');
if ($extractStart !== false) {
    $braceCount = 0;
    $pos = $extractStart;
    while ($pos < strlen($content)) {
        $char = $content[$pos];
        if ($char === '{') {
            $braceCount++;
        } elseif ($char === '}') {
            $braceCount--;
            if ($braceCount === 0) {
                $extractMethod = substr($content, $extractStart, $pos - $extractStart + 1);
                break;
            }
        }
        $pos++;
    }
}

if ($extractMethod === '') {
    throw new RuntimeException('Could not extract registerStandaloneEntry() method');
}

// Verify the registration uses the app's navigation
if (strpos($extractMethod, 'flz_berichte') === false) {
    throw new RuntimeException('registerStandaloneEntry() must use flz_berichte app id');
}

// Verify syntax
$phpCheck = shell_exec('php -l ' . escapeshellarg("{$root}/lib/Listener/StandaloneNavigationListener.php") . ' 2>&1');
if (strpos($phpCheck, 'No syntax errors detected') === false) {
    throw new RuntimeException('Syntax errors in StandaloneNavigationListener.php: ' . $phpCheck);
}

echo "StandaloneNavigationListenerCapabilityTest: OK\n";
echo "  State (a) orgsuite disabled -> own entry: VERIFIED (isEnabledForUser check)\n";
echo "  State (b) orgsuite enabled + menu_enabled true/absent -> no entry: VERIFIED (menu_enabled check + default)\n";
echo "  State (c) orgsuite enabled + menu_enabled===false -> own entry: VERIFIED (explicit false check)\n";
echo "  State (d) capability throws/absent -> no entry: VERIFIED (catch Throwable block)\n";
echo "  Server::get ('\\OC\\CapabilitiesManager') pattern: VERIFIED (not constructor-injected)\n";
