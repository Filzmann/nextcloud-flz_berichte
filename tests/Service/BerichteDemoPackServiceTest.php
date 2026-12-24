<?php

declare(strict_types=1);

namespace OCP {
    if (!interface_exists(IAppConfig::class, false)) {
        interface IAppConfig {
            public function getValueString(string $app, string $key, string $default = ''): string;
            public function setValueString(string $app, string $key, string $value): void;
            public function deleteKey(string $app, string $key): void;
            public function getValueBool(string $app, string $key, bool $default = false): bool;
            public function setValueBool(string $app, string $key, bool $value): void;
        }
    }
    if (!interface_exists(IUser::class, false)) {
        interface IUser {
            public function getUID(): string;
            public function getBackendClassName(): string;
            public function canChangePassword(): bool;
            public function canChangeDisplayName(): bool;
            public function setPassword(string $password): bool;
            public function setDisplayName(string $displayName): void;
            public function delete(): bool;
        }
    }
    if (!interface_exists(IUserManager::class, false)) {
        interface IUserManager {
            public function get(string $userId): ?IUser;
            public function createUser(string $uid, string $password): ?IUser;
        }
    }
    if (!interface_exists(IGroup::class, false)) {
        interface IGroup {
            public function getGID(): string;
            public function canAddUser(): bool;
            public function canRemoveUser(): bool;
            public function addUser(IUser $user): void;
            public function removeUser(IUser $user): void;
            public function inGroup(IUser $user): bool;
            public function getUsers(): array;
            public function delete(): bool;
        }
    }
    if (!interface_exists(IGroupManager::class, false)) {
        interface IGroupManager {
            public function get(string $gid): ?IGroup;
            public function createGroup(string $gid): ?IGroup;
        }
    }
}

namespace OCA\FlzBerichte\AppInfo {
    if (!class_exists(Application::class, false)) {
        final class Application { public const APP_ID = 'flz_berichte'; }
    }
}

namespace OCA\FlzBerichte\Tests\Support {
    use OCP\IAppConfig;
    use OCP\IGroup;
    use OCP\IGroupManager;
    use OCP\IUser;
    use OCP\IUserManager;

    final class FakeAppConfig implements IAppConfig {
        /** @var array<string, array<string, string>> */
        public array $store = [];
        public function getValueString(string $app, string $key, string $default = ''): string {
            return $this->store[$app][$key] ?? $default;
        }
        public function setValueString(string $app, string $key, string $value): void {
            $this->store[$app][$key] = $value;
        }
        public function deleteKey(string $app, string $key): void {
            unset($this->store[$app][$key]);
        }
        public function getValueBool(string $app, string $key, bool $default = false): bool {
            return ($this->store[$app][$key] ?? null) === 'yes' ? true : (($this->store[$app][$key] ?? null) === 'no' ? false : $default);
        }
        public function setValueBool(string $app, string $key, bool $value): void {
            $this->store[$app][$key] = $value ? 'yes' : 'no';
        }
    }

    final class FakeUser implements IUser {
        public bool $deleted = false;
        public function __construct(private string $uid, public string $displayName = '') {}
        public function getUID(): string { return $this->uid; }
        public function getBackendClassName(): string { return 'Database'; }
        public function canChangePassword(): bool { return true; }
        public function canChangeDisplayName(): bool { return true; }
        public function setPassword(string $password): bool { return true; }
        public function setDisplayName(string $displayName): void { $this->displayName = $displayName; }
        public function delete(): bool { $this->deleted = true; return true; }
    }

    final class FakeGroup implements IGroup {
        /** @var array<string, IUser> */
        public array $members = [];
        public bool $deleted = false;
        public function __construct(private string $gid) {}
        public function getGID(): string { return $this->gid; }
        public function canAddUser(): bool { return true; }
        public function canRemoveUser(): bool { return true; }
        public function addUser(IUser $user): void { $this->members[$user->getUID()] = $user; }
        public function removeUser(IUser $user): void { unset($this->members[$user->getUID()]); }
        public function inGroup(IUser $user): bool { return isset($this->members[$user->getUID()]); }
        public function getUsers(): array { return array_values($this->members); }
        public function delete(): bool { $this->deleted = true; return true; }
    }

    final class FakeUserManager implements IUserManager {
        /** @var array<string, FakeUser> */
        public array $users = [];
        public function get(string $userId): ?IUser {
            $user = $this->users[$userId] ?? null;
            return $user?->deleted ? null : $user;
        }
        public function createUser(string $uid, string $password): ?IUser {
            return $this->users[$uid] = new FakeUser($uid);
        }
    }

    final class FakeGroupManager implements IGroupManager {
        /** @var array<string, FakeGroup> */
        public array $groups = [];
        public function get(string $gid): ?IGroup {
            $group = $this->groups[$gid] ?? null;
            return $group?->deleted ? null : $group;
        }
        public function createGroup(string $gid): ?IGroup {
            return $this->groups[$gid] = new FakeGroup($gid);
        }
    }
}

namespace {
    require_once dirname(__DIR__) . '/bootstrap.php';

    use OCA\FlzBerichte\Service\BerichteDemoPackService;
    use OCA\FlzBerichte\Tests\Support\FakeAppConfig;
    use OCA\FlzBerichte\Tests\Support\FakeGroupManager;
    use OCA\FlzBerichte\Tests\Support\FakeUser;
    use OCA\FlzBerichte\Tests\Support\FakeUserManager;
    use OCA\FlzBerichte\Vendor\Filzmann\Shared\DemoContent\DemoContentPackInterface;
    use OCA\FlzBerichte\Vendor\Filzmann\Shared\Service\DemoAccountProvisioningService;

    $config = new FakeAppConfig();
    $users = new FakeUserManager();
    $groups = new FakeGroupManager();
    // Fremdkonto, das nicht als Demokonto registriert ist: darf niemals angefasst werden.
    $foreign = $users->createUser('fremd-nutzer', 'geheim');
    $accounts = new DemoAccountProvisioningService($users, $groups, $config);
    $pack = new BerichteDemoPackService($accounts, $config);

    if (!$pack instanceof DemoContentPackInterface) {
        throw new RuntimeException('BerichteDemoPackService muss DemoContentPackInterface (DC-01 V1) implementieren.');
    }
    if ($pack->packId() !== 'flz_berichte-demo') {
        throw new RuntimeException('Pack-ID muss flz_berichte-demo sein.');
    }
    if ($pack->isActive()) {
        throw new RuntimeException('Vor install() muss der Demo-Content inaktiv sein (deny by default).');
    }

    // install(): 5 synthetische Demokonten; die Demo-Gruppe wird nur vorgeschlagen, nicht angelegt.
    $result = $pack->install();
    if ($groups->get('flz-demo-berichte-empfaenger') !== null) {
        throw new RuntimeException('install() darf die Demo-Gruppe flz-demo-berichte-empfaenger nicht automatisch anlegen.');
    }
    if (($result['accounts']['proposedGroups'] ?? []) !== ['flz-demo-berichte-empfaenger']) {
        throw new RuntimeException('install() muss die Demo-Gruppe als Neuanlage-Vorschlag melden.');
    }
    foreach (range(1, 5) as $i) {
        if ($users->get('flz-demo-berichte-' . $i) === null) {
            throw new RuntimeException('Demokonto flz-demo-berichte-' . $i . ' fehlt nach install().');
        }
    }
    if ($result['accounts']['createdUsers'] !== 5 || $result['accounts']['createdGroups'] !== 0) {
        throw new RuntimeException('install() muss 5 Demokonten anlegen und 0 Gruppen anlegen.');
    }
    if (!$pack->isActive()) {
        throw new RuntimeException('install() muss den app-eigenen Status demo_content_active setzen.');
    }
    if ($config->getValueBool('flz_berichte', 'demo_content_active', false) !== true) {
        throw new RuntimeException('setActive(true) muss AppConfig flz_berichte/demo_content_active = yes setzen.');
    }

    // Idempotenz: erneutes install() legt nichts doppelt an.
    $again = $pack->install();
    if ($again['accounts']['createdUsers'] !== 0 || $again['accounts']['reusedUsers'] !== 5) {
        throw new RuntimeException('Erneutes install() muss idempotent sein (0 neue, 5 wiederverwendete Konten).');
    }
    if ($groups->get('flz-demo-berichte-empfaenger') !== null) {
        throw new RuntimeException('Erneutes install() darf die Demo-Gruppe weiterhin nicht anlegen.');
    }

    // Fremddaten-sicher: das nicht registrierte Fremdkonto bleibt unberührt.
    if ($users->get('fremd-nutzer') === null || $foreign->deleted) {
        throw new RuntimeException('Fremdkonten dürfen weder verändert noch gelöscht werden.');
    }

    // cleanup(): entfernt nur eigene Demo-Daten und setzt den Status zurück.
    $cleanup = $pack->cleanup();
    if ($cleanup['deletedUsers'] !== 5 || $cleanup['deletedGroups'] !== 0) {
        throw new RuntimeException('cleanup() muss 5 Demokonten entfernen; nie angelegte Demo-Gruppen werden nicht gelöscht.');
    }
    if ($groups->get('flz-demo-berichte-empfaenger') !== null || $users->get('flz-demo-berichte-1') !== null) {
        throw new RuntimeException('cleanup() muss die Demokonten vollständig entfernen; die Demo-Gruppe bleibt abwesend.');
    }
    if ($pack->isActive() || $config->getValueBool('flz_berichte', 'demo_content_active', false) !== false) {
        throw new RuntimeException('cleanup() muss den app-eigenen Status demo_content_active zurücksetzen.');
    }
    if ($users->get('fremd-nutzer') === null || $foreign->deleted) {
        throw new RuntimeException('cleanup() darf Fremdkonten nicht löschen.');
    }

    // Idempotenz: erneutes cleanup() ist schadfrei.
    $rec = $pack->cleanup();
    if ($rec['deletedUsers'] !== 0 || $rec['deletedGroups'] !== 0) {
        throw new RuntimeException('Erneutes cleanup() muss idempotent sein.');
    }

    // setActive() darf ausschließlich den app-eigenen AppConfig-Key der eigenen App setzen.
    $pack->setActive(true);
    if (($config->store['flz_berichte']['demo_content_active'] ?? null) !== 'yes') {
        throw new RuntimeException('setActive(true) muss nur flz_berichte/demo_content_active setzen.');
    }
    $snapshot = $config->store;
    $pack->setActive(false);
    if (($config->store['flz_berichte']['demo_content_active'] ?? null) !== 'no') {
        throw new RuntimeException('setActive(false) muss nur flz_berichte/demo_content_active zurücksetzen.');
    }
    foreach ($config->store as $app => $keys) {
        if ($app === 'flz_berichte') continue;
        $before = $snapshot[$app] ?? [];
        if ($before !== $keys) {
            throw new RuntimeException('setActive() darf fremde AppConfig-Daten nicht verändern: ' . $app);
        }
    }

    echo 'BerichteDemoPackServiceTest: OK' . PHP_EOL;
}
