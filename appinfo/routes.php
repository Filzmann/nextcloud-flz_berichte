<?php
return ['routes'=>[
 ['name'=>'page#index','url'=>'/','verb'=>'GET'],
 // Demo-Content DC-01: serverseitiger Admin-Check + CSRF im DemoAdminController (kein NoCSRFRequired).
 ['name'=>'demo_admin#install','url'=>'/api/admin/demo-pack/install','verb'=>'POST'],
 ['name'=>'demo_admin#cleanup','url'=>'/api/admin/demo-pack/cleanup','verb'=>'POST'],
]];
