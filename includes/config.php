<?php
// Development config: toggle to false in production
$DEV = true;

// Site settings
$SITE_NAME = 'Champaran Organics';

// Compute base path for links when served from a subfolder (e.g. /champaran_organics)
$scriptPath = trim($_SERVER['SCRIPT_NAME'], '/');
$segments = explode('/', $scriptPath);
$BASE_PATH = '';
if (!empty($segments[0])) {
    $BASE_PATH = '/' . $segments[0];
}

return [
    'dev' => $DEV,
    'site_name' => $SITE_NAME,
    'base' => $BASE_PATH,
];
