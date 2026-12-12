<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Core\App;
use Yserf\Core\Request;
use Yserf\Controllers\PortalController;

App::boot(dirname(__DIR__));
(new PortalController())->handle(new Request());
