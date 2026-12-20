<?php

declare(strict_types=1);

namespace OCA\FlzBerichte\Controller;

use OCA\FlzBerichte\AppInfo\Application;
use OCA\FlzBerichte\Service\BerichteDemoPackService;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\Attribute\NoAdminRequired;
use OCP\AppFramework\Http\Attribute\NoCSRFRequired;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\IGroupManager;
use OCP\IRequest;
use OCP\IUserSession;

final class PageController extends Controller {
    public function __construct(
        IRequest $request,
        private IUserSession $session,
        private IGroupManager $groups,
        private BerichteDemoPackService $demoPack,
    ) { parent::__construct(Application::APP_ID, $request); }

    #[NoAdminRequired, NoCSRFRequired]
    public function index(): TemplateResponse {
        // Die Demo-Sektion ist nur für Admins sichtbar; Schreibzugriffe laufen
        // ausschließlich über DemoAdminController (serverseitiger Admin-Check + CSRF).
        $user = $this->session->getUser();
        $isAdmin = $user !== null && $this->groups->isAdmin($user->getUID());
        return new TemplateResponse(Application::APP_ID, 'index', [
            'isAdmin' => $isAdmin,
            'demoActive' => $isAdmin ? $this->demoPack->isActive() : false,
        ]);
    }
}
