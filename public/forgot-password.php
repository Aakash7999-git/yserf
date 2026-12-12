<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/Core/Autoloader.php';
\Yserf\Core\Autoloader::register(dirname(__DIR__));

use Yserf\Core\App;
use Yserf\Core\Response;
use Yserf\Core\Translator;
use Yserf\Core\View;

App::boot(dirname(__DIR__));
$isHi = Translator::isHindi();

$html = View::render('auth/forgot-password', [
    'pageTitle' => ($isHi ? 'पासवर्ड पुनर्प्राप्ति — YSERF' : 'Forgot Password — YSERF Portal'),
    'brandHeadline' => $isHi ? 'खाता सुरक्षा एवं पासवर्ड रीसेट' : 'Secure Account Recovery',
    'brandCopy' => $isHi
        ? 'पासवर्ड रीसेट करने के लिए एकल-उपयोग (सिंगल-यूज़) समय-सीमित लिंक आपके पंजीकृत ईमेल पर भेजा जाएगा।'
        : 'Reset links are single-use, cryptographically hashed, and automatically expire after 30 minutes.',
], 'auth');

Response::html($html);
