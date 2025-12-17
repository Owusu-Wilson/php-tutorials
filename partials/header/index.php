<?php

$currentUri = parse_url($_SERVER['REQUEST_URI'])['path'];

$themeMappings = [
    '/' => 'dark',
    '/index.view.php' => 'dark',
];

$theme = $themeMappings[$currentUri] ?? 'light';

require($theme . '.php');
