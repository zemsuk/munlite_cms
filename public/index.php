<?php

require '../vendor/autoload.php';
require '../core/View.php';
// require __DIR__.'/../core/Theme.php';

Zems\Env::load(__DIR__ . '/../.env');

// \Zems\Theme::init();

// if (!empty($_GET['theme'])) {
//     \Zems\Theme::set($_GET['theme']);
// }

$router = require '../routes/web.php';