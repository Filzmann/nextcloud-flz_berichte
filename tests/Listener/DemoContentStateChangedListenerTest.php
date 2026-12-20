<?php

declare(strict_types=1);

namespace OCP\EventDispatcher {
    if (!class_exists(Event::class, false)) {
        class Event {}
        interface IEventListener { public function handle(Event $event): void; }
    }
}

namespace OCA\FlzBerichte\Service {
    if (!class_exists(BerichteDemoPackService::class, false)) {
        class BerichteDemoPackService {
            /** @var list<bool> */
            public array $setActiveCalls = [];
            public function setActive(bool $active): void { $this->setActiveCalls[] = $active; }
            public function isActive(): bool { return end($this->setActiveCalls) ?: false; }
        }
    }
}

namespace {
    require_once dirname(__DIR__) . '/bootstrap.php';

    use OCA\FlzBerichte\Listener\DemoContentStateChangedListener;
    use OCA\FlzBerichte\Service\BerichteDemoPackService;
    use OCA\FlzBerichte\Vendor\Filzmann\Shared\Event\DemoContentStateChangedEvent;
    use OCP\EventDispatcher\Event;

    $pack = new BerichteDemoPackService();
    $listener = new DemoContentStateChangedListener($pack);

    $listener->handle(new DemoContentStateChangedEvent(true));
    if ($pack->setActiveCalls !== [true] || !$pack->isActive()) {
        throw new RuntimeException('Der Listener muss setActive(true) 1:1 an den app-eigenen Pack durchreichen.');
    }

    $listener->handle(new DemoContentStateChangedEvent(false));
    if ($pack->setActiveCalls !== [true, false] || $pack->isActive()) {
        throw new RuntimeException('Der Listener muss setActive(false) 1:1 an den app-eigenen Pack durchreichen.');
    }

    // Fremd-Events dürfen ignoriert werden.
    $listener->handle(new class extends Event {});
    if ($pack->setActiveCalls !== [true, false]) {
        throw new RuntimeException('Der Listener darf auf fremde Events nicht reagieren.');
    }

    echo 'DemoContentStateChangedListenerTest: OK' . PHP_EOL;
}
