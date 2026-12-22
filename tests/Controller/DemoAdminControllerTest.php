<?php

declare(strict_types=1);

namespace OCP\AppFramework {
    if (!class_exists(Controller::class, false)) {
        class Controller { public function __construct(string $appName, \OCP\IRequest $request) {} }
    }
    if (!class_exists(Http::class, false)) {
        final class Http {
            public const STATUS_BAD_REQUEST = 400;
            public const STATUS_FORBIDDEN = 403;
            public const STATUS_INTERNAL_SERVER_ERROR = 500;
        }
    }
}

namespace OCP\AppFramework\Http {
    if (!class_exists(JSONResponse::class, false)) {
        final class JSONResponse {
            public function __construct(public array $data = [], public int $status = 200) {}
            public function getData(): array { return $this->data; }
            public function getStatus(): int { return $this->status; }
        }
    }
}

namespace OCP {
    if (!interface_exists(IRequest::class, false)) {
        interface IRequest {}
    }
    if (!interface_exists(IUser::class, false)) {
        interface IUser { public function getUID(): string; }
    }
    if (!interface_exists(IUserSession::class, false)) {
        interface IUserSession { public function getUser(); }
    }
    if (!interface_exists(IGroupManager::class, false)) {
        interface IGroupManager { public function isAdmin($uid); }
    }
    if (!interface_exists(IL10N::class, false)) {
        interface IL10N { public function t(string $text, array $parameters = []): string; }
    }
}

namespace Psr\Log {
    if (!interface_exists(LoggerInterface::class, false)) {
        interface LoggerInterface { public function error(string|\Stringable $message, array $context = []): void; }
    }
}

namespace OCA\FlzBerichte\AppInfo {
    if (!class_exists(Application::class, false)) {
        final class Application { public const APP_ID = 'flz_berichte'; }
    }
}

namespace OCA\FlzBerichte\Service {
    if (!class_exists(BerichteDemoPackService::class, false)) {
        class BerichteDemoPackService {
            public int $installCalls = 0;
            public int $cleanupCalls = 0;
            public bool $throwOnInstall = false;
            public bool $throwOnCleanup = false;
            public function install(): array {
                $this->installCalls++;
                if ($this->throwOnInstall) throw new \RuntimeException('interner Fehler mit SQL-Fragment password=geheim');
                return ['accounts' => ['createdUsers' => 5, 'reusedUsers' => 0, 'createdGroups' => 1], 'group' => 'flz-demo-berichte-empfaenger', 'members' => 5];
            }
            public function cleanup(): array {
                $this->cleanupCalls++;
                if ($this->throwOnCleanup) throw new \RuntimeException('interner Fehler mit SQL-Fragment password=geheim');
                return ['group' => 'flz-demo-berichte-empfaenger', 'deletedUsers' => 5, 'deletedGroups' => 1, 'keptGroups' => []];
            }
        }
    }
}

namespace {
    require_once dirname(__DIR__) . '/bootstrap.php';

    use OCA\FlzBerichte\Controller\DemoAdminController;
    use OCA\FlzBerichte\Service\BerichteDemoPackService;
    use OCP\IGroupManager;
    use OCP\IRequest;
    use OCP\IUser;
    use OCP\IUserSession;
    use Psr\Log\LoggerInterface;

    $request = new class implements IRequest {};
    $logger = new class implements LoggerInterface {
        /** @var list<string> */
        public array $errors = [];
        public function error(string|\Stringable $message, array $context = []): void { $this->errors[] = (string)$message; }
    };
    $adminUser = new class implements IUser { public function getUID(): string { return 'admin'; } };
    $plainUser = new class implements IUser { public function getUID(): string { return 'user'; } };

    $sessionFor = static fn(?IUser $user): IUserSession => new class($user) implements IUserSession {
        public function __construct(private ?IUser $user) {}
        public function getUser() { return $this->user; }
    };
    $groupsFor = static fn(bool $admin): IGroupManager => new class($admin) implements IGroupManager {
        public function __construct(private bool $admin) {}
        public function isAdmin($uid) { return $this->admin && $uid === 'admin'; }
    };

    $previewL10n = new class implements \OCP\IL10N
    {
        public function t(string $text, array $parameters = []): string
        {
            return $text;
        }
    };
    $preview = new \OCA\FlzBerichte\Service\SuiteViewProvider($groupsFor(true), $previewL10n);
    if (array_column($preview($plainUser, true)['sections'], 'label') !== ['Pilot (ZM-05)']
        || array_column($preview($adminUser, true)['sections'], 'label') !== ['Pilot (ZM-05)', 'Demo-Pack']
        || $preview($adminUser, false)['sections'] !== [])
    {
        throw new RuntimeException('Der Pilot darf den Demo-Bereich nur für native Admins projizieren.');
    }

    $make = static fn(?IUser $user, bool $admin, BerichteDemoPackService $pack): DemoAdminController =>
        new DemoAdminController($request, $sessionFor($user), $groupsFor($admin), $pack, $logger);

    // 403 für Nicht-Admin – install und cleanup dürfen keine Daten ändern.
    $pack = new BerichteDemoPackService();
    $c = $make($plainUser, false, $pack);
    $r = $c->install(true);
    if ($r->getStatus() !== 403 || $pack->installCalls !== 0) throw new RuntimeException('install: Nicht-Admin muss 403 erhalten, ohne install() auszuführen.');
    $r = $c->cleanup(true);
    if ($r->getStatus() !== 403 || $pack->cleanupCalls !== 0) throw new RuntimeException('cleanup: Nicht-Admin muss 403 erhalten, ohne cleanup() auszuführen.');
    // 403 auch ohne Session.
    $r = $make(null, false, $pack)->install(true);
    if ($r->getStatus() !== 403) throw new RuntimeException('Ohne Session muss install() 403 liefern.');

    // 400 für Admin ohne ausdrückliche Bestätigung (confirmed !== true).
    $pack = new BerichteDemoPackService();
    $c = $make($adminUser, true, $pack);
    foreach ([false, null, 'true', 1, '1'] as $notConfirmed) {
        $r = $c->install($notConfirmed);
        if ($r->getStatus() !== 400 || $pack->installCalls !== 0) throw new RuntimeException('install ohne confirmed===true muss 400 liefern, ohne Seiteneffekt.');
        $r = $c->cleanup($notConfirmed);
        if ($r->getStatus() !== 400 || $pack->cleanupCalls !== 0) throw new RuntimeException('cleanup ohne confirmed===true muss 400 liefern, ohne Seiteneffekt.');
    }

    // 200 für Admin mit confirmed===true.
    $r = $c->install(true);
    if ($r->getStatus() !== 200 || $pack->installCalls !== 1 || !isset($r->getData()['result']['accounts'])) {
        throw new RuntimeException('install mit Admin + confirmed===true muss 200 mit Ergebnis liefern.');
    }
    $r = $c->cleanup(true);
    if ($r->getStatus() !== 200 || $pack->cleanupCalls !== 1 || !isset($r->getData()['result']['deletedUsers'])) {
        throw new RuntimeException('cleanup mit Admin + confirmed===true muss 200 mit Ergebnis liefern.');
    }

    // 500 bei fachlichem Fehler; Fehlermeldung darf keine internen Details (SQL-Fragmente) leaken.
    $pack = new BerichteDemoPackService();
    $pack->throwOnInstall = true;
    $pack->throwOnCleanup = true;
    $c = $make($adminUser, true, $pack);
    $r = $c->install(true);
    if ($r->getStatus() !== 500) throw new RuntimeException('Fehler bei install muss 500 liefern.');
    if (str_contains(json_encode($r->getData()), 'password=geheim')) throw new RuntimeException('Fehlerantwort darf keine internen Details leaken.');
    $r = $c->cleanup(true);
    if ($r->getStatus() !== 500) throw new RuntimeException('Fehler bei cleanup muss 500 liefern.');
    if (str_contains(json_encode($r->getData()), 'password=geheim')) throw new RuntimeException('Fehlerantwort darf keine internen Details leaken.');
    if (count($logger->errors) !== 2) throw new RuntimeException('Fehler müssen serverseitig geloggt werden.');

    // CSRF-Schutz: die Demo-Aktionen dürfen nicht NoCSRFRequired tragen.
    foreach (['install', 'cleanup'] as $method) {
        $ref = new ReflectionMethod(DemoAdminController::class, $method);
        foreach ($ref->getAttributes() as $attr) {
            if (str_contains($attr->getName(), 'NoCSRFRequired')) {
                throw new RuntimeException("Demo-Aktion {$method} darf CSRF nicht deaktivieren.");
            }
        }
    }

    echo 'DemoAdminControllerTest: OK' . PHP_EOL;
}
